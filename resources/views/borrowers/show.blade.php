@extends('layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('borrowers.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Borrowers
    </a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-vcard"></i> Borrower Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>ID:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ $borrower->getKey() }}
                    </div>
                </div>

                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>Name:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ $borrower->name }}
                    </div>
                </div>

                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>Email:</strong>
                    </div>
                    <div class="col-sm-8">
                        <a href="mailto:{{ $borrower->email }}">{{ $borrower->email }}</a>
                    </div>
                </div>

                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>Contact:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ $borrower->contact_no }}
                    </div>
                </div>

                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>Address:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ $borrower->address }}
                    </div>
                </div>

                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>Role:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="badge bg-info">{{ ucfirst($borrower->role) }}</span>
                    </div>
                </div>

                <div class="row mb-3 border-bottom pb-3">
                    <div class="col-sm-4">
                        <strong>Created:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ $borrower->created_at->format('M d, Y H:i') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong>Updated:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ $borrower->updated_at->format('M d, Y H:i') }}
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('borrowers.edit', $borrower->getKey()) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form method="POST" action="{{ route('borrowers.destroy', $borrower->getKey()) }}" style="display:inline;" 
                          onsubmit="return confirm('Are you sure you want to delete this borrower?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
