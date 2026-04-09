@extends('admin.layout.adminlayout')

@section('header_title', 'Chatbot Leads')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Live Chat Inquiries</h5>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3">{{ session('success') }}</div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted" style="font-size: 0.85rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Phone Number</th>
                                <th>Query Preview</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leads as $lead)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $lead->name }}</td>
                                <td>
                                    <div class="text-primary fw-medium">{{ $lead->phone ?? 'Skipped' }}</div>
                                </td>
                                <td>
                                    <span class="d-inline-block text-truncate text-muted" style="max-width: 200px;">
                                        {{ $lead->message ?? 'No Message Provided' }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $lead->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                     <form action="{{ route('admin.chatbot-leads.update_status', $lead->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm shadow-none 
                                            @if($lead->status == 'pending') bg-warning bg-opacity-10 text-warning-emphasis border-warning
                                            @elseif($lead->status == 'contacted') bg-success bg-opacity-10 text-success-emphasis border-success
                                            @endif
                                            " onchange="this.form.submit()" style="width: 120px; font-weight: 500;">
                                            <option value="pending" {{ $lead->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#viewModal{{ $lead->id }}" title="Read Message">
                                        <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">visibility</span>
                                    </button>
                                    <form action="{{ route('admin.chatbot-leads.destroy', $lead->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this chatbot lead?')" title="Delete Lead">
                                            <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- View Message Modal -->
                            <div class="modal fade" id="viewModal{{ $lead->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom-0 bg-light">
                                            <h5 class="modal-title fw-bold">Chatbot Capture: {{ $lead->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3 d-flex justify-content-between border-bottom pb-3">
                                                <div>
                                                    <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">Phone</small>
                                                    <p class="mb-0 fw-medium">{{ $lead->phone ?? 'Not provided' }}</p>
                                                </div>
                                                <div class="text-end">
                                                    <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">Status</small>
                                                    <p class="mb-0 fw-medium {{ $lead->status == 'contacted' ? 'text-success' : 'text-warning' }}">{{ ucfirst($lead->status) }}</p>
                                                </div>
                                            </div>
                                            <div>
                                                <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 1px;">User Query</small>
                                                <div class="p-3 bg-light rounded mt-1 border">
                                                    {!! nl2br(e($lead->message ?? 'User skipped the query step.')) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            @if($lead->phone)
                                            <a href="tel:{{ $lead->phone }}" class="btn btn-primary d-flex align-items-center gap-2"><span class="material-symbols-outlined" style="font-size: 1.2rem;">call</span> Call Now</a>
                                            @endif
                                            <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.5;">robot</span>
                                    <p class="mb-0">No chatbot leads captured yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($leads->hasPages())
            <div class="card-footer bg-white border-top py-3 border-0">
                {{ $leads->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
