@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('equipment-records.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Equipment</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Equipment Details</h1>

        <div class="space-y-4">
            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Equipment ID</p>
                <p class="text-lg font-semibold">{{ $equipment->equipment_ID }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Equipment Name</p>
                <p class="text-lg font-semibold">{{ $equipment->equipment_name }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Category</p>
                <p class="text-lg font-semibold">{{ $equipment->calatergy }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Quantity</p>
                <p class="text-lg font-semibold">{{ $equipment->quantity }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Condition</p>
                <p class="text-lg font-semibold">{{ $equipment->condition }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Status</p>
                <p class="text-lg font-semibold">
                    <span class="px-3 py-1 rounded-full text-xs font-medium @if($equipment->status === 'available') bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($equipment->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div class="flex space-x-4 mt-8">
            <a href="{{ route('equipment-records.edit', $equipment->equipment_ID) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <form method="POST" action="{{ route('equipment-records.destroy', $equipment->equipment_ID) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
