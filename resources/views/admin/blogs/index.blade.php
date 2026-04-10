@extends('admin.layout.adminlayout')

@section('header_title', 'Manage Blog Posts')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">All Blog Posts</h5>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="material-symbols-outlined nav-icon" style="font-size: 1.25rem;">add_circle</span>
            Add New Post
        </a>
    </div>
    
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3 mb-0">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted" style="font-size: 0.85rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4">Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Published Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                    <tr>
                        <td class="ps-4">
                            @if($blog->featured_image)
                                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="Img" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                            @else
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="width:50px;height:50px;border-radius:4px;font-size:0.7rem;">None</div>
                            @endif
                        </td>
                        <td class="fw-medium">{{ Str::limit($blog->title, 40) }}</td>
                        <td>{{ $blog->author_name ?? 'N/A' }}</td>
                        <td>
                            @if($blog->status === 'published')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 rounded-pill">Published</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-2 py-1 rounded-pill">Draft</span>
                            @endif
                        </td>
                        <td class="text-secondary" style="font-size:0.9rem;">
                            {{ $blog->published_at ? $blog->published_at->format('M d, Y') : '-' }}
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.blogs.show', $blog->id) }}" class="btn btn-sm btn-outline-info" title="View Details">
                                    <span class="material-symbols-outlined" style="font-size: 1.1rem; vertical-align: middle;">visibility</span>
                                </a>
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <span class="material-symbols-outlined" style="font-size: 1.1rem; vertical-align: middle;">edit</span>
                                </a>
                                
                                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this blog post?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <span class="material-symbols-outlined" style="font-size: 1.1rem; vertical-align: middle;">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No blog posts found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
