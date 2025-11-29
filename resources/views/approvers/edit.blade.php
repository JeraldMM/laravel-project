@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('approvers.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Approvers</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Edit Approver</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('approvers.update', $approver->approver_ID) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="Name" class="block text-gray-700 font-bold mb-2">Name *</label>
                <input type="text" id="Name" name="Name" value="{{ old('Name', $approver->Name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('Name') border-red-500 @enderror">
                @error('Name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-gray-700 font-bold mb-2">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $approver->email) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex space-x-4 pt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Approver
                </button>
                <a href="{{ route('approvers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
