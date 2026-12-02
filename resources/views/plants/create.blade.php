<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Plant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Error Display --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('plants.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Plant Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Category</label>
                        <select name="category" class="w-full border-gray-300 rounded shadow-sm" required>
                            <option value="" disabled selected>Select a category</option>
                            <option value="ornamental" {{ old('category') == 'ornamental' ? 'selected' : '' }}>Ornamental</option>
                            <option value="flowering" {{ old('category') == 'flowering' ? 'selected' : '' }}>Flowering</option>
                            <option value="succulent" {{ old('category') == 'succulent' ? 'selected' : '' }}>Succulent</option>
                            <option value="herb" {{ old('category') == 'herb' ? 'selected' : '' }}>Herb</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Unit Price (₱)</label>
                        <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price') }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Stock Status</label>
                        <select name="stock_status" class="w-full border-gray-300 rounded shadow-sm" required>
                            <option value="in stock" {{ old('stock_status') == 'in stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="out of stock" {{ old('stock_status') == 'out of stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded shadow-sm">{{ old('description') }}</textarea>
                    </div>

                    <!-- BUTTONS -->
                    <div class="mt-6 flex items-center">
                        <button type="submit" style="background-color: #22c55e; color: white; padding: 10px 24px; border-radius: 5px; font-weight: bold; border: none; cursor: pointer; font-size: 16px;">
                            Save Plant
                        </button>
                        <a href="{{ route('plants.index') }}" style="color: #4b5563; text-decoration: underline; margin-left: 20px;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>