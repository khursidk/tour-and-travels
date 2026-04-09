@extends('admin.layout.adminlayout')

@section('header_title', 'Service Inquiries')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Service Inquiries</h5>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3">{{ session('success') }}</div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted" style="font-size: 0.85rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Client Name</th>
                                <th>Contact Info</th>
                                <th>Service Interest</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inquiries as $inquiry)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $inquiry->name }}</td>
                                <td>
                                    <div><a href="mailto:{{ $inquiry->email }}" class="text-decoration-none">{{ $inquiry->email }}</a></div>
                                    <div class="text-muted small">{{ $inquiry->phone }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border">
                                        {{ $inquiry->service->name ?? 'General Interest' }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                     <form action="{{ route('admin.inquiries.update_status', $inquiry->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm shadow-none 
                                            @if($inquiry->status == 'pending') bg-warning bg-opacity-10 text-warning-emphasis border-warning
                                            @elseif($inquiry->status == 'responded') bg-success bg-opacity-10 text-success-emphasis border-success
                                            @elseif($inquiry->status == 'cold') bg-info bg-opacity-10 text-info-emphasis border-info
                                            @elseif($inquiry->status == 'booked') bg-primary bg-opacity-10 text-primary-emphasis border-primary
                                            @endif
                                            " onchange="this.form.submit()" style="width: 140px; font-weight: 500;">
                                            <option value="pending" {{ $inquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="responded" {{ $inquiry->status == 'responded' ? 'selected' : '' }}>Responded</option>
                                            <option value="cold" {{ $inquiry->status == 'cold' ? 'selected' : '' }}>Cold Lead</option>
                                            <option value="booked" {{ $inquiry->status == 'booked' ? 'selected' : '' }}>Booked</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#viewModalInquiry{{ $inquiry->id }}" title="Read Message">
                                        <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">visibility</span>
                                    </button>
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Are you sure you want to delete this inquiry?')" title="Delete Inquiry">
                                            <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- View Message Modal -->
                            <div class="modal fade" id="viewModalInquiry{{ $inquiry->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom-0 bg-light">
                                            <h5 class="modal-title fw-bold">Inquiry from {{ $inquiry->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">Service Interest</small>
                                                <p class="mb-0 fw-medium">{{ $inquiry->service->name ?? 'Not Specified' }}</p>
                                            </div>
                                            <div>
                                                <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">Customer Message</small>
                                                <div class="p-3 bg-light rounded mt-1 border">
                                                    {!! $inquiry->message ? nl2br(e($inquiry->message)) : '<em>No message provided.</em>' !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.5;">mail_lock</span>
                                    <p class="mb-0">No service inquiries received yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($inquiries->hasPages())
            <div class="card-footer bg-white border-top py-3 border-0">
                {{ $inquiries->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
