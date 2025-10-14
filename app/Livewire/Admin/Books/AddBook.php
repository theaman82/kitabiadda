<?php

namespace App\Livewire\Admin\Books;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

class AddBook extends Component
{
    public $currentStep = 1;
    public $totalSteps = 3;

    public $title, $slug, $category_id, $author_id, $edition, $publisher, $language, $total_pages, $isbn, $description, $mrp, $price, $condition, $quantity, $sku, $height, $width, $weight;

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
            'weight' => 'nullable'
        ]);

        // Save the book
        Book::create([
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

        $this->dispatch('notify', message: 'Book Added Successfully');
        $this->resetExcept('currentStep');
        $this->currentStep = 1;
    }
}
