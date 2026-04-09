@extends('admin.layout.adminlayout')

@section('header_title', 'Manage Administrators')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Admin Directory</h5>
        <a href="{{ route('admin.administrators.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="material-symbols-outlined nav-icon" style="font-size: 1.25rem;">person_add</span>
            Add Admin
        </a>
    </div>
    
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3 mb-0">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger m-3 mb-0">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted" style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($administrators as $admin)
                    <tr>
                        <td class="ps-4 fw-medium">#{{ $admin->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                    {{ substr($admin->name, 0, 1) }}
                                </div>
                                <div class="fw-semibold">{{ $admin->name }}</div>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $admin->email }}</td>
                        <td>
                            @if($admin->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 rounded-pill">Active</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1 rounded-pill">Disabled</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.administrators.edit', $admin->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <span class="material-symbols-outlined" style="font-size: 1.1rem; vertical-align: middle;">edit</span>
                                </a>
                                
                                <a href="{{ route('admin.administrators.reset_password', $admin->id) }}" class="btn btn-sm btn-outline-secondary" title="Reset Password">
                                    <span class="material-symbols-outlined" style="font-size: 1.1rem; vertical-align: middle;">key</span>
                                </a>

                                @if(Auth::id() != $admin->id)
                                <form action="{{ route('admin.administrators.toggle_status', $admin->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm {{ $admin->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" 
                                            title="{{ $admin->is_active ? 'Disable' : 'Enable' }}"
                                            onclick="return confirm('Are you sure you want to {{ $admin->is_active ? 'disable' : 'enable' }} this account?')">
                                        <span class="material-symbols-outlined" style="font-size: 1.1rem; vertical-align: middle;">
                                            {{ $admin->is_active ? 'block' : 'check_circle' }}
                                        </span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No administrators found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
