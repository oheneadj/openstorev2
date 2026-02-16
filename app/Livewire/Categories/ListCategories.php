<?php

namespace App\Livewire\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ListCategories extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $isEditing = false;
    public ?int $editingCategoryId = null;
    public string $sortBy = 'name';
    public string $sortDirection = 'asc';

    #[Validate('required|string|max:255|unique:categories,name')]
    public string $name = '';

    public string $description = '';
    
    #[Validate('nullable|exists:categories,id')]
    public ?int $parent_id = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetValidation();
        $this->reset(['name', 'description', 'parent_id', 'editingCategoryId', 'isEditing']);
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate();

        Category::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'parent_id' => $this->parent_id,
        ]);

        $this->showModal = false;
        notify()->success()->title('Success')->message('Category created successfully.')->send();
        
        return redirect()->route('categories.index', ['tenant' => auth()->user()->currentBusiness->slug]);
    }

    public function edit(Category $category)
    {
        $this->resetValidation();
        $this->editingCategoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->parent_id = $category->parent_id;
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $this->editingCategoryId,
            'description' => 'nullable|string',
        ]);

        $category = Category::findOrFail($this->editingCategoryId);
        $category->update([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'parent_id' => $this->parent_id,
        ]);

        $this->showModal = false;
        notify()->success()->title('Success')->message('Category updated successfully.')->send();
        
        return redirect()->route('categories.index', ['tenant' => auth()->user()->currentBusiness->slug]);
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        if ($category->is_default) {
            notify()->error()->title('Action Failed')->message('The default category cannot be deleted.')->send();
            return redirect()->route('categories.index', ['tenant' => auth()->user()->currentBusiness->slug]);
        }

        // Reassign products to Uncategorized
        if ($category->products()->exists()) {
            $defaultCategory = Category::where('business_id', auth()->user()->current_business_id)
                ->where('is_default', true)
                ->first();
            
            if ($defaultCategory) {
                $category->products()->update(['category_id' => $defaultCategory->id]);
            }
        }

        $category->delete();
        notify()->success()->title('Success')->message('Category deleted successfully. All products have been moved to Uncategorized.')->send();
        
        return redirect()->route('categories.index', ['tenant' => auth()->user()->currentBusiness->slug]);
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $categories = Category::query()
            ->withCount('products')
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.categories.list-categories', [
            'categories' => $categories,
            'parents' => Category::where('id', '!=', $this->editingCategoryId)->orderBy('name')->get(),
        ]);
    }
}
