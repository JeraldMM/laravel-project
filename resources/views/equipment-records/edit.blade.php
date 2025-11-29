@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('equipment-records.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Equipment</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Edit Equipment</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('equipment-records.update', $equipment->equipment_ID) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="equipment_name" class="block text-gray-700 font-bold mb-2">Equipment Name *</label>
                <input type="text" id="equipment_name" name="equipment_name" value="{{ old('equipment_name', $equipment->equipment_name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('equipment_name') border-red-500 @enderror">
                @error('equipment_name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="calatergy" class="block text-gray-700 font-bold mb-2">Category *</label>
                <input type="text" id="calatergy" name="calatergy" value="{{ old('calatergy', $equipment->calatergy) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('calatergy') border-red-500 @enderror">
                @error('calatergy')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="quantity" class="block text-gray-700 font-bold mb-2">Quantity *</label>
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $equipment->quantity) }}" required min="1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('quantity') border-red-500 @enderror">
                @error('quantity')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="condition" class="block text-gray-700 font-bold mb-2">Condition *</label>
                <input type="text" id="condition" name="condition" value="{{ old('condition', $equipment->condition) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('condition') border-red-500 @enderror">
                @error('condition')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-gray-700 font-bold mb-2">Status *</label>
                <select id="status" name="status" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('status') border-red-500 @enderror">
                    <option value="">-- Select Status --</option>
                    <option value="available" {{ old('status', $equipment->status) === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="unavailable" {{ old('status', $equipment->status) === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
                @error('status')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex space-x-4 pt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Equipment
                </button>
                <a href="{{ route('equipment-records.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
