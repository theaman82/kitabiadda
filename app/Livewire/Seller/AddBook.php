<?php

namespace App\Livewire\Seller;

use App\Helpers\ImageKitHelper;
use App\Models\Author;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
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

    public $is_draft = false;   // Already in your code

    public $publishers = [];

    protected function rules()
    {
        return [
            'title'          => 'required|string|min:3',
            'slug'           => 'required|string|max:255|unique:books,slug',
            'category_id'    => 'required|exists:categories,id',
            'author_id'      => 'required|exists:authors,id',
            'edition'        => 'nullable|string|max:255',
            'publisher_name' => 'nullable|string|max:255',
            'sku'            => 'required|string|max:255|unique:books,sku',
            'language'       => 'required|in:English,Hindi,Marathi,Bengali,Tamil',
            'total_pages'    => 'nullable|integer|min:1',
            'isbn'           => 'nullable|string|max:13|unique:books,isbn',
            'description'    => 'nullable|string|max:5000',
            'mrp'            => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'price'          => 'required|numeric|min:0.01',
            'condition'      => 'required|in:new,old',
            'quantity'       => 'required|integer|min:1',
            'height'         => 'nullable|numeric|min:0',
            'width'          => 'nullable|numeric|min:0',
            'weight'         => 'nullable|numeric|min:0',
            'images'         => 'required|array|min:1|max:4',
            'images.*'       => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_draft'       => 'boolean',
        ];
    }

    protected function validationAttributes()
    {
        return [
            'is_draft' => 'Draft status',
        ];
    }

    public function updated($propertyName)
    {
        $liveValidateFields = [
            'title','slug','category_id','author_id','sku','language',
            'price','mrp','condition','quantity','is_draft'
        ];

        if (in_array($propertyName, $liveValidateFields) || str_starts_with($propertyName, 'images')) {
            $this->validateOnly($propertyName, $this->rules(), [], $this->validationAttributes());
        }

        if (in_array($propertyName, ['mrp','price'])) {
            if ($this->mrp !== '' && $this->price !== '' && (float)$this->mrp < (float)$this->price) {
                $this->addError('mrp', 'MRP must be greater than or equal to the selling Price.');
            } else {
                $this->resetErrorBag('mrp');
            }
            if ((float)$this->price > (float)$this->mrp && $this->mrp !== '') {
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
        if ($this->currentStep == 1) {
            $this->validate([
                'title'          => $this->rules()['title'],
                'slug'           => $this->rules()['slug'],
                'category_id'    => $this->rules()['category_id'],
                'author_id'      => $this->rules()['author_id'],
                'edition'        => $this->rules()['edition'],
                'publisher_name' => $this->rules()['publisher_name'],
                'sku'            => $this->rules()['sku'],
            ]);
        }

        if ($this->currentStep == 2) {
            $this->validate([
                'language'    => $this->rules()['language'],
                'total_pages' => $this->rules()['total_pages'],
                'isbn'        => $this->rules()['isbn'],
                'description' => $this->rules()['description'],
                'mrp'         => $this->rules()['mrp'],
                'price'       => $this->rules()['price'],
            ]);

            if ($this->mrp !== '' && (float)$this->mrp < (float)$this->price) {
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

    // -------------------------------------------------
    //  NEW: Save as Draft – uses your existing submit()
    // -------------------------------------------------
    public function saveAsDraft()
    {
        $this->is_draft = true;     // Force draft
        $this->submit();            // Reuse your full logic
    }

    public function submit()
    {
        $validated = $this->validate($this->rules());

        if ($validated['mrp'] !== null && (float)$validated['mrp'] < (float)$validated['price']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'mrp' => 'MRP must be greater than or equal to the selling Price.',
            ]);
        }
        if ((float)$validated['price'] > (float)$validated['mrp'] && $validated['mrp'] !== null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'price' => 'Selling Price must be less than or equal to MRP.',
            ]);
        }

        if (empty($this->sku)) {
            $this->generateSku();
        }

        $publisher = null;
        if (!empty($this->publisher_name)) {
            $publisher = Publisher::firstOrCreate(['name' => $this->publisher_name]);
        }

        $book = Book::create([
            'title'        => $this->title,
            'sold_by'      => Auth::id(),
            'slug'         => $this->slug,
            'sku'          => $this->sku,
            'category_id'  => $this->category_id,
            'author_id'    => $this->author_id,
            'edition'      => $this->edition,
            'publisher_id' => $publisher?->id,
            'language'     => $this->language,
            'total_pages'  => $this->total_pages,
            'isbn'         => $this->isbn,
            'description'  => $this->description,
            'mrp'          => $this->mrp ?: null,
            'price'        => $this->price,
            'condition'    => $this->condition,
            'quantity'     => $this->quantity,
            'height'       => $this->height,
            'width'        => $this->width,
            'weight'       => $this->weight,
            'is_draft'     => $this->is_draft ? true : false,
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
                        $imageUrls[]    = $uploadResult['url'];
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
                'book_id'       => $book->id,
                'image_path'    => $imageUrl,
                'image_file_id' => $imageFileIds[$index] ?? null,
                'is_primary'    => $index === 0,
            ]);
        }

        $this->dispatch('notify', message: 'Book ' . ($this->is_draft ? 'saved as draft' : 'added') . ' successfully!');
        $this->reset();
        $this->currentStep = 1;
        $this->publishers = Publisher::orderBy('name')->get();

        return redirect()->route('manage-seller-books');
    }

    #[Layout('components.layouts.seller')]
    public function render()
    {
        $this->publishers = Publisher::orderBy('name')->get();

        return view('livewire.admin.books.add-book', [
            'categories' => Category::all(),
            'authors'    => Author::all(),
            'publishers' => $this->publishers,
        ]);
    }
}