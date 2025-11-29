@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('system-administrators.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Administrators</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Administrator Details</h1>

        <div class="space-y-4">
            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Administrator ID</p>
                <p class="text-lg font-semibold">{{ $administrator->admin_ID }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Name</p>
                <p class="text-lg font-semibold">{{ $administrator->name }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Equipment</p>
                <p class="text-lg font-semibold">{{ $administrator->equipmentRecord->equipment_name ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="flex space-x-4 mt-8">
            <a href="{{ route('system-administrators.edit', $administrator->admin_ID) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <form method="POST" action="{{ route('system-administrators.destroy', $administrator->admin_ID) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
