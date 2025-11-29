@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">System Administrators</h1>
        <a href="{{ route('system-administrators.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Add New Administrator
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Equipment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($administrators as $admin)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $admin->admin_ID }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $admin->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $admin->equipmentRecord->equipment_name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('system-administrators.show', $admin->admin_ID) }}" class="text-blue-500 hover:text-blue-700 mr-3">View</a>
                            <a href="{{ route('system-administrators.edit', $admin->admin_ID) }}" class="text-green-500 hover:text-green-700 mr-3">Edit</a>
                            <form method="POST" action="{{ route('system-administrators.destroy', $admin->admin_ID) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No administrators found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $administrators->links() }}
    </div>
</div>
@endsection
