<?php

namespace App\Livewire\Seller;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\BookVariant;
use App\Models\Book_images;
use App\Helpers\ImageKitHelper;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;

#[Layout('components.layouts.seller')]
class Edit extends Component
{
    use WithFileUploads;

    public $book; 
    public $slug;

    // Book fields
    public $title, $isbn, $publisher_id, $category_id, $language;
    public $total_pages, $height, $width, $weight, $edition, $description;
    
    // Multiple authors
    public $author_ids = [];
    public $selectedAuthors = [];
    public $authorSearch = '';
    public $searchResults = [];

    // Publisher fields
    public $publisherSearch = '';
    public $publisherResults = [];
    public $selectedPublisher = null;
    public $showNewPublisher = false;
    public $newPublisherName = '';

    // Variants
    public $variants = [];
    public $newVariant = [
        'condition' => 'new',
        'price' => '',
        'mrp' => '',
        'quantity' => '',
        'sku' => ''
    ];

    // File uploads
    public $cover_image;
    public $additional_images = [];

    public $authors = [];
    public $categories = [];
    public $publishers = [];

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'author_ids' => 'required|array|min:1',
            'author_ids.*' => 'exists:authors,id',
            'isbn' => 'nullable|string|max:100|unique:books,isbn,' . $this->book->id,
            'publisher_id' => 'nullable|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'language' => 'required|string|max:50',
            'total_pages' => 'nullable|integer|min:1',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'edition' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:5120',
            'additional_images.*' => 'nullable|image|max:5120',
            
