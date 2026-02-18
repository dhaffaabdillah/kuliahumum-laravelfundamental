@extends('templates.app')

@section('title', 'Products')

@section('content')
{{-- Page Header --}}
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Products</h4>
        <p class="text-muted mb-0" style="font-size:.85rem">Manage your product inventory</p>
    </div>
    <a href="/products/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width:42px;height:42px;background:#eff6ff;color:#3b82f6;font-size:1.2rem">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem">Total Products</div>
                    <div class="fw-bold">{{ $totalProducts }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width:42px;height:42px;background:#f0fdf4;color:#22c55e;font-size:1.2rem">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem">In Stock</div>
                    <div class="fw-bold">{{ $inStockProducts }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width:42px;height:42px;background:#fef2f2;color:#ef4444;font-size:1.2rem">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem">Out of Stock</div>
                    <div class="fw-bold">{{ $outOfStockProducts }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width:42px;height:42px;background:#fefce8;color:#eab308;font-size:1.2rem">
                    <i class="bi bi-tag"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem">Categories</div>
                    <div class="fw-bold">1</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Product Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Product List</span>
        <input type="text" id="searchProduct" class="form-control form-control-sm" placeholder="Search..." style="max-width:220px">
    </div>
    <div class="card-body p-0">
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3" style="width:60px">Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-end pe-3" style="width:120px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="ps-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" 
                                         style="width:50px;height:50px;object-fit:cover;border-radius:.375rem;">
                                </td>
                                <td class="fw-medium">{{ $product->title }}</td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>
                                    @if($product->stock > 10)
                                        <span class="badge text-bg-success">{{ $product->stock }}</span>
                                    @elseif($product->stock > 0)
                                        <span class="badge text-bg-warning text-dark">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge text-bg-danger">Out of Stock</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="/products/{{ $product->id }}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></a>
                                        <a href="/products/{{ $product->id }}/edit" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-outline-danger btn-delete" data-product-id="{{ $product->id }}" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash3"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size:3rem;color:#cbd5e1"></i>
                <h5 class="mt-3 text-muted fw-600">Tidak ada produk</h5>
                <p class="text-muted" style="font-size:.9rem">Mulai tambahkan produk baru Anda sekarang</p>
                <a href="/products/create" class="btn btn-primary btn-sm mt-2">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>
        @endif
    </div>
    @if($products->count() > 0)
        <div class="card-footer bg-white border-top">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection

@section('extra-js')
<script>
    $(function () {
        // Search filter
        $('#searchProduct').on('keyup', function () {
            var val = $(this).val().toLowerCase();
            $('table tbody tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
            });
        });

        // SweetAlert delete confirmation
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
                    // Redirect atau buat form delete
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
