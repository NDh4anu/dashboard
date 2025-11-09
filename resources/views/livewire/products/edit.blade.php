<?php

use App\Models\Product;
use Livewire\Volt\Component;

new class extends Component {
    public Product $product;
    public $name;
    public $description;
    public $price;
    public $stock;

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $this->product->update($validated);

        session()->flash('message', 'Product updated successfully.');

        return $this->redirect(route('products.index'), navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <flux:button :href="route('products.index')" wire:navigate icon="arrow-left" variant="ghost">
            Back to Products
        </flux:button>
    </div>

    <flux:heading size="xl" class="mb-6">Edit Product</flux:heading>

    <form wire:submit="save" class="max-w-2xl space-y-6">
        <flux:field>
            <flux:label>Product Name</flux:label>
            <flux:input wire:model="name" placeholder="Enter product name" />
            <flux:error name="name" />
        </flux:field>

        <flux:field>
            <flux:label>Description</flux:label>
            <flux:textarea wire:model="description" placeholder="Enter product description" rows="4" />
            <flux:error name="description" />
        </flux:field>

        <flux:field>
            <flux:label>Price</flux:label>
            <flux:input wire:model="price" type="number" step="0.01" placeholder="0.00" />
            <flux:error name="price" />
        </flux:field>

        <flux:field>
            <flux:label>Stock</flux:label>
            <flux:input wire:model="stock" type="number" placeholder="0" />
            <flux:error name="stock" />
        </flux:field>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">
                Update Product
            </flux:button>
            <flux:button :href="route('products.index')" wire:navigate variant="ghost">
                Cancel
            </flux:button>
        </div>
    </form>
</div>
