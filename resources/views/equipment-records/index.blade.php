@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Equipment Records</h1>
        <a href="{{ route('equipment-records.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Add New Equipment
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Equipment Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Condition</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($equipments as $equipment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $equipment->equipment_ID }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $equipment->equipment_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $equipment->calatergy }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $equipment->quantity }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $equipment->condition }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium @if($equipment->status === 'available') bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($equipment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('equipment-records.show', $equipment->equipment_ID) }}" class="text-blue-500 hover:text-blue-700 mr-3">View</a>
                            <a href="{{ route('equipment-records.edit', $equipment->equipment_ID) }}" class="text-green-500 hover:text-green-700 mr-3">Edit</a>
                            <form method="POST" action="{{ route('equipment-records.destroy', $equipment->equipment_ID) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No equipment found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $equipments->links() }}
    </div>
</div>
@endsection
