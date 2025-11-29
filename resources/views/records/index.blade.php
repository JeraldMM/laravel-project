@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Lending Records</h1>
        <div class="space-x-2">
            <a href="{{ route('records.overdue') }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                View Overdue Equipment
            </a>
        </div>
    </div>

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

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Record ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Borrower</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Equipment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Borrow Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Return Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($records as $record)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->getKey() }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->lendingRequest->borrower->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->lendingRequest->equipment->equipment_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->borrow_date }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <span class="{{ $record->isOverdue() && !$record->isReturned() ? 'text-red-600 font-bold' : '' }}">
                                {{ $record->due_date }}
                                @if($record->isOverdue() && !$record->isReturned())
                                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">({{ $record->daysOverdue() }} days overdue)</span>
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            @if($record->isReturned())
                                {{ $record->return_date }}
                            @else
                                <span class="text-yellow-600 font-semibold">Not Returned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($record->isReturned())
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">Returned</span>
                            @else
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">Active</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('records.show', $record->getKey()) }}" class="text-blue-500 hover:text-blue-700 mr-3">View</a>
                            @if(!$record->isReturned())
                                <a href="{{ route('records.return-form', $record->getKey()) }}" class="text-green-500 hover:text-green-700">Record Return</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">No lending records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $records->links() }}
    </div>
</div>
@endsection
