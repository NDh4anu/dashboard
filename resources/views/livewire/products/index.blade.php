<?php

use App\Models\Product;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $search = '';

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        session()->flash('message', 'Product deleted successfully.');
    }

    public function with()
    {
        return [
            'products' => Product::where('name', 'like', "%{$this->search}%")
                ->orWhere('description', 'like', "%{$this->search}%")
                ->latest()
                ->paginate(10)
        ];
    }
}; ?>

<div>
    <flux:heading size="xl" class="mb-6">Products Management</flux:heading>

    @if (session()->has('message'))
        <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800 dark:bg-green-900/30 dark:text-green-400">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-6 flex items-center justify-between gap-4">
        <flux:input wire:model.live="search" placeholder="Search products..." icon="magnifying-glass" class="max-w-md" />
        <flux:button :href="route('products.create')" wire:navigate icon="plus">
            Add Product
        </flux:button>
    </div>

    <div class="overflow-x-auto rounded-lg border border-neutral-200 dark:border-neutral-700">
        <table class="w-full divide-y divide-neutral-200 dark:divide-neutral-700">
            <thead class="bg-neutral-50 dark:bg-neutral-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 bg-white dark:divide-neutral-700 dark:bg-neutral-900">
                @forelse ($products as $product)
                    <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-neutral-900 dark:text-neutral-100">
                            {{ $product->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-neutral-700 dark:text-neutral-300">
                            {{ Str::limit($product->description, 50) }}
                        </td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-700 dark:text-neutral-300">
                            ${{ number_format($product->price, 2) }}
                        </td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-700 dark:text-neutral-300">
                            {{ $product->stock }}
                        </td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                            <div class="flex gap-2">
                                <flux:button size="sm" :href="route('products.edit', $product)" wire:navigate icon="pencil" variant="ghost">
                                    Edit
                                </flux:button>
                                <flux:button 
                                    size="sm" 
                                    wire:click="delete({{ $product->id }})" 
                                    wire:confirm="Are you sure you want to delete this product?"
                                    icon="trash"
                                    variant="danger"
                                >
                                    Delete
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-neutral-500 dark:text-neutral-400">
                            No products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
