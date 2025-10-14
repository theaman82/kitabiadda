<?php

namespace App\Livewire\Admin\Books;

use App\Helpers\ImageKitHelper;
use App\Models\Author;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddBook extends Component
{
    use WithFileUploads;
    public $currentStep = 1;
    public $totalSteps = 3;

    public $title, $slug, $category_id, $author_id, $edition, $publisher, $language, $total_pages, $isbn, $description, $mrp, $price, $condition, $quantity, $sku, $height, $width, $weight;

    public $images = [];
    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }
    public function generateSku()
    {
        do {
            $sku = 'BOOK-' . strtoupper(Str::random(8));
        } while (Book::where('sku', $sku)->exists());

        $this->sku = $sku;
    }
    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.books.add-book', [
            'categories' => Category::all(),
            'authors' => Author::all(),
        ]);
    }

    public function nextStep()
    {
        if ($this->currentStep == 1) {
            $this->validate([
                'title' => 'required|string|min:3',
                'slug' => 'required|string|max:255|unique:books,slug',
                'sku' => 'nullable|string|max:255|unique:books,sku',
                'category_id' => 'required|exists:categories,id',
                'author_id' => 'required|exists:authors,id',
                'edition' => 'nullable|string|max:255',
                'publisher' => 'nullable|string|max:255',
            ]);
        }

        if ($this->currentStep == 2) {
            $this->validate([
                'language' => 'nullable|string|max:255',
                'total_pages' => 'nullable|integer|min:1',
                'description' => 'nullable|string',
                'mrp' => 'nullable|numeric|min:0',
                'price' => 'required|numeric|min:0',
                'isbn' => 'nullable|string|max:13|unique:books,isbn',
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
        // Validate final step (step 3)
        $this->validate([
            'condition' => 'nullable|in:new,old',
            'quantity' => 'required|integer|min:0',
            'height' => 'nullable',
            'width' => 'nullable',
            'weight' => 'nullable',
            'images' => 'required|array|min:1|max:4',
            'images.*' => 'image|max:2048',
        ]);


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
                    \Log::error('Image upload error: ' . $e->getMessage());
                    $this->dispatch('Image upload failed: ' . $e->getMessage());
                    return;
                }
            }
        }

        foreach ($imageUrls as $key => $imageUrl) {
            Book_images::create([
                'book_id' => $book->id,
                'image_path' => $imageUrl,
                'image_file_id' => $imageFileIds[$key],
            ]);
        }
        $this->dispatch('notify', message: 'Book Added Successfully');
        $this->resetExcept('currentStep');
        $this->currentStep = 1;
    }


}