@extends('templates.app')

@section('title', $product->title)

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">{{ $product->title }}</h4>
        <p class="text-muted mb-0" style="font-size:.85rem">Product Details</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/products/{{ $product->id }}/edit" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="/products" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" 
                             class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                    </div>
                    <div class="col-md-7">
                        <h5 class="fw-bold mb-3">{{ $product->title }}</h5>
                        
                        <div class="mb-3">
                            <span class="text-muted d-block" style="font-size:.85rem">Price</span>
                            <h4 class="fw-bold text-primary mb-0">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted d-block" style="font-size:.85rem">Stock Status</span>
                            @if($product->stock > 10)
                                <span class="badge text-bg-success fs-6">In Stock ({{ $product->stock }})</span>
                            @elseif($product->stock > 0)
                                <span class="badge text-bg-warning text-dark fs-6">Low Stock ({{ $product->stock }})</span>
                            @else
                                <span class="badge text-bg-danger fs-6">Out of Stock</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <span class="text-muted d-block" style="font-size:.85rem">Date Created</span>
                            <small class="text-muted">{{ $product->created_at->format('d M Y - H:i') }}</small>
                        </div>

                        <div>
                            <span class="text-muted d-block" style="font-size:.85rem">Last Updated</span>
                            <small class="text-muted">{{ $product->updated_at->format('d M Y - H:i') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-text me-2"></i>Description
            </div>
            <div class="card-body">
                <div style="line-height: 1.8; color: #495057;">
                    {!! $product->description !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Product Info
            </div>
            <div class="card-body" style="font-size:.9rem">
                <div class="mb-3">
                    <span class="text-muted d-block mb-1">Product ID</span>
                    <code style="background: #f8f9fa; padding: .25rem .5rem; border-radius: .25rem;">{{ $product->id }}</code>
                </div>
                <div class="mb-3">
                    <span class="text-muted d-block mb-1">Total Stock</span>
                    <strong>{{ $product->stock }} units</strong>
                </div>
                <div class="mb-3">
                    <span class="text-muted d-block mb-1">Price</span>
                    <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                </div>
                <div class="mb-3">
                    <span class="text-muted d-block mb-1">Status</span>
                    @if($product->stock > 0)
                        <span class="badge text-bg-success">Available</span>
                    @else
                        <span class="badge text-bg-danger">Unavailable</span>
                    @endif
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <a href="/products/{{ $product->id }}/edit" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit Product
                    </a>
                    <button class="btn btn-danger btn-sm btn-delete" data-product-id="{{ $product->id }}">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    $(function () {
        // Delete button
        $('.btn-delete').on('click', function () {
            var productId = $(this).data('product-id');
            Swal.fire({
                title: 'Hapus produk?',
                text: 'Data yang dihapus tidak bisa dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = $('<form>', {
                        'method': 'POST',
                        'action': '/products/' + productId
                    });
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': '_token',
                        'value': $('meta[name="csrf-token"]').attr('content')
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': '_method',
                        'value': 'DELETE'
                    }));
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
