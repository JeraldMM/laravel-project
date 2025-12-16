@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">
            <i class="bi bi-file-text"></i> Lending Requests
        </h1>
        <a href="{{ route('lending-requests.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Request
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($lendingRequests->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Borrower</th>
                            <th class="align-middle">Equipment</th>
                            <th class="align-middle">Request Date</th>
                            <th class="align-middle">Status</th>
                            <th class="align-middle text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lendingRequests as $request)
                            <tr>
                                <td class="align-middle">{{ $request->request_ID }}</td>
                                <td class="align-middle">{{ $request->borrower->name ?? 'N/A' }}</td>
                                <td class="align-middle">{{ $request->equipment->equipment_name ?? 'N/A' }}</td>
                                <td class="align-middle">{{ $request->request_date }}</td>
                                <td class="align-middle">
                                    @if($request->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($request->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($request->status) }}</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('lending-requests.show', $request->request_ID) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('lending-requests.edit', $request->request_ID) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('lending-requests.destroy', $request->request_ID) }}" 
                                          style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this request?');">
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
                {{ $lendingRequests->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                <i class="bi bi-info-circle"></i> No lending requests found. 
                <a href="{{ route('lending-requests.create') }}" class="alert-link">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
