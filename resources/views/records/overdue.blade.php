@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('records.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to All Records</a>
    </div>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Overdue Equipment</h1>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-red-100 border-b-2 border-red-500">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Record ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Borrower</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Equipment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Days Overdue</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Estimated Penalty</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($overdueRecords as $record)
                    <tr class="hover:bg-red-50 border-l-4 border-red-500">
                        <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $record->getKey() }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->lendingRequest->borrower->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->lendingRequest->equipment->equipment_name }}</td>
                        <td class="px-6 py-4 text-sm text-red-600 font-semibold">{{ $record->due_date }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">
                                {{ $record->daysOverdue() }} days
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-red-600 font-bold">${{ number_format($record->daysOverdue() * 5, 2) }}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('records.show', $record->getKey()) }}" class="text-blue-500 hover:text-blue-700 mr-3">View</a>
                            <a href="{{ route('records.return-form', $record->getKey()) }}" class="text-green-500 hover:text-green-700">Process Return</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No overdue equipment found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $overdueRecords->links() }}
    </div>
</div>
@endsection
