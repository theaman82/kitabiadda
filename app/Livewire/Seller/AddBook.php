<?php

namespace App\Livewire\Seller;

use App\Helpers\ImageKitHelper;
use App\Models\Author;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\Category;
use App\Models\publisher;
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

    public $title = '';
    public $slug = '';
    public $category_id = '';
    public $author_id = '';
    public $edition = '';
    public $publisher_name = '';
    public $language = '';
    public $total_pages = '';
    public $isbn = '';
    public $description = '';
    public $mrp = '';
    public $price = '';
    public $condition = '';
    public $quantity = '';
    public $sku = '';
    public $height = '';
    public $width = '';
    public $weight = '';

    public $uploadingImages = false;

    public $images = [];

    public $publishers = [];

    protected function rules()
    {
        $rules = [
            // Shared rules
            'title' => 'required|string|min:3',
            'slug' => 'required|string|max:255|unique:books,slug',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'edition' => 'nullable|string|max:255',
            'publisher_name' => 'nullable|string|max:255',
            'sku' => 'required|string|max:255|unique:books,sku',
            'language' => 'required|in:English,Hindi,Marathi,Bengali,Tamil',
            'total_pages' => 'nullable|integer|min:1',
            'isbn' => 'nullable|string|max:13|unique:books,isbn',
            'description' => 'nullable|string|max:5000',
            // Updated: MRP must be greater than or equal to price if provided
            'mrp' => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'price' => 'required|numeric|min:0.01',
            'condition' => 'required|in:new,old',
            'quantity' => 'required|integer|min:1',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images' => 'required|array|min:1|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Increased to 5MB (5120 KB)
        ];

        return $rules;
    }

    protected function validationAttributes()
    {
        return [
            'title' => 'Title',
            'slug' => 'Slug',
            'category_id' => 'Category',
            'author_id' => 'Author',
            'edition' => 'Edition',
            'publisher_name' => 'Publisher',
            'sku' => 'SKU',
            'language' => 'Language',
            'total_pages' => 'Total Pages',
            'isbn' => 'ISBN',
            'description' => 'Description',
            'mrp' => 'MRP',
            'price' => 'Price',
            'condition' => 'Condition',
            'quantity' => 'Quantity',
            'height' => 'Height',
            'width' => 'Width',
            'weight' => 'Weight',
            'images' => 'Images',
        ];
    }

    public function updated($propertyName)
    {
        // Enable live validation on key properties for real-time feedback
        $liveValidateFields = ['title', 'slug', 'category_id', 'author_id', 'sku', 'language', 'price', 'mrp', 'condition', 'quantity'];
        if (in_array($propertyName, $liveValidateFields) || str_starts_with($propertyName, 'images')) {
            $this->validateOnly($propertyName, $this->rules(), [], $this->validationAttributes());
        }

        // Custom live check for MRP >= Price (allowing equal)
        if ($propertyName === 'mrp' || $propertyName === 'price') {
            if ($this->mrp !== '' && $this->price !== '' && (float) $this->mrp < (float) $this->price) {
                $this->addError('mrp', 'MRP must be greater than or equal to the selling Price.');
            } else {
                $this->resetErrorBag('mrp');
            }
            if ((float) $this->price > (float) $this->mrp && $this->mrp !== '') {
                $this->addError('price', 'Selling Price must be less than or equal to MRP.');
            } else {
                $this->resetErrorBag('price');
            }
        }
    }

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
        $this->validateOnly('slug', $this->rules());
    }

    public function updatedImages()
    {
        $this->uploadingImages = true;
        $this->validateOnly('images', $this->rules());
        $this->uploadingImages = false;
    }

    public function generateSku()
    {
        do {
            $sku = 'BOOK-' . strtoupper(Str::random(8));
        } while (Book::where('sku', $sku)->exists());

        $this->sku = $sku;
        $this->validateOnly('sku', $this->rules());
    }

    public function nextStep()
    {
        // Step-specific validation
        if ($this->currentStep == 1) {
            $this->validate([
                'title' => $this->rules()['title'],
                'slug' => $this->rules()['slug'],
                'category_id' => $this->rules()['category_id'],
                'author_id' => $this->rules()['author_id'],
                'edition' => $this->rules()['edition'],
                'publisher_name' => $this->rules()['publisher_name'],
                'sku' => $this->rules()['sku'],
            ]);
        }

        if ($this->currentStep == 2) {
            $step2Rules = [
                'language' => $this->rules()['language'],
                'total_pages' => $this->rules()['total_pages'],
                'isbn' => $this->rules()['isbn'],
                'description' => $this->rules()['description'],
                'mrp' => $this->rules()['mrp'],
                'price' => $this->rules()['price'],
            ];
            $this->validate($step2Rules);

            // Additional cross-field check (allowing equal)
            if ($this->mrp !== '' && (float) $this->mrp < (float) $this->price) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'mrp' => 'MRP must be greater than or equal to the selling Price.',
                ]);
            }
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
        // Full validation on submit
        $validated = $this->validate($this->rules());

        // Extra check for MRP >= Price on submit (allowing equal)
        if ($validated['mrp'] !== null && (float) $validated['mrp'] < (float) $validated['price']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'mrp' => 'MRP must be greater than or equal to the selling Price.',
            ]);
        }
        if ((float) $validated['price'] > (float) $validated['mrp'] && $validated['mrp'] !== null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'price' => 'Selling Price must be less than or equal to MRP.',
            ]);
        }

        // Ensure SKU is generated if empty (fallback)
        if (empty($this->sku)) {
            $this->generateSku();
        }

        $publisher = null;

        if (!empty($this->publisher_name)) {
            $publisher = publisher::firstOrCreate(
                ['name' => $this->publisher_name]
            );
        }

        $book = Book::create([
            'title' => $this->title,
                'sold_by' => Auth::id(), // ✅ Add this line

            'slug' => $this->slug,
            'sku' => $this->sku,
            'category_id' => $this->category_id,
            'author_id' => $this->author_id,
            'edition' => $this->edition,
            'publisher_id' => $publisher?->id,
            'language' => $this->language,
            'total_pages' => $this->total_pages,
            'isbn' => $this->isbn,
            'description' => $this->description,
            'mrp' => $this->mrp ?: null,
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
                    \Log::error('Image upload error: ' . $e->getMessage());
                    $this->dispatch('error', message: 'Image upload failed: ' . $e->getMessage());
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
        $this->reset();

        $this->currentStep = 1;
        $this->publishers = publisher::orderBy('name')->get();
        return redirect()->route('manage-seller-books');

    }

    #[Layout('components.layouts.seller')]
    public function render()
    {
        $publisher = Publisher::firstOrCreate(['name' => $this->publisher_name]);
        $this->publishers = publisher::orderBy('name')->get();
        return view('livewire.admin.books.add-book', [
            'categories' => Category::all(),
            'authors' => Author::all(),
            'publishers' => $this->publishers,
        ]);
    }
}