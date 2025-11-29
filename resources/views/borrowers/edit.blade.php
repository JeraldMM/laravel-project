@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('borrowers.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Borrowers</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Edit Borrower</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

                <form method="POST" action="{{ route('borrowers.update', $borrower->getKey()) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-gray-700 font-bold mb-2">Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $borrower->name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="contact_no" class="block text-gray-700 font-bold mb-2">Contact Number *</label>
                <input type="text" id="contact_no" name="contact_no" value="{{ old('contact_no', $borrower->contact_no) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('contact_no') border-red-500 @enderror">
                @error('contact_no')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-gray-700 font-bold mb-2">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $borrower->email) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-gray-700 font-bold mb-2">Address *</label>
                <textarea id="address" name="address" rows="3" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('address') border-red-500 @enderror">{{ old('address', $borrower->address) }}</textarea>
                @error('address')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-gray-700 font-bold mb-2">Role *</label>
                <select id="role" name="role" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('role') border-red-500 @enderror">
                    <option value="">-- Select Role --</option>
                    <option value="student" {{ old('role', $borrower->role) === 'student' ? 'selected' : '' }}>Student</option>
                    <option value="faculty" {{ old('role', $borrower->role) === 'faculty' ? 'selected' : '' }}>Faculty</option>
                    <option value="staff" {{ old('role', $borrower->role) === 'staff' ? 'selected' : '' }}>Staff</option>
                </select>
                @error('role')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex space-x-4 pt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Borrower
                </button>
                <a href="{{ route('borrowers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
