@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">
            <i class="bi bi-shield-lock"></i> System Administrators
        </h1>
        <a href="{{ route('system-administrators.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Administrator
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($administrators->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Name</th>
                            <th class="align-middle">Equipment</th>
                            <th class="align-middle text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($administrators as $admin)
                            <tr>
                                <td class="align-middle">{{ $admin->admin_ID }}</td>
                                <td class="align-middle">{{ $admin->name }}</td>
                                <td class="align-middle">{{ $admin->equipmentRecord->equipment_name ?? 'N/A' }}</td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('system-administrators.show', $admin->admin_ID) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('system-administrators.edit', $admin->admin_ID) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('system-administrators.destroy', $admin->admin_ID) }}" 
                                          style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this administrator?');">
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
                <i class="bi bi-info-circle"></i> No administrators found. 
                <a href="{{ route('system-administrators.create') }}" class="alert-link">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
