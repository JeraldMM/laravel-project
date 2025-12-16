@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0">
            <i class="bi bi-box-seam"></i> Equipment Records
        </h1>
        <a href="{{ route('equipment-records.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Equipment
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($equipments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Equipment Name</th>
                            <th class="align-middle">Category</th>
                            <th class="align-middle">Quantity</th>
                            <th class="align-middle">Condition</th>
                            <th class="align-middle">Status</th>
                            <th class="align-middle text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($equipments as $equipment)
                            <tr>
                                <td class="align-middle">{{ $equipment->equipment_ID }}</td>
                                <td class="align-middle">{{ $equipment->equipment_name }}</td>
                                <td class="align-middle">{{ $equipment->calatergy }}</td>
                                <td class="align-middle"><span class="badge bg-secondary">{{ $equipment->quantity }}</span></td>
                                <td class="align-middle">
                                    <span class="badge bg-light text-dark">{{ ucfirst($equipment->condition) }}</span>
                                </td>
                                <td class="align-middle">
                                    <span class="badge @if($equipment->status === 'available') bg-success @else bg-danger @endif">
                                        {{ ucfirst($equipment->status) }}
                                    </span>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('equipment-records.show', $equipment->equipment_ID) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('equipment-records.edit', $equipment->equipment_ID) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('equipment-records.destroy', $equipment->equipment_ID) }}" 
                                          style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this equipment?');">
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
                {{ $equipments->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                <i class="bi bi-info-circle"></i> No equipment records found. 
                <a href="{{ route('equipment-records.create') }}" class="alert-link">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
