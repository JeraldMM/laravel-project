@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('lending-requests.index') }}" class="text-blue-500 hover:text-blue-700">&larr; Back to Lending Requests</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Edit Lending Request</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('lending-requests.update', $lendingRequest->getKey()) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="borrower_ID" class="block text-gray-700 font-bold mb-2">Borrower *</label>
                <select id="borrower_ID" name="borrower_ID" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('borrower_ID') border-red-500 @enderror">
                    <option value="">-- Select Borrower --</option>
                    @foreach(\App\Models\Borrower::all() as $borrower)
                        <option value="{{ $borrower->getKey() }}" {{ old('borrower_ID', $lendingRequest->borrower_ID) == $borrower->getKey() ? 'selected' : '' }}>
                            {{ $borrower->name }}
                        </option>
                    @endforeach
                </select>
                @error('borrower_ID')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="equipment_ID" class="block text-gray-700 font-bold mb-2">Equipment *</label>
                <select id="equipment_ID" name="equipment_ID" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('equipment_ID') border-red-500 @enderror">
                    <option value="">-- Select Equipment --</option>
                    @foreach(\App\Models\EquipmentRecord::all() as $equipment)
                        <option value="{{ $equipment->getKey() }}" {{ old('equipment_ID', $lendingRequest->equipment_ID) == $equipment->getKey() ? 'selected' : '' }}>
                            {{ $equipment->equipment_name }}
                        </option>
                    @endforeach
                </select>
                @error('equipment_ID')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="approver_ID" class="block text-gray-700 font-bold mb-2">Approver *</label>
                <select id="approver_ID" name="approver_ID" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('approver_ID') border-red-500 @enderror">
                    <option value="">-- Select Approver --</option>
                    @foreach(\App\Models\Approver::all() as $approver)
                        <option value="{{ $approver->getKey() }}" {{ old('approver_ID', $lendingRequest->approver_ID) == $approver->getKey() ? 'selected' : '' }}>
                            {{ $approver->Name }}
                        </option>
                    @endforeach
                </select>
                @error('approver_ID')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="request_date" class="block text-gray-700 font-bold mb-2">Request Date *</label>
                <input type="date" id="request_date" name="request_date" value="{{ old('request_date', $lendingRequest->request_date) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('request_date') border-red-500 @enderror">
                @error('request_date')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="purpose" class="block text-gray-700 font-bold mb-2">Purpose *</label>
                <textarea id="purpose" name="purpose" rows="3" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('purpose') border-red-500 @enderror">{{ old('purpose', $lendingRequest->purpose) }}</textarea>
                @error('purpose')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="return_date" class="block text-gray-700 font-bold mb-2">Return Date</label>
                <input type="date" id="return_date" name="return_date" value="{{ old('return_date', $lendingRequest->return_date) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('return_date') border-red-500 @enderror">
                @error('return_date')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-gray-700 font-bold mb-2">Status *</label>
                <select id="status" name="status" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('status') border-red-500 @enderror">
                    <option value="">-- Select Status --</option>
                    <option value="pending" {{ old('status', $lendingRequest->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status', $lendingRequest->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="declined" {{ old('status', $lendingRequest->status) === 'declined' ? 'selected' : '' }}>Declined</option>
                </select>
                @error('status')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex space-x-4 pt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Request
                </button>
                <a href="{{ route('lending-requests.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
