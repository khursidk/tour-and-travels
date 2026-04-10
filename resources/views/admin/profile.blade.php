@extends('admin.layout.adminlayout')

@section('header_title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Edit Profile Details</h5>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-600">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $admin->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $admin->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4" style="opacity: 0.1;">

                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Change Password</h6>
                        <p class="text-muted small">Leave blank if you don't want to change the password.</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-600">New Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" style="background-color: var(--primary); border: none;">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-primary text-white" style="background: linear-gradient(135deg, var(--primary), var(--primary-hover));">
            <div class="card-body p-4 text-center">
                <div class="avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem; background: rgba(255,255,255,0.2);">
                    {{ substr($admin->name, 0, 1) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $admin->name }}</h5>
                <p class="mb-3 opacity-75">{{ $admin->email }}</p>
                <div class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold">Administrator</div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Login Activity</h6>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="material-symbols-outlined text-muted">history</div>
                    <div>
                        <div class="small fw-bold">Last Update</div>
                        <div class="text-muted small">{{ $admin->updated_at ? $admin->updated_at->diffForHumans() : 'Never' }}</div>
                    </div>
                </div>
                 <div class="d-flex align-items-center gap-3">
                    <div class="material-symbols-outlined text-muted">calendar_today</div>
                    <div>
                        <div class="small fw-bold">Joined On</div>
                        <div class="text-muted small">{{ $admin->created_at ? $admin->created_at->format('M d, Y') : 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
