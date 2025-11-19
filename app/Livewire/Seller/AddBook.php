<?php

namespace App\Livewire\Seller;

use App\Helpers\ImageKitHelper;
use App\Models\Author;
use App\Models\Book;
use App\Models\Book_images;
use App\Models\BookVariant;
use App\Models\Category;
use App\Models\Publisher;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddBook extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 3;

    // Book fields
    public $title = '';
    public $slug = '';
    public $category_id = '';
    public $author_ids = [];
    public $selectedAuthors = [];
    public $authorSearch = '';
    public $searchResults = [];
    public $edition = '';
    public $language = '';
    public $total_pages = '';
    public $isbn = '';
    public $description = '';
    public $height = '';
    public $width = '';
    public $weight = '';

    // Variant specific fields
    public $mrp = '';
    public $price = '';
    public $condition = 'new';
    public $quantity = '';
    public $sku = '';

    // Publisher fields
    public $publisherSearch = '';
    public $publisherResults = [];
    public $selectedPublisher = null;
    public $showNewPublisher = false;
    public $newPublisherName = '';

    // Other fields
    public $uploadingImages = false;
    public $images = [];
    public $is_draft = false;

    // Auto-fill functionality
    public $existingBooks = [];
    public $selectedExistingBook = null;
    public $isExistingBook = false;
    public $originalValues = []; // Store original auto-filled values
    public $hasModifiedFields = false; // Track if fields have been modified

    protected function rules()
    {
        $rules = [
            'title' => 'required|string|min:3',
            'category_id' => 'required|exists:categories,id',
            'author_ids' => 'required|array|min:1',
            'author_ids.*' => 'exists:authors,id',
            'language' => 'required|in:English,Hindi,Marathi,Bengali,Tamil',
            'price' => 'required|numeric|min:0.01',
            'condition' => 'required|in:new,old',
            'quantity' => 'required|integer|min:1',
            'sku' => 'required|string|max:255',
            'is_draft' => 'boolean',
        ];

        // Only validate these for new books, not for existing book variants
        if (!$this->isExistingBook || $this->hasModifiedFields) {
            $rules['slug'] = 'required|string|max:255|unique:books,slug';
            $rules['isbn'] = 'nullable|string|max:13|unique:books,isbn';
        }

        // Optional fields
        $optionalRules = [
            'publisherSearch' => 'nullable|string|max:255',
            'newPublisherName' => 'nullable|string|max:255|unique:publishers,name',
            'edition' => 'nullable|string|max:255',
            'total_pages' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:5000',
            'mrp' => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images' => 'nullable|array|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ];

        return array_merge($rules, $optionalRules);
    }

    protected function validationAttributes()
    {
        return [
            'author_ids' => 'authors',
            'author_ids.*' => 'author',
            'is_draft' => 'Draft status',
        ];
    }

    public function updated($propertyName)
    {
        $liveValidateFields = [
            'title', 'slug', 'category_id', 'author_ids', 'sku', 'language',
            'price', 'mrp', 'condition', 'quantity', 'is_draft',
        ];

        if (in_array($propertyName, $liveValidateFields) || str_starts_with($propertyName, 'images')) {
            $this->validateOnly($propertyName, $this->rules(), [], $this->validationAttributes());
        }

        if (in_array($propertyName, ['mrp', 'price'])) {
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

        // Check if fields have been modified from original auto-filled values
        if ($this->isExistingBook) {
            $this->checkForModifiedFields();
            
            // If title is changed from auto-filled value, regenerate slug
            if ($propertyName === 'title') {
                $this->slug = Str::slug($this->title);
            }
        }
    }

    // Check if any field has been modified from original auto-filled values
    public function checkForModifiedFields()
    {
        if (!$this->isExistingBook || empty($this->originalValues)) {
            $this->hasModifiedFields = false;
            return;
        }

        $fieldsToCheck = [
            'title', 'category_id', 'edition', 'language', 'total_pages', 
            'isbn', 'description', 'height', 'width', 'weight'
        ];

        foreach ($fieldsToCheck as $field) {
            if ($this->$field != ($this->originalValues[$field] ?? null)) {
                $this->hasModifiedFields = true;
                return;
            }
        }

        // Check authors
        $originalAuthorIds = $this->originalValues['author_ids'] ?? [];
        if (count($this->author_ids) != count($originalAuthorIds) || 
            array_diff($this->author_ids, $originalAuthorIds) || 
            array_diff($originalAuthorIds, $this->author_ids)) {
            $this->hasModifiedFields = true;
            return;
        }

        // Check publisher
        $originalPublisherId = $this->originalValues['publisher_id'] ?? null;
        $currentPublisherId = $this->selectedPublisher ? $this->selectedPublisher->id : null;
        if ($originalPublisherId != $currentPublisherId) {
            $this->hasModifiedFields = true;
            return;
        }

        $this->hasModifiedFields = false;
    }

    // Auto-fill functionality methods
    public function updatedTitle($value)
    {
        if (!$this->isExistingBook) {
            $this->slug = Str::slug($value);
            
            // Search for existing books when title has more than 2 characters
            if (strlen($value) > 2) {
                $this->existingBooks = Book::with(['category', 'authors', 'publisher'])
                    ->where('title', 'like', '%'.$value.'%')
                    ->orWhere('isbn', 'like', '%'.$value.'%')
                    ->limit(5)
                    ->get();
            } else {
                $this->existingBooks = [];
            }
            
            $this->validateOnly('slug', $this->rules());
        }
    }

    public function clearTitleSearch()
    {
        $this->title = '';
        $this->slug = '';
        $this->existingBooks = [];
        $this->selectedExistingBook = null;
        $this->isExistingBook = false;
        $this->originalValues = [];
        $this->hasModifiedFields = false;
        $this->resetForm();
    }

    public function selectExistingBook($bookId)
    {
        $book = Book::with(['category', 'authors', 'publisher'])->find($bookId);
        
        if ($book) {
            $this->selectedExistingBook = $book;
            $this->isExistingBook = true;
            $this->hasModifiedFields = false;
            
            // Store original values for comparison
            $this->originalValues = [
                'title' => $book->title,
                'slug' => $book->slug,
                'category_id' => $book->category_id,
                'edition' => $book->edition,
                'language' => $book->language,
                'total_pages' => $book->total_pages,
                'isbn' => $book->isbn,
                'description' => $book->description,
                'height' => $book->height,
                'width' => $book->width,
                'weight' => $book->weight,
                'author_ids' => $book->authors->pluck('id')->toArray(),
                'publisher_id' => $book->publisher ? $book->publisher->id : null,
            ];

            // Auto-fill the form with existing book data
            $this->title = $book->title;
            $this->slug = $book->slug;
            $this->category_id = $book->category_id;
            $this->edition = $book->edition;
            $this->language = $book->language;
            $this->total_pages = $book->total_pages;
            $this->isbn = $book->isbn;
            $this->description = $book->description;
            $this->height = $book->height;
            $this->width = $book->width;
            $this->weight = $book->weight;

            // Fill authors
            $this->author_ids = $book->authors->pluck('id')->toArray();
            $this->selectedAuthors = $book->authors->pluck('name', 'id')->toArray();

            // Fill publisher
            if ($book->publisher) {
                $this->selectedPublisher = $book->publisher;
                $this->publisherSearch = $book->publisher->name;
            }

            $this->existingBooks = [];
            
            // Generate SKU for the variant
            $this->generateSku();
        }
    }

    public function clearExistingBook()
    {
        $this->selectedExistingBook = null;
        $this->isExistingBook = false;
        $this->originalValues = [];
        $this->hasModifiedFields = false;
        $this->existingBooks = [];
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->title = '';
        $this->slug = '';
        $this->category_id = '';
        $this->author_ids = [];
        $this->selectedAuthors = [];
        $this->edition = '';
        $this->language = '';
        $this->total_pages = '';
        $this->isbn = '';
        $this->description = '';
        $this->height = '';
        $this->width = '';
        $this->weight = '';
        $this->selectedPublisher = null;
        $this->publisherSearch = '';
        $this->mrp = '';
        $this->price = '';
        $this->condition = 'new';
        $this->quantity = '';
        $this->sku = '';
        $this->images = [];
    }

    // Publisher methods
    public function updatedPublisherSearch($value)
    {
        if (strlen($value) > 1) {
            $this->publisherResults = Publisher::where('name', 'like', '%'.$value.'%')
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
            $this->publisherSearch = $publisher->name;
            $this->publisherResults = [];
            $this->showNewPublisher = false;
            
            if ($this->isExistingBook) {
                $this->checkForModifiedFields();
            }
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
        $this->publisherSearch = $publisher->name;
        $this->newPublisherName = '';
        $this->showNewPublisher = false;
        $this->publisherResults = [];
        
        if ($this->isExistingBook) {
            $this->checkForModifiedFields();
        }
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
        $this->publisherSearch = '';
        $this->publisherResults = [];
        $this->showNewPublisher = false;
        $this->newPublisherName = '';
        
        if ($this->isExistingBook) {
            $this->checkForModifiedFields();
        }
    }

    // Author methods
    public function updatedAuthorSearch($value)
    {
        if (strlen($value) > 1) {
            $this->searchResults = Author::where(function ($query) use ($value) {
                $query->where('name', 'like', '%'.$value.'%')
                    ->orWhere('name', 'like', '%'.strtolower($value).'%')
                    ->orWhere('name', 'like', '%'.strtoupper($value).'%');
            })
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
        $this->validateOnly('author_ids', $this->rules(), [], $this->validationAttributes());
        
        if ($this->isExistingBook) {
            $this->checkForModifiedFields();
        }
    }

    public function removeAuthor($authorId)
    {
        if (($key = array_search($authorId, $this->author_ids)) !== false) {
            unset($this->author_ids[$key]);
            unset($this->selectedAuthors[$authorId]);
        }

        $this->author_ids = array_values($this->author_ids);
        $this->validateOnly('author_ids', $this->rules(), [], $this->validationAttributes());
        
        if ($this->isExistingBook) {
            $this->checkForModifiedFields();
        }
    }

    public function resetAuthorSearch()
    {
        $this->authorSearch = '';
        $this->searchResults = [];
    }

    // Image methods
    public function removeImage($index)
    {
        if (isset($this->images[$index])) {
            array_splice($this->images, $index, 1);
        }
    }

    public function updatedImages($value)
    {
        if (count($this->images) > 4) {
            $this->images = array_slice($this->images, 0, 4);
            session()->flash('error', 'Maximum 4 images allowed. Please select one by one.');
        }
    }

    // SKU method
    public function generateSku()
    {
        do {
            $sku = 'BOOK-'.strtoupper(Str::random(8));
        } while (BookVariant::where('sku', $sku)->exists());

        $this->sku = $sku;
    }

    // Step navigation methods
    public function nextStep()
    {
        if ($this->currentStep == 1) {
            $validationRules = [
                'title' => $this->rules()['title'],
                'category_id' => $this->rules()['category_id'],
                'author_ids' => $this->rules()['author_ids'],
                'author_ids.*' => $this->rules()['author_ids.*'],
                'sku' => $this->rules()['sku'],
            ];

            // Only validate slug for new books or modified existing books
            if (!$this->isExistingBook || $this->hasModifiedFields) {
                $validationRules['slug'] = $this->rules()['slug'];
            }

            $this->validate($validationRules);
        }

        if ($this->currentStep == 2) {
            $this->validate([
                'language' => $this->rules()['language'],
                'price' => $this->rules()['price'],
                'mrp' => $this->rules()['mrp'],
            ]);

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

    public function saveAsDraft()
    {
        $this->is_draft = true;
        $this->submit();
    }

    // Submit method
    public function submit()
    {
        DB::beginTransaction();
        
        try {
            \Log::info('Starting book submission process', [
                'title' => $this->title,
                'isExistingBook' => $this->isExistingBook,
                'hasModifiedFields' => $this->hasModifiedFields
            ]);

            $validated = $this->validate($this->rules());

            if ($validated['mrp'] !== null && (float) $validated['mrp'] < (float) $validated['price']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'mrp' => 'MRP must be greater than or equal to the selling Price.',
                ]);
            }

            if (empty($this->sku)) {
                $this->generateSku();
            }

            // Handle publisher
            $publisher = null;
            if ($this->selectedPublisher) {
                $publisher = $this->selectedPublisher;
            } elseif ($this->publisherSearch) {
                $publisher = Publisher::firstOrCreate([
                    'name' => trim($this->publisherSearch),
                ]);
                \Log::info('Publisher created/retrieved', ['publisher_id' => $publisher->id]);
            }

            // Check if we should create a new book or use existing one
            $useExistingBook = $this->isExistingBook && !$this->hasModifiedFields;
            
            if ($useExistingBook && $this->selectedExistingBook) {
                $book = $this->selectedExistingBook;
                \Log::info('Using existing book', ['book_id' => $book->id]);
            } else {
                \Log::info('Creating new book', [
                    'title' => $this->title,
                    'category_id' => $this->category_id,
                    'publisher_id' => $publisher?->id
                ]);

                $bookData = [
                    'title' => $this->title,
                    'slug' => $this->slug,
                    'category_id' => $this->category_id,
                    'edition' => $this->edition,
                    'publisher_id' => $publisher?->id,
                    'language' => $this->language,
                    'total_pages' => $this->total_pages ? (int) $this->total_pages : null,
                    'isbn' => $this->isbn,
                    'description' => $this->description,
                    'height' => $this->height ? (float) $this->height : null,
                    'width' => $this->width ? (float) $this->width : null,
                    'weight' => $this->weight ? (float) $this->weight : null,
                    'is_draft' => $this->is_draft,
                ];

                \Log::info('Book data prepared', $bookData);

                $book = Book::create($bookData);
                \Log::info('Book created successfully', ['book_id' => $book->id]);

                // Attach authors to new book
                if (count($this->author_ids) > 0) {
                    $book->authors()->attach($this->author_ids);
                    \Log::info('Authors attached', ['author_ids' => $this->author_ids]);
                }

                // Upload and save images for new book
                if ($this->images && is_array($this->images) && count($this->images) > 0) {
                    \Log::info('Processing images', ['count' => count($this->images)]);
                    $imageUrls = [];
                    $imageFileIds = [];

                    foreach ($this->images as $index => $image) {
                        try {
                            \Log::info('Uploading image', [
                                'index' => $index,
                                'name' => $image->getClientOriginalName(),
                                'size' => $image->getSize()
                            ]);
                            
                            $uploadResult = ImageKitHelper::uploadImage(
                                $image,
                                'Kitabiadda/books/'
                            );

                            if ($uploadResult && isset($uploadResult['url']) && isset($uploadResult['fileId'])) {
                                $imageUrls[] = $uploadResult['url'];
                                $imageFileIds[] = $uploadResult['fileId'];
                                \Log::info('Image uploaded successfully', [
                                    'url' => $uploadResult['url'],
                                    'fileId' => $uploadResult['fileId']
                                ]);
                            } else {
                                \Log::error('Image upload failed - invalid response', ['result' => $uploadResult]);
                                throw new \Exception('Image Upload Failed: Invalid response from image service');
                            }
                        } catch (\Exception $e) {
                            \Log::error('Image upload error: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
                            throw new \Exception('Image upload failed: '.$e->getMessage());
                        }
                    }

                    // Save images to database
                    foreach ($imageUrls as $index => $imageUrl) {
                        try {
                            Book_images::create([
                                'book_id' => $book->id,
                                'image_path' => $imageUrl,
                                'image_file_id' => $imageFileIds[$index],
                                'is_primary' => $index === 0,
                            ]);
                            \Log::info('Book image saved to database', [
                                'book_id' => $book->id,
                                'image_url' => $imageUrl
                            ]);
                        } catch (\Exception $e) {
                            \Log::error('Failed to save book image to database: '.$e->getMessage());
                            throw new \Exception('Failed to save book images to database');
                        }
                    }
                } else {
                    \Log::info('No images to process for new book');
                }
            }

            // Create book variant
            \Log::info('Creating book variant', [
                'book_id' => $book->id,
                'sku' => $this->sku,
                'price' => $this->price,
                'quantity' => $this->quantity
            ]);

            $bookVariant = BookVariant::create([
                'book_id' => $book->id,
                'condition' => $this->condition,
                'price' => $this->price,
                'quantity' => $this->quantity,
                'sold_by' => Auth::id(),
                'sku' => $this->sku,
                'mrp' => $this->mrp ?: null,
                'status' => $this->is_draft ? 'inactive' : 'active',
            ]);

            \Log::info('Book variant created successfully', ['variant_id' => $bookVariant->id]);

            DB::commit();

            $message = $useExistingBook ? 
                'Book variant added successfully!' : 
                'Book '.($this->is_draft ? 'saved as draft' : 'added').' successfully!';

            \Log::info('Book submission completed successfully', ['message' => $message]);

            $this->dispatch('notify', message: $message);
            $this->reset();
            $this->currentStep = 1;

            return redirect()->route('seller.books.list');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Book creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => [
                    'title' => $this->title,
                    'isExistingBook' => $this->isExistingBook,
                    'hasModifiedFields' => $this->hasModifiedFields,
                    'sku' => $this->sku,
                    'category_id' => $this->category_id,
                ]
            ]);
            
            $this->dispatch('error', message: 'Failed to create book: ' . $e->getMessage());
            session()->flash('error', 'Failed to create book: ' . $e->getMessage());
        }
    }

    #[Layout('components.layouts.seller')]
    public function render()
    {
        return view('livewire.seller.add-book', [
            'categories' => Category::all(),
            'authors' => Author::all(),
            'publishers' => Publisher::orderBy('name')->get(),
        ]);
    }
}