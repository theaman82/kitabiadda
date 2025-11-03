<?php

namespace App\Livewire\Seller;

use App\Helpers\ImageKitHelper;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\BookImage; // ← Use consistent model
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class ViewBook extends Component
{
    use WithFileUploads;

    #[Layout('components.layouts.seller')]

    public Book $book;

    public $editing = false;

    // ---------- Editable fields ----------
    public $title, $isbn, $sku, $edition;
    public $authorName, $publisherName;
    public $mrp, $price, $quantity, $lowStockAlert = 5;
    public $selectedCategoryId;
    public $language, $condition;
    public $total_pages, $height, $width, $weight, $format = 'Paperback';
    public $description;

    // ---------- File uploads ----------
    public $newCover;      // Only for replacing cover
    public $newImages = []; // Only for adding extra images

    // ---------- Helpers ----------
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
            'author', 'publisher', 'category', 'images', 'primaryImage'
        ])->where('slug', $slug)->firstOrFail();

        $this->syncFromBook();
        $this->refreshCoverUrl();
    }

    private function syncFromBook()
    {
        $this->title          = $this->book->title;
        $this->isbn           = $this->book->isbn;
        $this->sku            = $this->book->sku;
        $this->edition        = $this->book->edition;

        $this->authorName     = $this->book->author?->name;
        $this->publisherName  = $this->book->publisher?->name;

        $this->mrp            = $this->book->mrp;
        $this->price          = $this->book->price;
        $this->quantity       = $this->book->quantity;
        $this->lowStockAlert  = $this->book->low_stock_threshold ?? 5;

        $this->selectedCategoryId = $this->book->category?->id;
        $this->language       = $this->book->language;
        $this->condition      = $this->book->condition;

        $this->total_pages    = $this->book->total_pages;
        $this->height         = $this->book->height;
        $this->width          = $this->book->width;
        $this->weight         = $this->book->weight;
        $this->format         = $this->book->format ?? 'Paperback';

        $this->description    = $this->book->description;
    }

    private function loadCategories()
    {
        $this->categories = Category::orderBy('name')->get();
    }

    private function refreshCoverUrl()
    {
        $this->coverUrl = $this->newCover
            ? $this->newCover->temporaryUrl()
            : ($this->book->primaryImage?->image_path ?? asset('images/no-image.png'));
    }

    // -----------------------------------------------------------------
    // Edit Mode
    // -----------------------------------------------------------------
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
        $this->loadCategories();
    }

    public function save()
    {
        $this->validate([
            'title'               => 'required|string|max:255',
            'isbn'                => 'nullable|string|max:20',
            'mrp'                 => 'required|numeric|min:0',
            'price'               => 'required|numeric|min:0|lte:mrp',
            'quantity'            => 'required|integer|min:0',
            'selectedCategoryId'  => 'nullable|exists:categories,id',
            'newCover'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'newImages.*'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // ---- 1. Update main book record ----
        $this->book->update([
            'title'               => $this->title,
            'isbn'                => $this->isbn,
            'sku'                 => $this->sku,
            'edition'             => $this->edition,
            'mrp'                 => $this->mrp,
            'price'               => $this->price,
            'quantity'            => $this->quantity,
            'low_stock_threshold'=> $this->lowStockAlert,
            'language'            => $this->language,
            'condition'           => $this->condition,
            'total_pages'         => $this->total_pages,
            'height'              => $this->height,
            'width'               => $this->width,
            'weight'              => $this->weight,
            'format'              => $this->format,
            'description'         => $this->description,
        ]);

        // ---- 2. Author (find-or-create) ----
        if ($this->authorName) {
            $author = Author::firstOrCreate(['name' => trim($this->authorName)]);
            $this->book->author()->associate($author);
        }

        // ---- 3. Publisher (find-or-create) ----
        if ($this->publisherName) {
            $pub = Publisher::firstOrCreate(['name' => trim($this->publisherName)]);
            $this->book->publisher()->associate($pub);
        }

        // ---- 4. Category (link by ID) ----
        if ($this->selectedCategoryId) {
            $this->book->category()->associate($this->selectedCategoryId);
        } else {
            $this->book->category()->dissociate();
        }

        $this->book->save();

        // -----------------------------------------------------------------
        // 5. REPLACE COVER IMAGE (only if newCover is uploaded)
        // -----------------------------------------------------------------
        if ($this->newCover) {
            // Delete old cover from ImageKit
            if ($this->book->primaryImage) {
                ImageKitHelper::deleteImage($this->book->primaryImage->image_file_id);
                $this->book->primaryImage->delete();
            }

            // Upload new cover
            $upload = ImageKitHelper::uploadImage($this->newCover, 'Kitabiadda/books/');
            if (!$upload) {
                $this->addError('newCover', 'Failed to upload cover image.');
                return;
            }

            // Insert as **first image** → becomes primary
            $this->book->images()->create([
                'image_path'     => $upload['url'],
                'image_file_id'  => $upload['fileId'],
                'is_primary'     => true,
            ]);
        }

        // -----------------------------------------------------------------
        // 6. ADD EXTRA IMAGES (only if newImages are uploaded)
        // -----------------------------------------------------------------
        if ($this->newImages) {
            foreach ($this->newImages as $img) {
                $upload = ImageKitHelper::uploadImage($img, 'Kitabiadda/books/');
                if (!$upload) {
                    $this->addError('newImages', 'Failed to upload one of the images.');
                    continue;
                }

                $this->book->images()->create([
                    'image_path'     => $upload['url'],
                    'image_file_id'  => $upload['fileId'],
                    'is_primary'     => false,
                ]);
            }
        }

        // -----------------------------------------------------------------
        // 7. ENSURE FIRST IMAGE IS PRIMARY
        // -----------------------------------------------------------------
        $this->ensureFirstImageIsPrimary();

        $this->editing = false;
        $this->reset('newCover', 'newImages');
        $this->book->load('images', 'primaryImage');
        $this->refreshCoverUrl();

        session()->flash('message', 'Book updated successfully.');
    }

    /**
     * Always make the **first image** (by ID) the primary one.
     */
    private function ensureFirstImageIsPrimary()
    {
        $firstImage = $this->book->images()->orderBy('id', 'asc')->first();

        if ($firstImage) {
            $this->book->images()->update(['is_primary' => false]);
            $firstImage->update(['is_primary' => true]);
            $this->book->load('primaryImage');
        }
    }

    // -----------------------------------------------------------------
    // Remove any image (extra or cover)
    // -----------------------------------------------------------------
    public function removeImage($id)
    {
        $img = Book_images::findOrFail($id);

        // Delete from ImageKit
        if ($img->image_file_id) {
            ImageKitHelper::deleteImage($img->image_file_id);
        }

        // Delete from DB
        $img->delete();

        // Re-assign primary if this was the primary
        $this->ensureFirstImageIsPrimary();

        $this->book->load('images', 'primaryImage');
        $this->refreshCoverUrl();
    }

    // -----------------------------------------------------------------
    // Livewire: Update cover preview
    // -----------------------------------------------------------------
    public function updatedNewCover()
    {
        $this->refreshCoverUrl();
    }

    public function render()
    {
        return view('livewire.seller.view-book');
    }
}