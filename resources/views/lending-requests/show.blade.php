@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('lending-requests.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Lending Requests</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <h1 class="text-3xl font-bold mb-6">Lending Request Details</h1>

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
                <p class="text-gray-600 text-sm">Request ID</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->getKey() }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Borrower</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->borrower->name ?? 'N/A' }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Equipment</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->equipment->equipment_name ?? 'N/A' }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Purpose</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->purpose }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Request Date</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->request_date }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Desired Return Date</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->return_date ?? 'Not specified' }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Approver</p>
                <p class="text-lg font-semibold">{{ $lendingRequest->approver->Name ?? 'N/A' }}</p>
            </div>

            <div class="border-b pb-4">
                <p class="text-gray-600 text-sm">Status</p>
                <p class="text-lg font-semibold">
                    <span class="px-3 py-1 {{ $lendingRequest->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($lendingRequest->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }} rounded-full text-xs font-medium">
                        {{ ucfirst($lendingRequest->status) }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-4">
            @if($lendingRequest->canUpdate())
                <div class="flex space-x-2">
                    <a href="{{ route('lending-requests.edit', $lendingRequest->getKey()) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit Request
                    </a>
                    <form method="POST" action="{{ route('lending-requests.cancel', $lendingRequest->getKey()) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Cancel Request
                        </button>
                    </form>
                </div>
            @endif

            @if($lendingRequest->status === 'pending')
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm font-semibold text-blue-800 mb-3">Approver Actions:</p>
                    <div class="flex space-x-2">
                        <form method="POST" action="{{ route('lending-requests.approve', $lendingRequest->getKey()) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Approve Request
                            </button>
                        </form>
                        <form method="POST" action="{{ route('lending-requests.decline', $lendingRequest->getKey()) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Decline Request
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if($lendingRequest->status === 'approved' && $lendingRequest->lendingRecord)
                <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-sm font-semibold text-green-800 mb-3">Lending Record:</p>
                    <a href="{{ route('records.show', $lendingRequest->lendingRecord->getKey()) }}" class="text-blue-500 hover:text-blue-700 font-semibold">
                        View Lending Record #{{ $lendingRequest->lendingRecord->getKey() }}
                    </a>
                </div>
            @endif

            <a href="{{ route('lending-requests.index') }}" class="block text-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Requests
            </a>
        </div>
    </div>
</div>
@endsection
