@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('approvers.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Approvers</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Approver Details</h1>

        <div class="space-y-4">
            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Approver ID</p>
                <p class="text-lg font-semibold">{{ $approver->approver_ID }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Name</p>
                <p class="text-lg font-semibold">{{ $approver->Name }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Email</p>
                <p class="text-lg font-semibold">{{ $approver->email }}</p>
            </div>
        </div>

        <div class="flex space-x-4 mt-8">
            <a href="{{ route('approvers.edit', $approver->approver_ID) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <form method="POST" action="{{ route('approvers.destroy', $approver->approver_ID) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
