@extends('templates.app')

@section('title', 'Edit Product')

@section('extra-css')
<style>
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-label {
        font-weight: 600;
        font-size: .9rem;
        margin-bottom: .5rem;
        color: var(--clr-text);
    }
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: .5rem;
        padding: .625rem .875rem;
        font-size: .875rem;
        transition: all .2s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .preview-image {
        width: 100%;
        max-width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: .75rem;
        border: 1px solid #e2e8f0;
        margin-top: .5rem;
    }
    .upload-area {
        position: relative;
        padding: 2rem;
        border: 2px dashed #e2e8f0;
        border-radius: .75rem;
        text-align: center;
        cursor: pointer;
        transition: all .2s ease;
        background: #f9fafb;
    }
    .upload-area:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    .upload-area input[type="file"] {
        display: none;
    }
    .tox-tinymce { border-radius: .5rem !important; }
    .btn-group-action {
        display: flex;
        gap: .75rem;
        margin-top: 2rem;
        justify-content: flex-end;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Edit Product</h4>
        <p class="text-muted mb-0" style="font-size:.85rem">Update product details</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mx-auto">
        <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            @method('PUT')

            {{-- Product Image --}}
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-image me-2"></i>Product Image
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewImage(this)">
                            <div>
                                <i class="bi bi-cloud-upload" style="font-size:2rem;color:#cbd5e1;margin-bottom:.5rem"></i>
                                <div style="font-weight:500;margin-bottom:.25rem">Click to upload or drag and drop</div>
                                <div style="font-size:.8rem;color:#94a3b8">SVG, PNG, JPG, GIF up to 10MB</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted d-block mb-2">Current Image:</small>
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="preview-image">
                        </div>
                        <img id="imagePreview" class="preview-image d-none">
                    </div>
                    @error('image')
                        <div class="alert alert-danger alert-sm py-2" role="alert">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>
            </div>

            {{-- Product Details --}}
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-info-circle me-2"></i>Product Details
                </div>
                <div class="card-body">
                    {{-- Title --}}
                    <div class="form-group">
                        <label for="title" class="form-label">Product Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" 
                               placeholder="Enter product name" value="{{ old('title', $product->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="alert alert-danger alert-sm py-2 mt-2" role="alert">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="row">
                        {{-- Price --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price" class="form-label">Price (IDR) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" 
                                       placeholder="0" value="{{ old('price', $product->price) }}" required min="0">
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Stock --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" 
                                       placeholder="0" value="{{ old('stock', $product->stock) }}" required min="0">
                                @error('stock')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="btn-group-action">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-lg me-1"></i> Update Product
                </button>
                <a href="/products/{{ $product->id }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extra-js')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#description',
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount', 'codesample',
            'autosave', 'pagebreak', 'paste'
        ],
        toolbar: [
            'undo redo | formatselect | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | numlist bullist outdent indent',
            'link image media table | codesample code | removeformat help | fullscreen'
        ],
        height: 400,
        menubar: 'file edit view insert format tools table help',
        statusbar: true,
        branding: false,
        promotion: false,
        skin: 'oxide',
        content_css: 'default',
        body_class: 'mce-content-body',
        relative_urls: false,
        remove_script_host: false,
        document_base_url: "{{ url('/') }}/",
        
        // Advanced options
        automatic_uploads: true,
        file_picker_types: 'file image media',
        toolbar_sticky: true,
        
        // Content settings
        verify_html: true,
        cleanup: true,
        convert_urls: true,
        
        // Formatting
        font_formats: 'Poppins=Poppins,sans-serif; Arial=arial,helvetica,sans-serif; Times New Roman=times new roman,times,serif; Courier New=courier new,courier,monospace',
        fontsize_formats: '8px 9px 10px 11px 12px 13px 14px 15px 16px 17px 18px 24px 36px 48px',
        
        // Color picker
        color_picker_callback: function(callback, value) {
            callback(value);
        },
        
        setup: function(editor) {
            editor.on('init', function() {
                var iframe = editor.getContentAreaContainer().querySelector('iframe');
                if (iframe) {
                    iframe.style.borderRadius = '.5rem';
                }
            });
        }
    });

    // Image preview
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Form submission with validation
    $(function() {
        $('#productForm').on('submit', function(e) {
            // Sync TinyMCE content to textarea
            tinymce.triggerSave();
            
            var title = $('#title').val().trim();
            var description = $('#description').val().trim();
            
            if (!title) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'Please enter a product title'
                });
                return false;
            }
            
            if (!description) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'Please enter a product description'
                });
                return false;
            }
        });
    });
</script>
@endsection
