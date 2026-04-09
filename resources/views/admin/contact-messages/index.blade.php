@extends('admin.layout.adminlayout')

@section('header_title', 'Contact Messages')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Inquiries</h5>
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
                            @forelse($messages as $msg)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $msg->name }}</td>
                                <td>
                                    <div><a href="mailto:{{ $msg->email }}" class="text-decoration-none">{{ $msg->email }}</a></div>
                                    <div class="text-muted small">{{ $msg->phone ?? 'No Phone' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                        {{ $msg->service_interest ?? 'General Inquiry' }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $msg->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                     <form action="{{ route('admin.contact-messages.update_status', $msg->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm shadow-none 
                                            @if($msg->status == 'pending') bg-warning bg-opacity-10 text-warning-emphasis border-warning
                                            @elseif($msg->status == 'contacted') bg-success bg-opacity-10 text-success-emphasis border-success
                                            @elseif($msg->status == 'cold') bg-info bg-opacity-10 text-info-emphasis border-info
                                            @elseif($msg->status == 'spam') bg-danger bg-opacity-10 text-danger-emphasis border-danger
                                            @endif
                                            " onchange="this.form.submit()" style="width: 130px; font-weight: 500;">
                                            <option value="pending" {{ $msg->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="contacted" {{ $msg->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                            <option value="cold" {{ $msg->status == 'cold' ? 'selected' : '' }}>Cold Lead</option>
                                            <option value="spam" {{ $msg->status == 'spam' ? 'selected' : '' }}>Spam</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#viewModal{{ $msg->id }}" title="Read Message">
                                        <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">visibility</span>
                                    </button>
                                    <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Are you sure you want to permanently delete this message?')" title="Delete Message">
                                            <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- View Message Modal -->
                            <div class="modal fade" id="viewModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom-0 bg-light">
                                            <h5 class="modal-title fw-bold">Message from {{ $msg->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">Service Interest</small>
                                                <p class="mb-0 fw-medium">{{ $msg->service_interest ?? 'Not Specified' }}</p>
                                            </div>
                                            <div>
                                                <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">Full Message</small>
                                                <div class="p-3 bg-light rounded mt-1 border">
                                                    {!! nl2br(e($msg->message)) !!}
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
                                    <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.5;">inbox</span>
                                    <p class="mb-0">No contact messages received yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($messages->hasPages())
            <div class="card-footer bg-white border-top py-3 border-0">
                {{ $messages->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
