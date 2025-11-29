@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('borrowers.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Borrowers</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Borrower Details</h1>

        <div class="space-y-4">
            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">ID</p>
                    <p class="text-lg font-semibold">{{ $borrower->getKey() }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Name</p>
                <p class="text-lg font-semibold">{{ $borrower->name }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Email</p>
                <p class="text-lg font-semibold">{{ $borrower->email }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Contact Number</p>
                <p class="text-lg font-semibold">{{ $borrower->contact_no }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Address</p>
                <p class="text-lg font-semibold">{{ $borrower->address }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Role</p>
                <p class="text-lg font-semibold">{{ ucfirst($borrower->role) }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Created At</p>
                <p class="text-lg font-semibold">{{ $borrower->created_at->format('M d, Y H:i') }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Updated At</p>
                <p class="text-lg font-semibold">{{ $borrower->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="flex space-x-4 mt-8">
            <a href="{{ route('borrowers.edit', $borrower->getKey()) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <form method="POST" action="{{ route('borrowers.destroy', $borrower->getKey()) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
