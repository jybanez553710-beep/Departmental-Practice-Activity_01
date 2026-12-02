<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Plant Inventory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div style="background-color: #dcfce7; color: #15803d; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORCED VISIBLE BUTTON -->
                <div style="margin-bottom: 20px;">
                    <a href="{{ route('plants.create') }}" style="display: inline-block; background-color: #3b82f6; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                        + Add New Plant
                    </a>
                </div>

                <table style="width: 100%; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <th style="padding: 10px 0;">Name</th>
                            <th style="padding: 10px 0;">Category</th>
                            <th style="padding: 10px 0;">Price</th>
                            <th style="padding: 10px 0;">Stock Status</th>
                            <th style="padding: 10px 0;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plants as $plant)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 10px 0;">{{ $plant->name }}</td>
                            <td style="padding: 10px 0; text-transform: capitalize;">{{ $plant->category }}</td>
                            <td style="padding: 10px 0;">₱{{ number_format($plant->unit_price, 2) }}</td>
                            <td style="padding: 10px 0;">
                                <span style="color: {{ $plant->stock_status == 'in stock' ? '#16a34a' : '#dc2626' }};">
                                    {{ ucfirst($plant->stock_status) }}
                                </span>
                            </td>
                            <td style="padding: 10px 0; display: flex; gap: 10px;">
                                <a href="{{ route('plants.show', $plant) }}" style="color: #3b82f6; text-decoration: none;">View</a>
                                <a href="{{ route('plants.edit', $plant) }}" style="color: #ca8a04; text-decoration: none;">Edit</a>
                                <form action="{{ route('plants.destroy', $plant) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this plant?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 20px 0; text-align: center; color: #6b7280;">No plants found. Add one to get started!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div style="margin-top: 20px;">
                    {{ $plants->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>