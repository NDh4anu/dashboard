<x-layouts.app :title="__('Dashboard')">
    @php
        $totalProducts = \App\Models\Product::count();
        $totalUsers = \App\Models\User::count();
        $totalStock = \App\Models\Product::sum('stock');
        $recentProducts = \App\Models\Product::latest()->take(5)->get();
    @endphp

    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Header -->
        <div class="mb-4">
            <flux:heading size="xl">Dashboard</flux:heading>
            <flux:subheading>Welcome back, {{ auth()->user()->name }}!</flux:subheading>
        </div>

        <!-- Statistics Cards -->
        <div class="grid gap-4 md:grid-cols-3">
            <!-- Total Products Card -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Total Products</p>
                        <p class="mt-2 text-3xl font-bold">{{ $totalProducts }}</p>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400" wire:navigate>
                        View all products →
                    </a>
                </div>
            </div>

            <!-- Total Users Card -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Total Users</p>
                        <p class="mt-2 text-3xl font-bold">{{ $totalUsers }}</p>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('users.index') }}" class="text-sm text-green-600 hover:underline dark:text-green-400" wire:navigate>
                        Manage users →
                    </a>
                </div>
            </div>

            <!-- Total Stock Card -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">Total Stock</p>
                        <p class="mt-2 text-3xl font-bold">{{ number_format($totalStock) }}</p>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-sm text-neutral-600 dark:text-neutral-400">
                        Items in inventory
                    </span>
                </div>
            </div>
        </div>

        <!-- Recent Products Table -->
        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <flux:heading size="lg">Recent Products</flux:heading>
                <flux:button :href="route('products.index')" size="sm" variant="ghost" wire:navigate>
                    View All
                </flux:button>
            </div>

            @if($recentProducts->count() > 0)
                <div class="overflow-x-auto rounded-lg border border-neutral-200 dark:border-neutral-700">
                    <table class="w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                        <thead class="bg-neutral-50 dark:bg-neutral-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-700 dark:text-neutral-300">Added</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 bg-white dark:divide-neutral-700 dark:bg-neutral-900">
                            @foreach($recentProducts as $product)
                                <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-neutral-900 dark:text-neutral-100">
                                        {{ $product->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-700 dark:text-neutral-300">
                                        ${{ number_format($product->price, 2) }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $product->stock > 20 ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : ($product->stock > 10 ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400') }}">
                                            {{ $product->stock }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-neutral-700 dark:text-neutral-300">
                                        {{ $product->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-12 text-center">
                    <p class="text-neutral-600 dark:text-neutral-400">No products yet. Start by adding your first product!</p>
                    <flux:button :href="route('products.create')" class="mt-4" wire:navigate>
                        Add Product
                    </flux:button>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-4">Quick Actions</flux:heading>
                <div class="space-y-2">
                    <flux:button :href="route('products.create')" class="w-full" variant="primary" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add New Product
                    </flux:button>
                    <flux:button :href="route('users.create')" class="w-full" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Add New User
                    </flux:button>
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-4">About This App</flux:heading>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">
                    This is a CRUD application built with Laravel 12, Livewire, and MySQL. 
                    It demonstrates full-stack development with Docker containerization.
                </p>
                <div class="mt-4 space-y-1 text-sm">
                    <p><strong>Framework:</strong> Laravel 12</p>
                    <p><strong>UI:</strong> Livewire + Flux</p>
                    <p><strong>Database:</strong> MySQL 8.0</p>
                    <p><strong>Container:</strong> Docker Compose</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
