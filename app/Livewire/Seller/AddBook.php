<?php

namespace App\Livewire\Seller;

use App\Helpers\ImageKitHelper;
use App\Models\Author;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddBook extends Component
{
    use WithFileUploads;

    public $currentStep = 1;

    public $totalSteps = 3;

    #[Validate('required|string|min:3')]
    public $title;

    #[Validate('required|string|max:255|unique:books,slug')]
    public $slug;

    #[Validate('required|exists:categories,id')] // Fixed: was swapped with author
    public $category_id;

    #[Validate('required|exists:authors,id')] // Fixed: was swapped with category
    public $author_id;

    #[Validate('nullable|string|max:255')]
    public $edition;

    #[Validate('nullable|string|max:255')]
    public $publisher;

    #[Validate('required|in:English,Hindi,Marathi,Bengali,Tamil')] // Added: required string from options
    public $language;

    #[Validate('nullable|integer|min:1')]
    public $total_pages;

    #[Validate('nullable|string|max:13|unique:books,isbn')]
    public $isbn;

    #[Validate('nullable|string|max:5000')] // Added: reasonable length for description
    public $description;

    #[Validate('nullable|numeric|min:0|lt:price')] // Added: MRP > price, numeric
    public $mrp;

    #[Validate('required|numeric|min:0.01')] // Added: required, positive
    public $price;

    #[Validate('required|in:new,old')]
    public $condition;

    #[Validate('required|integer|min:1')]
    public $quantity;

    #[Validate('required|string|max:255|unique:books,sku')] // Made required (generated if empty)
    public $sku;

    #[Validate('nullable|numeric|min:0')]
    public $height;

    #[Validate('nullable|numeric|min:0')]
    public $width;

    #[Validate('nullable|numeric|min:0')]
    public $weight;

    public $uploadingImages = false;

    public $images = [];

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedImages()
    {
        $this->uploadingImages = true;
        $this->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        $this->uploadingImages = false;
    }

    public function generateSku()
    {
        do {
            $sku = 'BOOK-'.strtoupper(Str::random(8));
        } while (Book::where('sku', $sku)->exists());

        $this->sku = $sku;
    }

    #[Layout('components.layouts.seller')]
    public function render()
    {
        return view('livewire.seller.add-book', [
            'categories' => Category::all(),
            'authors' => Author::all(),
        ]);
    }

    public function nextStep()
    {
        // Validate Step 1 fields
        if ($this->currentStep == 1) {
            $this->validate([
                'title' => 'required|string|min:3',
                'slug' => 'required|string|max:255|unique:books,slug',
                'category_id' => 'required|exists:categories,id',
                'author_id' => 'required|exists:authors,id',
                'edition' => 'nullable|string|max:255',
                'publisher' => 'nullable|string|max:255',
                'sku' => 'required|string|max:255|unique:books,sku',
            ]);
        }

        // Validate Step 2 fields
        if ($this->currentStep == 2) {
            $this->validate([
                'language' => 'required|in:English,Hindi,Marathi,Bengali,Tamil',
                'total_pages' => 'nullable|integer|min:1',
                'isbn' => 'nullable|string|max:13|unique:books,isbn',
                'description' => 'nullable|string|max:5000',
                'mrp' => 'nullable|numeric|min:0|lt:price',
                'price' => 'required|numeric|min:0.01',
            ]);
        }

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function submit()
    {
        // Validate final step (step 3) + re-validate all previous rules for completeness
        $this->validate([
            // Step 1 re-check
            'title' => 'required|string|min:3',
            'slug' => 'required|string|max:255|unique:books,slug',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'edition' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'sku' => 'required|string|max:255|unique:books,sku',

            // Step 2 re-check
            'language' => 'required|in:English,Hindi,Marathi,Bengali,Tamil',
            'total_pages' => 'nullable|integer|min:1',
            'isbn' => 'nullable|string|max:13|unique:books,isbn',
            'description' => 'nullable|string|max:5000',
            'mrp' => 'nullable|numeric|min:0|lt:price',
            'price' => 'required|numeric|min:0.01',

            // Step 3
            'condition' => 'required|in:new,old',
            'quantity' => 'required|integer|min:1',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images' => 'required|array|min:1|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Added mimes for security
        ]);

        // Ensure SKU is generated if empty (fallback)
        if (empty($this->sku)) {
            $this->generateSku();
        }

        $book = Book::create([
            'title' => $this->title,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'category_id' => $this->category_id,
            'author_id' => $this->author_id,
            'edition' => $this->edition,
            'publisher' => $this->publisher,
            'language' => $this->language,
            'total_pages' => $this->total_pages,
            'isbn' => $this->isbn,
            'description' => $this->description,
            'mrp' => $this->mrp,
            'price' => $this->price,
            'condition' => $this->condition,
            'quantity' => $this->quantity,
            'height' => $this->height,
            'width' => $this->width,
            'weight' => $this->weight,
             
        ]);

        $imageUrls = [];
        $imageFileIds = [];

        if ($this->images && is_array($this->images)) {
            foreach ($this->images as $image) {
                try {
                    $uploadResult = ImageKitHelper::uploadImage(
                        $image,
                        'Kitabiadda/books/'
                    );

                    if ($uploadResult) {
                        $imageUrls[] = $uploadResult['url'];
                        $imageFileIds[] = $uploadResult['fileId'];
                    } else {
                        $this->dispatch('error', message: 'Image Upload Failed');

                        return;
                    }
                } catch (\Exception $e) {
                    \Log::error('Image upload error: '.$e->getMessage());
                    $this->dispatch('error', message: 'Image upload failed: '.$e->getMessage());

                    return;
                }
            }
        }

        foreach ($imageUrls as $index => $imageUrl) {
            Book_images::create([
                'book_id' => $book->id,
                'image_path' => $imageUrl,
                'image_file_id' => $imageFileIds[$index] ?? null,
                'is_primary' => $index === 0, // First image is primary
            ]);
        }

        $this->dispatch('notify', message: 'Book Added Successfully');
        $this->resetExcept('currentStep');
        $this->currentStep = 1;
    }
}