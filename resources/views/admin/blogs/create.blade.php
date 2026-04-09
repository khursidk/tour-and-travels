@extends('admin.layout.adminlayout')

@section('header_title', 'Add Blog Post')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold">Create New Blog Post</h5>
    </div>
    
    <div class="card-body p-4">
        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- Main Content Column -->
                <div class="col-lg-8 pe-lg-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Slug *</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required placeholder="e.g. shadow-of-konark">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Content *</label>
                        <textarea name="content" id="summernote" class="form-control" rows="12" required>{{ old('content') }}</textarea>
                    </div>

                    <h5 class="fw-bold mt-5 mb-3 border-bottom pb-2">SEO Variables</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords') }}" placeholder="Comma separated">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Canonical URL</label>
                        <input type="url" name="canonical_url" class="form-control" value="{{ old('canonical_url') }}">
                    </div>

                    <h5 class="fw-bold mt-4 mb-3 border-bottom pb-2">Open Graph (Social)</h5>
                    <div class="mb-3">
                        <label class="form-label fw-medium">OG Title</label>
                        <input type="text" name="og_title" class="form-control" value="{{ old('og_title') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">OG Description</label>
                        <textarea name="og_description" class="form-control" rows="2">{{ old('og_description') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium">OG Image</label>
                        <input type="file" name="og_image" class="form-control" accept="image/*">
                    </div>
                </div>

                <!-- Sidebar Settings Column -->
                <div class="col-lg-4 border-start ps-lg-4 mt-4 mt-lg-0">
                    <div class="mb-4">
                        <label class="form-label fw-medium">Publish Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium w-100">Featured Image</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                        <div class="form-text">Recommended size: 1200x800px</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Author Name</label>
                        <input type="text" name="author_name" class="form-control" value="{{ old('author_name', Auth::user()->name) }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Tags / Category</label>
                        <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="e.g. Travel, Guide">
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary py-2 d-flex justify-content-center align-items-center gap-2">
                            <span class="material-symbols-outlined">save</span>
                            Save Post
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-light border mt-2">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 400,
                placeholder: 'Start writing your blog post here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
@endsection
@endsection
