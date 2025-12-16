@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">
            <i class="bi bi-clipboard-check"></i> Lending Records
        </h1>
        <a href="{{ route('records.overdue') }}" class="btn btn-danger">
            <i class="bi bi-exclamation-triangle"></i> View Overdue
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($records->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th class="align-middle">Record ID</th>
                            <th class="align-middle">Borrower</th>
                            <th class="align-middle">Equipment</th>
                            <th class="align-middle">Borrow Date</th>
                            <th class="align-middle">Due Date</th>
                            <th class="align-middle">Return Date</th>
                            <th class="align-middle">Status</th>
                            <th class="align-middle text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td class="align-middle">{{ $record->getKey() }}</td>
                                <td class="align-middle">{{ $record->lendingRequest->borrower->name }}</td>
                                <td class="align-middle">{{ $record->lendingRequest->equipment->equipment_name }}</td>
                                <td class="align-middle">{{ $record->borrow_date }}</td>
                                <td class="align-middle">
                                    <span class="@if($record->isOverdue() && !$record->isReturned()) text-danger fw-bold @endif">
                                        {{ $record->due_date }}
                                        @if($record->isOverdue() && !$record->isReturned())
                                            <span class="badge bg-danger">{{ $record->daysOverdue() }} days overdue</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="align-middle">
                                    @if($record->isReturned())
                                        {{ $record->return_date }}
                                    @else
                                        <span class="text-warning fw-semibold">Not Returned</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if($record->isReturned())
                                        <span class="badge bg-success">Returned</span>
                                    @else
                                        <span class="badge bg-warning">Active</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('records.show', $record->getKey()) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(!$record->isReturned())
                                        <a href="{{ route('records.return-form', $record->getKey()) }}" 
                                           class="btn btn-sm btn-success" title="Record Return">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $records->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                <i class="bi bi-info-circle"></i> No lending records found.
            </div>
        @endif
    </div>
</div>
@endsection