            // Variant rules
            'newVariant.condition' => 'required|in:new,old',
            'newVariant.price' => 'required|numeric|min:0',
            'newVariant.mrp' => 'nullable|numeric|min:0|gte:newVariant.price',
            'newVariant.quantity' => 'required|integer|min:0',
            'newVariant.sku' => 'required|string|unique:book_variants,sku',
        ];
    }

    public function mount($slug)
    {
        $this->slug = $slug;

        // Load data
        $this->authors = Author::where('status', 'active')->get();
        $this->categories = Category::all();
        $this->publishers = Publisher::all();

        // Load book with relationships - only seller's variants
        $this->book = Book::with([
            'authors', 
            'images', 
            'publisher',
            'variants' => function($query) {
                $query->where('sold_by', Auth::id());
            }
        ])->where('slug', $slug)->firstOrFail();

        // Populate form fields
        $this->title = $this->book->title;
        $this->isbn = $this->book->isbn;
        $this->publisher_id = $this->book->publisher_id;
        $this->category_id = $this->book->category_id;
        $this->language = $this->book->language;
        $this->total_pages = $this->book->total_pages;
        $this->height = $this->book->height;
        $this->width = $this->book->width;
        $this->weight = $this->book->weight;
        $this->edition = $this->book->edition;
        $this->description = $this->book->description;
        
        // Multiple authors
        $this->author_ids = $this->book->authors->pluck('id')->toArray();
        $this->selectedAuthors = $this->book->authors->pluck('name', 'id')->toArray();

        // Set selected publisher
        if ($this->book->publisher) {
            $this->selectedPublisher = $this->book->publisher;
            $this->publisherSearch = $this->book->publisher->name;
            $this->publisher_id = $this->book->publisher->id;
        }

        // Load only seller's variants
        $this->loadVariants();
    }

    private function loadVariants()
    {
        $this->variants = $this->book->variants()
            ->where('sold_by', Auth::id())
            ->get()
            ->map(function($variant) {
                return [
                    'id' => $variant->id,
                    'condition' => $variant->condition,
                    'price' => $variant->price,
                    'mrp' => $variant->mrp,
                    'quantity' => $variant->quantity,
                    'sku' => $variant->sku,
                    'status' => $variant->status
                ];
            })->toArray();
    }

    // Author search functionality
    public function updatedAuthorSearch($value)
    {
        if (strlen($value) > 2) {
            $this->searchResults = Author::where('name', 'like', '%' . $value . '%')
                ->where('status', 'active')
                ->limit(10)
                ->get();
        } else {
            $this->searchResults = [];
        }
    }

    public function addAuthor($authorId)
    {
        $author = Author::find($authorId);
        
        if ($author && !in_array($authorId, $this->author_ids)) {
            $this->author_ids[] = $authorId;
            $this->selectedAuthors[$authorId] = $author->name;
        }
        
        $this->authorSearch = '';
        $this->searchResults = [];
    }

    public function removeAuthor($authorId)
    {
        if (($key = array_search($authorId, $this->author_ids)) !== false) {
            unset($this->author_ids[$key]);
            unset($this->selectedAuthors[$authorId]);
        }
        $this->author_ids = array_values($this->author_ids);
    }

    public function resetAuthorSearch()
    {
        $this->authorSearch = '';
        $this->searchResults = [];
    }

    // Publisher search functionality
    public function updatedPublisherSearch($value)
    {
        if (strlen($value) > 2) {
            $this->publisherResults = Publisher::where('name', 'like', '%' . $value . '%')
                ->limit(10)
                ->get();
        } else {
            $this->publisherResults = [];
        }
        $this->showNewPublisher = false;
    }

    public function selectPublisher($publisherId)
    {
        $publisher = Publisher::find($publisherId);
        if ($publisher) {
            $this->selectedPublisher = $publisher;
            $this->publisher_id = $publisher->id;
            $this->publisherSearch = $publisher->name;
            $this->publisherResults = [];
            $this->showNewPublisher = false;
        }
    }

    public function createNewPublisher()
    {
        $this->validate([
            'newPublisherName' => 'required|string|min:2|max:255|unique:publishers,name',
        ]);

        $publisher = Publisher::create([
            'name' => trim($this->newPublisherName),
        ]);

        $this->selectedPublisher = $publisher;
        $this->publisher_id = $publisher->id;
        $this->publisherSearch = $publisher->name;
        $this->newPublisherName = '';
        $this->showNewPublisher = false;
        $this->publisherResults = [];
    }

    public function showCreatePublisher()
    {
        $this->showNewPublisher = true;
        $this->newPublisherName = $this->publisherSearch;
        $this->publisherResults = [];
    }

    public function cancelCreatePublisher()
    {
        $this->showNewPublisher = false;
        $this->newPublisherName = '';
    }

    public function clearPublisher()
    {
        $this->selectedPublisher = null;
        $this->publisher_id = null;
        $this->publisherSearch = '';
        $this->publisherResults = [];
        $this->showNewPublisher = false;
        $this->newPublisherName = '';
    }

    // Variant management - FIXED METHODS
    public function addVariant()
    {
        $this->validate([
            'newVariant.condition' => 'required|in:new,old',
            'newVariant.price' => 'required|numeric|min:0',
            'newVariant.mrp' => 'nullable|numeric|min:0|gte:newVariant.price',
            'newVariant.quantity' => 'required|integer|min:0',
            'newVariant.sku' => 'required|string|unique:book_variants,sku',
        ]);

        BookVariant::create(array_merge($this->newVariant, [
            'book_id' => $this->book->id,
            'sold_by' => Auth::id(),
            'status' => 'active'
        ]));

        $this->newVariant = [
            'condition' => 'new',
            'price' => '',
            'mrp' => '',
            'quantity' => '',
            'sku' => ''
        ];
        
        $this->loadVariants();
        session()->flash('variant_success', 'Variant added successfully!');
    }

    public function updateVariant($variantId, $field, $value)
    {
        try {
            $variant = BookVariant::where('id', $variantId)
                ->where('book_id', $this->book->id)
                ->where('sold_by', Auth::id())
                ->first();

            if (!$variant) {
                session()->flash('error', 'Variant not found!');
                return;
            }

            // Convert empty values to null for nullable fields
            if ($value === '' && in_array($field, ['mrp'])) {
                $value = null;
            }

            // Validation for specific fields
            if ($field === 'price' && $value !== null) {
                $value = (float) $value;
                if ($value < 0) {
                    session()->flash('error', 'Price cannot be negative');
                    $this->loadVariants();
                    return;
                }

                // Check if price is greater than MRP
                if ($variant->mrp !== null && $value > $variant->mrp) {
                    session()->flash('error', 'Price cannot be greater than MRP');
                    $this->loadVariants();
                    return;
                }
            }

            if ($field === 'mrp' && $value !== null) {
                $value = (float) $value;
                if ($value < 0) {
                    session()->flash('error', 'MRP cannot be negative');
                    $this->loadVariants();
                    return;
                }

                // Check if MRP is less than price
                if ($value < $variant->price) {
                    session()->flash('error', 'MRP cannot be less than Price');
                    $this->loadVariants();
                    return;
                }
            }

            if ($field === 'quantity') {
                $value = (int) $value;
                if ($value < 0) {
                    session()->flash('error', 'Quantity cannot be negative');
                    $this->loadVariants();
                    return;
                }
            }

            // Update the variant
            $variant->update([$field => $value]);
            
            // Reload variants to get updated data
            $this->loadVariants();
            
            session()->flash('variant_success', 'Variant updated successfully!');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error updating variant: ' . $e->getMessage());
            $this->loadVariants();
        }
    }

    public function deleteVariant($variantId)
    {
        $variant = BookVariant::where('id', $variantId)
            ->where('book_id', $this->book->id)
            ->where('sold_by', Auth::id())
            ->first();

        if ($variant) {
            $variant->delete();
            $this->loadVariants();
            session()->flash('variant_success', 'Variant deleted successfully!');
        }
    }

    public function generateSku()
    {
        do {
            $sku = 'BOOK-' . strtoupper(Str::random(8));
        } while (BookVariant::where('sku', $sku)->exists());

        $this->newVariant['sku'] = $sku;
    }

    // New method for direct variant editing
    public function updatedVariants($value, $key)
    {
        // Extract variant ID and field from the key
        // Key format: "variants.0.price"
        $parts = explode('.', $key);
        
        if (count($parts) === 3) {
            $index = $parts[1];
            $field = $parts[2];
            $variantId = $this->variants[$index]['id'] ?? null;
            
            if ($variantId) {
                $this->updateVariant($variantId, $field, $value);
            }
        }
    }

    public function updateBook()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'author_ids' => 'required|array|min:1',
            'author_ids.*' => 'exists:authors,id',
            'isbn' => 'nullable|string|max:100|unique:books,isbn,' . $this->book->id,
            'publisher_id' => 'nullable|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'language' => 'required|string|max:50',
            'total_pages' => 'nullable|integer|min:1',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'edition' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:5120',
            'additional_images.*' => 'nullable|image|max:5120',
        ]);

        // Update book
        $this->book->update([
            'title' => $this->title,
            'isbn' => $this->isbn,
            'publisher_id' => $this->publisher_id,
            'category_id' => $this->category_id,
            'language' => $this->language,
            'total_pages' => $this->total_pages,
            'height' => $this->height,
            'width' => $this->width,
            'weight' => $this->weight,
            'edition' => $this->edition,
            'description' => $this->description,
        ]);

        // Update authors
        $this->book->authors()->sync($this->author_ids);

        // Handle cover image upload
        if ($this->cover_image) {
            $this->uploadCoverImage();
        }

        // Handle additional images
        if ($this->additional_images) {
            $this->uploadAdditionalImages();
        }

        session()->flash('success', 'Book updated successfully!');
    }

    private function uploadCoverImage()
    {
        $uploadResult = ImageKitHelper::uploadImage($this->cover_image, 'Kitabiadda/books/');
        
        if ($uploadResult) {
            // Delete old primary image if exists
            $oldPrimary = $this->book->images()->where('is_primary', true)->first();
            if ($oldPrimary) {
                ImageKitHelper::deleteImage($oldPrimary->image_file_id);
                $oldPrimary->delete();
            }

            // Create new primary image
            $this->book->images()->create([
                'image_path' => $uploadResult['url'],
                'image_file_id' => $uploadResult['fileId'],
                'is_primary' => true,
            ]);
        }
    }

    private function uploadAdditionalImages()
    {
        foreach ($this->additional_images as $image) {
            $uploadResult = ImageKitHelper::uploadImage($image, 'Kitabiadda/books/');
            
            if ($uploadResult) {
                $this->book->images()->create([
                    'image_path' => $uploadResult['url'],
                    'image_file_id' => $uploadResult['fileId'],
                    'is_primary' => false,
                ]);
            }
        }
    }

    // Toggle variant status
    public function toggleVariantStatus($variantId)
    {
        $variant = BookVariant::where('id', $variantId)
            ->where('book_id', $this->book->id)
            ->where('sold_by', Auth::id())
            ->first();

        if ($variant) {
            $variant->update([
                'status' => $variant->status === 'active' ? 'inactive' : 'active'
            ]);
            $this->loadVariants();
            session()->flash('variant_success', 'Variant status updated!');
        }
    }

    public function render()
    {
        return view('livewire.seller.edit');
    }
}