@extends('admin.layout.adminlayout')

@section('header_title', 'Overview')

@section('content')
<style>
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: transform 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bg-blue-light { background: #dbeafe; color: #2563eb; }
    .bg-green-light { background: #dcfce7; color: #16a34a; }
    .bg-yellow-light { background: #fef9c3; color: #ca8a04; }
    .bg-purple-light { background: #f3e8ff; color: #9333ea; }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
        margin-bottom: 0;
    }

    .panel {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0,0,0,0.05);
        padding: 1.5rem;
        height: 100%;
    }

    .panel-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 1.5rem;
    }

    .activity-item {
        display: flex;
        gap: 1rem;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }
    .activity-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--bg-body);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
    }

    .badge-status {
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        font-weight: 600;
        border-radius: 6px;
    }
</style>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon bg-blue-light">
                <span class="material-symbols-outlined">book_online</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_bookings'] }}</p>
                <p class="stat-label">Total Bookings</p>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon bg-green-light">
                <span class="material-symbols-outlined">travel_explore</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_services'] }}</p>
                <p class="stat-label">Total Services</p>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon bg-yellow-light">
                <span class="material-symbols-outlined">directions_car</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_cars'] }}</p>
                <p class="stat-label">Total Cars</p>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card" style="background: #fff0f6;">
            <div class="stat-icon" style="background: #ffe0e6; color: #eb2f96;">
                <span class="material-symbols-outlined">article</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_blogs'] }}</p>
                <p class="stat-label">Total Blogs</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="stat-card" style="background: #f0f5ff;">
            <div class="stat-icon" style="background: #adc6ff; color: #2f54eb;">
                <span class="material-symbols-outlined">collections</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_galleries'] }}</p>
                <p class="stat-label">Gallery Images</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="stat-card" style="background: #f6ffed;">
            <div class="stat-icon" style="background: #b7eb8f; color: #52c41a;">
                <span class="material-symbols-outlined">contact_support</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_contacts'] }}</p>
                <p class="stat-label">Contact Enquiries</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card" style="background: #fdf2f8;">
            <div class="stat-icon" style="background: #fce7f3; color: #db2777;">
                <span class="material-symbols-outlined">person_search</span>
            </div>
            <div>
                <p class="stat-value">{{ $stats['total_inquiries'] }}</p>
                <p class="stat-label">Service Inquiries</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Quick Actions -->
    <div class="col-lg-8">
        <div class="panel">
            <h5 class="panel-title">System Status & Quick Actions</h5>
            
            <div class="p-4 rounded-3 mb-4" style="background: rgba(37, 99, 235, 0.05); border: 1px dashed rgba(37, 99, 235, 0.2);">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-circle" style="width:48px;height:48px;font-size:1.5rem;">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Platform Oasis Core is Online</h6>
                        <p class="text-muted mb-0" style="font-size:0.85rem">All systems operational. Website frontend is accessible to the public.</p>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">add_circle</span>
                        <span class="fw-bold">Add Service</span>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.cars.create') }}" class="btn btn-outline-success w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">directions_car</span>
                        <span class="fw-bold">Add Car</span>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-outline-info w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">article</span>
                        <span class="fw-bold">Add Blog</span>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">upload</span>
                        <span class="fw-bold">Upload Gallery</span>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-warning w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">list_alt</span>
                        <span class="fw-bold">View Bookings</span>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-danger w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">person_search</span>
                        <span class="fw-bold">View Inquiries</span>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-dark w-100 py-3 d-flex flex-column align-items-center justify-content-center gap-2 border-dashed shadow-sm h-100" style="border-radius: 12px; border-style: dashed !important; text-decoration:none;">
                        <span class="material-symbols-outlined">mail</span>
                        <span class="fw-bold">View Messages</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-4">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="panel-title mb-0">Recent Activity</h5>
                <a href="#" style="font-size:0.85rem; font-weight:600; text-decoration:none;">View All</a>
            </div>

            <div class="activity-item">
                <div class="activity-icon"><span class="material-symbols-outlined" style="font-size:1rem;">login</span></div>
                <div>
                    <h6 class="mb-1" style="font-size:0.9rem; font-weight:600;">System Bootstrap</h6>
                    <p class="text-muted mb-1" style="font-size:0.8rem;">Initial administrator account created.</p>
                    <span class="text-muted" style="font-size:0.75rem;">Just now</span>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-icon"><span class="material-symbols-outlined" style="font-size:1rem;">build</span></div>
                <div>
                    <h6 class="mb-1" style="font-size:0.9rem; font-weight:600;">Core Integration</h6>
                    <p class="text-muted mb-1" style="font-size:0.8rem;">Frontend templates mapped to Laravel.</p>
                    <span class="text-muted" style="font-size:0.75rem;">Recently</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
