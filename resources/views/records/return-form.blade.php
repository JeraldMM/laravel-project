@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('records.show', $record->getKey()) }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Record</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Record Equipment Return</h1>

        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
            <p class="text-sm text-gray-600">Equipment</p>
            <p class="text-lg font-semibold">{{ $record->lendingRequest->equipment->equipment_name }}</p>
            
            <p class="text-sm text-gray-600 mt-3">Borrower</p>
            <p class="text-lg font-semibold">{{ $record->lendingRequest->borrower->name }}</p>

            <p class="text-sm text-gray-600 mt-3">Due Date</p>
            <p class="text-lg font-semibold {{ $record->isOverdue() ? 'text-red-600' : '' }}">
                {{ $record->due_date }}
                @if($record->isOverdue())
                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded ml-2">({{ $record->daysOverdue() }} days overdue)</span>
                @endif
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('records.record-return', $record->getKey()) }}" class="space-y-4">
            @csrf

            <div>
                <label for="condition_on_return" class="block text-gray-700 font-bold mb-2">Condition on Return *</label>
                <select id="condition_on_return" name="condition_on_return" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('condition_on_return') border-red-500 @enderror">
                    <option value="">-- Select Condition --</option>
                    <option value="good" {{ old('condition_on_return') === 'good' ? 'selected' : '' }}>Good Condition</option>
                    <option value="damaged" {{ old('condition_on_return') === 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="lost" {{ old('condition_on_return') === 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
                @error('condition_on_return')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm font-semibold text-yellow-800">Penalty Information:</p>
                <ul class="text-sm text-yellow-700 mt-2 space-y-1">
                    @if($record->daysOverdue() > 0)
                        <li>• Late return penalty: $5 per day × {{ $record->daysOverdue() }} days = <span class="font-bold">${{ $record->daysOverdue() * 5 }}</span></li>
                    @endif
                    <li>• Damage fee (if damaged): <span class="font-bold">$25</span></li>
                    <li>• Lost item fee (if lost): <span class="font-bold">$100</span></li>
                </ul>
            </div>

            <div class="flex space-x-4 pt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Submit Return
                </button>
                <a href="{{ route('records.show', $record->getKey()) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
