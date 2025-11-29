@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('system-administrators.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Administrators</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Edit Administrator</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('system-administrators.update', $administrator->admin_ID) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-gray-700 font-bold mb-2">Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $administrator->name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="equipment_ID" class="block text-gray-700 font-bold mb-2">Equipment *</label>
                <select id="equipment_ID" name="equipment_ID" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('equipment_ID') border-red-500 @enderror">
                    <option value="">-- Select Equipment --</option>
                    @foreach(\App\Models\EquipmentRecord::all() as $equipment)
                        <option value="{{ $equipment->equipment_ID }}" {{ old('equipment_ID', $administrator->equipment_ID) == $equipment->equipment_ID ? 'selected' : '' }}>
                            {{ $equipment->equipment_name }}
                        </option>
                    @endforeach
                </select>
                @error('equipment_ID')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex space-x-4 pt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Administrator
                </button>
                <a href="{{ route('system-administrators.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
