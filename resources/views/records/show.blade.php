@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('records.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Records</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <h1 class="text-3xl font-bold mb-6">Lending Record Details</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-4 mb-8">
            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Record ID</p>
                <p class="text-lg font-semibold">{{ $record->getKey() }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Request ID</p>
                <p class="text-lg font-semibold">{{ $record->lendingRequest->getKey() }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Borrower</p>
                <p class="text-lg font-semibold">{{ $record->lendingRequest->borrower->name }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Equipment</p>
                <p class="text-lg font-semibold">{{ $record->lendingRequest->equipment->equipment_name }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Purpose</p>
                <p class="text-lg font-semibold">{{ $record->lendingRequest->purpose }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Borrow Date</p>
                <p class="text-lg font-semibold">{{ $record->borrow_date }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Due Date</p>
                <p class="text-lg font-semibold {{ $record->isOverdue() && !$record->isReturned() ? 'text-red-600' : '' }}">
                    {{ $record->due_date }}
                    @if($record->isOverdue() && !$record->isReturned())
                        <span class="text-sm text-red-600">({{ $record->daysOverdue() }} days overdue)</span>
                    @endif
                </p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Return Date</p>
                <p class="text-lg font-semibold">
                    @if($record->isReturned())
                        {{ $record->return_date }}
                    @else
                        <span class="text-yellow-600">Not Yet Returned</span>
                    @endif
                </p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Condition on Return</p>
                <p class="text-lg font-semibold">
                    @if($record->condition_on_return)
                        <span class="px-3 py-1 {{ $record->condition_on_return === 'good' ? 'bg-green-100 text-green-800' : ($record->condition_on_return === 'damaged' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }} rounded-full text-xs font-medium">
                            {{ ucfirst($record->condition_on_return) }}
                        </span>
                    @else
                        <span class="text-gray-500">Not recorded</span>
                    @endif
                </p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Status</p>
                <p class="text-lg font-semibold">
                    <span class="px-3 py-1 {{ $record->isReturned() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full text-xs font-medium">
                        {{ $record->isReturned() ? 'Returned' : 'Active' }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Penalties Section -->
        <div class="mb-8 p-4 bg-gray-50 rounded-lg">
            <h2 class="text-xl font-bold mb-4">Penalties</h2>
            @if($record->penalties->count() > 0)
                <div class="space-y-3">
                    @foreach($record->penalties as $penalty)
                        <div class="bg-white p-4 rounded border-l-4 border-red-500">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ ucfirst(str_replace('_', ' ', $penalty->penalty_type)) }}</p>
                                    <p class="text-sm text-gray-600">{{ $penalty->notes }}</p>
                                </div>
                                <p class="text-lg font-bold text-red-600">${{ number_format($penalty->amount, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                    <div class="bg-red-50 p-4 rounded border-l-4 border-red-700">
                        <p class="font-bold text-red-700">
                            Total Penalties: ${{ number_format($record->penalties->sum('amount'), 2) }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-gray-500">No penalties recorded.</p>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex space-x-4">
            @if(!$record->isReturned())
                <a href="{{ route('records.return-form', $record->getKey()) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Record Return
                </a>
            @endif
            <a href="{{ route('records.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Records
            </a>
        </div>
    </div>
</div>
@endsection
