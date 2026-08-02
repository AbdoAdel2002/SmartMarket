@extends('master')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex align-items-center mb-4 gap-3">
            <a href="{{ route('products.index') }}" class="btn btn-light rounded-circle shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0">Edit Product</h2>
                <p class="text-muted mb-0">Update the product details</p>
            </div>
        </div>

        <div class="card card-modern p-4">
            @if($errors->any())
                <div class="alert alert-danger alert-floating mb-4">
                    <ul class="mb-0 ps-3 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-floating mb-4">
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" placeholder="Product Name" required>
                    <label for="name">Product Name</label>
                </div>

                <div class="form-floating mb-4">
                    <textarea class="form-control" id="description" name="description" placeholder="Description" style="height: 120px" required>{{ old('description', $product->description) }}</textarea>
                    <label for="description">Description</label>
                </div>

                <div class="form-floating mb-4">
                    <select class="form-select" id="status" name="status" required>
                        <option value="available" @selected(old('status', $product->status) === 'available')>Available</option>
                        <option value="out_of_stock" @selected(old('status', $product->status) === 'out_of_stock')>Out of Stock</option>
                    </select>
                    <label for="status">Status</label>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 d-flex align-items-center gap-2">
                        <i class="bi bi-check-lg"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
