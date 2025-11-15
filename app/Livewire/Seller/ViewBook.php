<?php

namespace App\Livewire\Seller;

use App\Helpers\ImageKitHelper;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use App\Models\BookVariant;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
#[Layout('components.layouts.seller')]

class ViewBook extends Component
{
    use WithFileUploads;

    public Book $book;
    public $editing = false;

    // Editable fields
    public $title, $isbn, $edition;
    public $publisherName;
    public $selectedCategoryId;
    public $language;
    public $total_pages, $height, $width, $weight;
    public $description;
    
    // Multiple authors
    public $author_ids = [];
    public $selectedAuthors = [];
    public $authorSearch = '';
    public $searchResults = [];

    // File uploads
    public $newCover;
    public $newImages = [];
    
    // Variants
    public $variants = [];
    public $showVariantModal = false;
    public $editingVariant = null;

    // Helpers
    public $coverUrl;
    public $categories = [];

    public function mount($slug)
    {
        $this->loadBook($slug);
        $this->loadCategories();
    }

    private function loadBook($slug)
    {
        $this->book = Book::with([
            'authors', 'publisher', 'category', 'images', 'primaryImage', 'variants'
        ])->where('slug', $slug)->firstOrFail();

        $this->syncFromBook();
        $this->refreshCoverUrl();
        $this->loadVariants();
    }

    private function syncFromBook()
    {
        $this->title          = $this->book->title;
        $this->isbn           = $this->book->isbn;
        $this->edition        = $this->book->edition;
        $this->publisherName  = $this->book->publisher?->name;
        $this->selectedCategoryId = $this->book->category?->id;
        $this->language       = $this->book->language;
        $this->total_pages    = $this->book->total_pages;
        $this->height         = $this->book->height;
        $this->width          = $this->book->width;
        $this->weight         = $this->book->weight;
        $this->description    = $this->book->description;
        
        // Multiple authors
        $this->author_ids = $this->book->authors->pluck('id')->toArray();
        $this->selectedAuthors = $this->book->authors->pluck('name', 'id')->toArray();
    }

    private function loadCategories()
    {
        $this->categories = Category::orderBy('name')->get();
    }

    private function loadVariants()
    {
        $this->variants = $this->book->variants->map(function($variant) {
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

    private function refreshCoverUrl()
    {
        $this->coverUrl = $this->newCover
            ? $this->newCover->temporaryUrl()
            : ($this->book->primaryImage?->image_path ?? asset('images/no-image.png'));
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

    // Edit Mode
    public function startEditing()
    {
        $this->editing = true;
        $this->refreshCoverUrl();
    }

    public function cancel()
    {
        $this->editing = false;
        $this->reset('newCover', 'newImages');
        $this->loadBook($this->book->slug);
    }

    public function save()
    {
        $this->validate([
            'title'               => 'required|string|max:255',
            'isbn'                => 'nullable|string|max:20|unique:books,isbn,' . $this->book->id,
            'author_ids'          => 'required|array|min:1',
            'author_ids.*'        => 'exists:authors,id',
            'selectedCategoryId'  => 'required|exists:categories,id',
            'newCover'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'newImages.*'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Update main book record
        $this->book->update([
            'title'               => $this->title,
            'isbn'                => $this->isbn,
            'edition'             => $this->edition,
            'language'            => $this->language,
            'total_pages'         => $this->total_pages,
            'height'              => $this->height,
            'width'               => $this->width,
            'weight'              => $this->weight,
            'description'         => $this->description,
            'category_id'         => $this->selectedCategoryId,
        ]);

        // Update authors
        $this->book->authors()->sync($this->author_ids);

        // Update publisher
        if ($this->publisherName) {
            $publisher = Publisher::firstOrCreate(['name' => trim($this->publisherName)]);
            $this->book->publisher()->associate($publisher);
        } else {
            $this->book->publisher()->dissociate();
        }

        $this->book->save();

        // Handle cover image
        if ($this->newCover) {
            $this->updateCoverImage();
        }

        // Handle additional images
        if ($this->newImages) {
            $this->addAdditionalImages();
        }

        $this->editing = false;
        $this->reset('newCover', 'newImages');
        $this->book->refresh();
        $this->refreshCoverUrl();

        session()->flash('message', 'Book updated successfully.');
    }

    private function updateCoverImage()
    {
        // Delete old primary image
        $oldPrimary = $this->book->images()->where('is_primary', true)->first();
        if ($oldPrimary) {
            ImageKitHelper::deleteImage($oldPrimary->image_file_id);
            $oldPrimary->delete();
        }

        // Upload new cover
        $upload = ImageKitHelper::uploadImage($this->newCover, 'Kitabiadda/books/');
        if ($upload) {
            Book_images::create([
                'book_id'       => $this->book->id,
                'image_path'    => $upload['url'],
                'image_file_id' => $upload['fileId'],
                'is_primary'    => true,
            ]);
        }
    }

    private function addAdditionalImages()
    {
        foreach ($this->newImages as $image) {
            $upload = ImageKitHelper::uploadImage($image, 'Kitabiadda/books/');
            if ($upload) {
                Book_images::create([
                    'book_id'       => $this->book->id,
                    'image_path'    => $upload['url'],
                    'image_file_id' => $upload['fileId'],
                    'is_primary'    => false,
                ]);
            }
        }
    }

    public function removeImage($id)
    {
        $image = Book_images::findOrFail($id);
        
        if ($image->image_file_id) {
            ImageKitHelper::deleteImage($image->image_file_id);
        }
        
        $image->delete();
        $this->book->refresh();
        $this->refreshCoverUrl();
    }

    // Variant Management
    public function addVariant()
    {
        $this->editingVariant = null;
        $this->showVariantModal = true;
    }

    public function editVariant($index)
    {
        $this->editingVariant = $index;
        $this->showVariantModal = true;
    }

    public function saveVariant($variantData)
    {
        if ($this->editingVariant !== null && isset($this->variants[$this->editingVariant])) {
            // Update existing variant
            $variant = BookVariant::find($this->variants[$this->editingVariant]['id']);
            if ($variant) {
                $variant->update($variantData);
            }
        } else {
            // Create new variant
            BookVariant::create(array_merge($variantData, ['book_id' => $this->book->id]));
        }

        $this->showVariantModal = false;
        $this->editingVariant = null;
        $this->book->refresh();
        $this->loadVariants();
    }

    public function deleteVariant($variantId)
    {
        $variant = BookVariant::find($variantId);
        if ($variant && $variant->book_id === $this->book->id) {
            $variant->delete();
            $this->book->refresh();
            $this->loadVariants();
        }
    }

    public function updatedNewCover()
    {
        $this->refreshCoverUrl();
    }

    public function render()
    {
        return view('livewire.seller.view-book');
    }
}