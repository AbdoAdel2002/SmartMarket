@extends('master')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Products Dashboard</h2>
        <p class="text-muted mb-0">Manage and view your inventory</p>
    </div>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Add New Product
        </a>
    @endif
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @forelse($products as $product)
        <div class="col">
            <div class="card card-modern h-100 position-relative">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold text-truncate pe-2 mb-0" title="{{ $product->name }}">{{ $product->name }}</h5>
                        @if($product->status === 'available')
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 border border-success border-opacity-25" style="font-size: 0.75rem;"><i class="bi bi-check-circle-fill me-1"></i> Available</span>
                        @else
                            <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2 border border-danger border-opacity-25" style="font-size: 0.75rem;"><i class="bi bi-x-circle-fill me-1"></i> Out of Stock</span>
                        @endif
                    </div>
                    
                    <p class="card-text text-muted mb-4" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.95rem;">
                        {{ $product->description }}
                    </p>

                    <div class="mt-auto d-flex align-items-center justify-content-between pt-3 border-top" style="border-color: var(--bg-body) !important;">
                        <div class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-person-circle"></i>
                            <span class="text-truncate" style="max-width: 100px;">{{ $product->admin?->name ?? $product->user?->name }}</span>
                        </div>
                        
                        @if(Auth::user()->role === 'admin')
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-circle shadow-sm" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;" title="Edit Product">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-circle shadow-sm" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;" title="Delete Product">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-modern p-5 text-center">
                <i class="bi bi-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                <h4 class="fw-bold">No Products Found</h4>
                <p class="text-muted mb-4">There are currently no products in the inventory.</p>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('products.create') }}" class="btn btn-primary px-4">Create First Product</a>
                @endif
            </div>
        </div>
    @endforelse
</div>

@endsection

