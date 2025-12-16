@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">
            <i class="bi bi-people"></i> Borrowers
        </h1>
        <a href="{{ route('borrowers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Borrower
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($borrowers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Name</th>
                            <th class="align-middle">Email</th>
                            <th class="align-middle">Contact</th>
                            <th class="align-middle">Role</th>
                            <th class="align-middle text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($borrowers as $borrower)
                            <tr>
                                <td class="align-middle">{{ $borrower->getKey() }}</td>
                                <td class="align-middle">{{ $borrower->name }}</td>
                                <td class="align-middle">{{ $borrower->email }}</td>
                                <td class="align-middle">{{ $borrower->contact_no }}</td>
                                <td class="align-middle">
                                    <span class="badge bg-info">
                                        {{ ucfirst($borrower->role) }}
                                    </span>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('borrowers.show', $borrower->getKey()) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('borrowers.edit', $borrower->getKey()) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('borrowers.destroy', $borrower->getKey()) }}" 
                                          style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this borrower?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $borrowers->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                <i class="bi bi-info-circle"></i> No borrowers found. 
                <a href="{{ route('borrowers.create') }}" class="alert-link">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
