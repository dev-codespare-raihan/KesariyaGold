@extends('layouts.AdminDashboard')
@section('title', 'Edit Notice')

@section('content')
<div class="card border-0 shadow mb-4 mt-4">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
        <h2 class="fs-5 fw-bold mb-0">Edit Notice</h2>
        <a href="{{ route('Admin.AdminAllNotices') }}" class="btn btn-sm btn-gray-200">Back to List</a>
    </div>
    <div class="card-body">
        <form action="#" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="title" class="fw-bold">Notice Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $notice->title) }}" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="status" class="fw-bold">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" {{ $notice->status == 'active' ? 'selected' : '' }}>Active (Visible to Users)</option>
                        <option value="inactive" {{ $notice->status == 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="expires_at" class="fw-bold">Auto-Expire Date & Time (Optional)</label>
                    <input type="datetime-local" name="expires_at" id="expires_at" class="form-control" 
                           value="{{ old('expires_at', $notice->expires_at ? $notice->expires_at->format('Y-m-d\TH:i') : '') }}">
                    <small class="text-muted">Leave blank if this notice should never expire.</small>
                </div>
            </div>

            <div class="mb-4">
                <label for="editor" class="fw-bold">Notice Content</label>
                <textarea name="content" id="editor" rows="10">{{ old('content', $notice->content) }}</textarea> 
            </div>

            <button type="submit" class="btn btn-warning fw-bold">Update Notice</button>
        </form>
    </div>
</div>

<!-- Include CKEditor 5 Script -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    // 1. Define the Custom Upload Adapter
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }

        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);
                
                // Laravel requires CSRF token for POST requests
                data.append('_token', '{{ csrf_token() }}');

                // Send the image to our Laravel controller
                fetch("{{ route('Admin.EditorImageUpload') }}", {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(response => {
                    if (response.error) {
                        reject(response.error.message);
                    } else {
                        // CKEditor needs the URL mapped to 'default'
                        resolve({
                            default: response.url
                        });
                    }
                })
                .catch(error => {
                    reject('Upload failed');
                });
            }));
        }

        abort() {
            // Can be implemented to abort the fetch request if needed
        }
    }

    // 2. Create a plugin function that injects the adapter into CKEditor
    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    // 3. Initialize CKEditor and attach the custom plugin
    document.addEventListener("DOMContentLoaded", function() {
        ClassicEditor
            .create(document.querySelector('#editor'), {
                extraPlugins: [MyCustomUploadAdapterPlugin],
            })
            .catch(error => {
                console.error(error);
            });
    });
</script>

<style>
    .ck-editor__editable_inline {
        min-height: 250px;
    }
</style>
@endsection