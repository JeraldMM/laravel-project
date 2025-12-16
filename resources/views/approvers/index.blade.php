@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">
            <i class="bi bi-check-circle"></i> Approvers
        </h1>
        <a href="{{ route('approvers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Approver
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($approvers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Name</th>
                            <th class="align-middle">Email</th>
                            <th class="align-middle text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($approvers as $approver)
                            <tr>
                                <td class="align-middle">{{ $approver->approver_ID }}</td>
                                <td class="align-middle">{{ $approver->Name }}</td>
                                <td class="align-middle"><a href="mailto:{{ $approver->email }}">{{ $approver->email }}</a></td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('approvers.show', $approver->approver_ID) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('approvers.edit', $approver->approver_ID) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('approvers.destroy', $approver->approver_ID) }}" 
                                          style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this approver?');">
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
        @else
            <div class="alert alert-info text-center mb-0">
                <i class="bi bi-info-circle"></i> No approvers found. 
                <a href="{{ route('approvers.create') }}" class="alert-link">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
