@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="bi bi-box-seam"></i> Products Management</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Product
        </a>
    </div>
</div>

<!-- Search Box -->
<div class="row mb-3">
    <div class="col-md-6">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="input-group">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search products..."
                       value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i> Search
                </button>
                @if(request('search'))
                    <a href="{{ route('products.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-x"></i> Clear
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body">
       
    @if($products->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                <tr>
                    <td><strong>{{ $products->firstItem() + $index }}</strong></td>
                    <td><strong>{{ $product->product_name }}</strong></td>
                    <td>
                        <span class="badge bg-info">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td>{{ format_currency($product->price) }}</td>
                    <td>
                        <span class="badge {{ $product->quantity_in_stock > 10 ? 'bg-success' : ($product->quantity_in_stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                            {{ $product->quantity_in_stock }}
                        </span>
                    </td>
                    <td>
                        @if($product->quantity_in_stock > 10)
                            <span class="badge bg-success">In Stock</span>
                        @elseif($product->quantity_in_stock > 0)
                            <span class="badge bg-warning">Low Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('products.edit', $product) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
            <!-- Pagination -->
            <div class="mt-3">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-box-seam" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No products found.</p>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Your First Product
                </a>
            </div>
        @endif
    </div>
</div>
@endsection