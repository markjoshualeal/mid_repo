@extends('layouts.app')

@section('content')
<h2>Edit Product</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $product->name) }}">
    </div>
    <div class="mb-3">
        <label for="price" class="form-label">Price (₱)</label>
        <input type="number" name="price" step="0.01" class="form-control" required value="{{ old('price', $product->price) }}">
    </div>
    <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" required value="{{ old('stock', $product->stock) }}">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
