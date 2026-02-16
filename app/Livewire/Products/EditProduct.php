<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Enums\ProductType;
use App\Enums\ProductMaterial;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class EditProduct extends Component
{
    use WithFileUploads;

    public Product $product;

    #[Validate('required|string|max:255')]
    public string $name = '';

    // SKU validation is special, handled in save()
    public string $sku = '';

    #[Validate('required|exists:categories,id')]
    public $category_id = '';

    #[Validate('nullable')]
    public string $material = '';

    #[Validate('nullable|string')]
    public string $description = '';

    #[Validate('required|numeric|min:0')]
    public $cost_price = '';

    #[Validate('required|numeric|min:0')]
    public $selling_price = '';

    #[Validate('required|integer|min:0')]
    public $quantity_in_stock = 0;

    #[Validate('nullable|image|max:2048')]
    public $photo; // New photo

    public $existingPhoto;

    public array $productAttributes = [];

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->sku = $product->sku;
        $this->category_id = $product->category_id;
        $this->material = $product->material?->value ?? '';
        $this->description = $product->description ?? '';
        $this->cost_price = $product->cost_price;
        $this->selling_price = $product->selling_price;
        $this->quantity_in_stock = $product->quantity_in_stock;
        $this->existingPhoto = $product->photo;
        
        $this->productAttributes = $product->attributes ?? [];
        if (empty($this->productAttributes)) {
            $this->addProductAttribute();
        }
    }

    public function addProductAttribute()
    {
        $this->productAttributes[] = ['key' => '', 'value' => ''];
    }

    public function removeProductAttribute($index)
    {
        unset($this->productAttributes[$index]);
        $this->productAttributes = array_values($this->productAttributes); // Re-index
    }

    public function updatedCategoryId()
    {
        $this->generateSku();
    }

    public function updatedMaterial()
    {
        $this->generateSku();
    }

    public function generateSku()
    {
        $catPrefix = 'GEN';
        if ($this->category_id) {
            $category = \App\Models\Category::find($this->category_id);
            if ($category) {
                // Use first 3 letters of slug or name
                $catPrefix = strtoupper(substr($category->slug, 0, 3));
            }
        }

        $materialPrefix = $this->material ? strtoupper(substr($this->material, 0, 3)) : 'GEN';
        $uniqueId = strtoupper(substr(uniqid(), -4));

        $this->sku = "{$catPrefix}-{$materialPrefix}-{$uniqueId}";
    }

    public function save()
    {
        $this->validate([
            'sku' => 'required|unique:products,sku,'.$this->product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'material' => 'nullable',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'quantity_in_stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:2048',
        ]);

        $path = $this->existingPhoto;
        if ($this->photo) {
            $path = $this->photo->store('products', 'public');
            // Delete old photo if exists?
            if ($this->existingPhoto) {
                Storage::disk('public')->delete($this->existingPhoto);
            }
        }

        // Backward compatibility: Determine legacy 'type' from category if possible
        $category = \App\Models\Category::find($this->category_id);
        $legacyType = $category ? \App\Enums\ProductType::tryFrom($category->slug) : null;
        $legacyType = $legacyType ?? \App\Enums\ProductType::OTHER;

        $this->product->update([
            'name' => $this->name,
            'sku' => $this->sku,
            'category_id' => $this->category_id,
            'type' => $legacyType, // Legacy
            'material' => $this->material ?: null,
            'description' => $this->description,
            'cost_price' => $this->cost_price,
            'selling_price' => $this->selling_price,
            'quantity_in_stock' => $this->quantity_in_stock,
            'photo' => $path,
            'attributes' => $this->productAttributes,
        ]);

        notify()->success()->title('Success')->message('Product updated successfully.')->send();

        return $this->redirect(route('products.index', ['tenant' => auth()->user()->currentBusiness->slug]), navigate: true);
    }

    /**
     * Delete the product.
     */
    public function deleteProduct(): void
    {
        if ($this->product->photo) {
            Storage::disk('public')->delete($this->product->photo);
        }

        $this->product->delete();

        notify()->success()->title('Success')->message('Product deleted successfully.')->send();

        $this->redirect(route('products.index', ['tenant' => auth()->user()->currentBusiness->slug]), navigate: true);
    }

    public function render()
    {
        return view('livewire.products.edit-product', [
            'categories' => \App\Models\Category::orderBy('name')->get(),
        ]);
    }
}
