@extends('admin.layout.adminlayout')

@section('header_title', 'Manage Services')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold">Active Services</h4>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1">add</span> Add New Service
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted" style="font-size: 0.85rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4">Image</th>
                        <th>Name</th>
                        <th>Price/Details</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td class="ps-4">
                            @if($service->image_path)
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="bg-light rounded" style="width: 50px; height: 50px; display:flex; align-items:center; justify-content:center;">
                                    <span class="material-symbols-outlined text-muted">image_not_supported</span>
                                </div>
                            @endif
                        </td>
                        <td class="fw-medium">{{ $service->name }}</td>
                        <td class="text-muted">{{ $service->price_details ?? 'N/A' }}</td>
                        <td>
                            @if($service->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-light border text-primary" title="Edit">
                                <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">edit</span>
                            </a>
                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this service permanently?')" title="Delete Service">
                                    <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.5;">explore_off</span>
                            <p class="mb-0">No services have been added yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-white border-top py-3 border-0">
        {{ $services->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
