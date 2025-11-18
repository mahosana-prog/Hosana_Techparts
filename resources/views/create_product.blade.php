@extends('layouts')

@section('title', 'Add Product | TechPartsHub')

@section('content')
<div class="container mt-5" style="max-width:600px;">
  <h2 class="mb-4 text-center">Add Product</h2>

  <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Product Category</label>
      <select class="form-select" name="cat" required>
        <option value="">Select a Category</option>
        @foreach (['Processor', 'Motherboard', 'RAM', 'Storage', 'GPU', 'Power Supply', 'Peripherals'] as $category)
          <option value="{{ $category }}" {{ old('cat') === $category ? 'selected' : '' }}>{{ $category }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Quantity</label>
      <input type="number" class="form-control" name="qty" value="{{ old('qty', 1) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Price (₱)</label>
      <input type="number" step="0.01" class="form-control" name="price" value="{{ old('price', 0.00) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Picture</label>
      <input type="file" class="form-control" name="picture" accept="image/*">
    </div>

    <div class="d-flex justify-content-between">
      <a href="{{ route('product.list') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">Save Product</button>
    </div>
  </form>
</div>
@endsection
