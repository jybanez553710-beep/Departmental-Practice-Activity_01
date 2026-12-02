<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Plant Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="GET" action="{{ route('reports.index') }}" class="mb-6 flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm text-gray-700">Category</label>
                        <select name="category" class="border-gray-300 rounded mt-1">
                            <option value="">All Categories</option>
                            <option value="ornamental" {{ request('category') == 'ornamental' ? 'selected' : '' }}>Ornamental</option>
                            <option value="flowering" {{ request('category') == 'flowering' ? 'selected' : '' }}>Flowering</option>
                            <option value="succulent" {{ request('category') == 'succulent' ? 'selected' : '' }}>Succulent</option>
                            <option value="herb" {{ request('category') == 'herb' ? 'selected' : '' }}>Herb</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm text-gray-700">Stock Status</label>
                        <select name="stock_status" class="border-gray-300 rounded mt-1">
                            <option value="">All Statuses</option>
                            <option value="in stock" {{ request('stock_status') == 'in stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="out of stock" {{ request('stock_status') == 'out of stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                    
                    <!-- FILTER BUTTON -->
                    <button type="submit" style="background-color: #3b82f6; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; border: none; cursor: pointer;">
                        Filter
                    </button>
                    
                    <!-- EXPORT BUTTONS -->
                    <a href="{{ route('reports.pdf', request()->query()) }}" style="background-color: #ef4444; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; text-decoration: none;">
                        Export PDF
                    </a>
                    <a href="{{ route('reports.excel', request()->query()) }}" style="background-color: #22c55e; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; text-decoration: none;">
                        Export Excel
                    </a>
                </form>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Name</th>
                            <th class="py-2">Category</th>
                            <th class="py-2">Price</th>
                            <th class="py-2">Stock Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plants as $plant)
                        <tr class="border-b">
                            <td class="py-2">{{ $plant->name }}</td>
                            <td class="py-2 capitalize">{{ $plant->category }}</td>
                            <td class="py-2">₱{{ number_format($plant->unit_price, 2) }}</td>
                            <td class="py-2">{{ ucfirst($plant->stock_status) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No records found matching your filters.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout> 