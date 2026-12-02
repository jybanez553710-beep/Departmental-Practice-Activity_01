<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View Plant Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <strong class="text-gray-700">Plant Name:</strong>
                    <p class="text-lg">{{ $plant->name }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Category:</strong>
                    <p class="text-lg capitalize">{{ $plant->category }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Unit Price:</strong>
                    <p class="text-lg">₱{{ number_format($plant->unit_price, 2) }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Stock Status:</strong>
                    <p class="text-lg {{ $plant->stock_status == 'in stock' ? 'text-green-600' : 'text-red-600' }}">
                        {{ ucfirst($plant->stock_status) }}
                    </p>
                </div>

                <div class="mb-6">
                    <strong class="text-gray-700">Description:</strong>
                    <p class="text-gray-600">{{ $plant->description ?? 'No description provided.' }}</p>
                </div>

                <a href="{{ route('plants.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to List</a>
                <a href="{{ route('plants.edit', $plant) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded ml-2">Edit Plant</a>
            </div>
        </div>
    </div>
</x-app-layout>