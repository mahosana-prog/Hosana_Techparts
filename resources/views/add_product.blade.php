@extends('layouts')

@section('title', 'Add Product | TechPartsHub')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
  <h2 class="mb-4 text-center">Add New Product</h2>

  {{-- Success/Error Messages --}}
  @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
      <div class="alert alert-danger">
          <ul class="mb-0">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  {{-- Product Form --}}
  <form action="{{ route('product.save') }}" method="POST" enctype="multipart/form-data">
    @csrf {{-- CSRF protection token [cite: 2086] --}}

    {{-- Product ID --}}
    <div class="mb-3">
      <label class="form-label fw-bold">Product ID</label>
      <input 
        type="text" 
        class="form-control bg-light" 
        name="product_id" 
        [cite_start]value="{{ $product_id ?? '' }}" {{-- Populated by controller [cite: 2085] --}}
        readonly {{-- Cannot be edited --}}
      >
    </div>

    {{-- Product Name --}}
    <div class="mb-3">
      <label class="form-label fw-bold">Product Name</label>
      <input 
        type="text" 
        class="form-control" 
        name="name" 
        value="{{ old('name') }}" 
        placeholder="Enter product name"
        required
      >
    </div>

    {{-- Product Category --}}
    <div class="mb-3">
      <label class="form-label fw-bold">Product Category</label>
      <select class="form-select" name="cat" required>
          <option value="">Select a Category</option>
          @foreach (['Processor','Motherboard','RAM','Storage','GPU','Power Supply','Peripherals'] as $category) {{-- [cite: 2092] --}}
              <option value="{{ $category }}" {{ old('cat') == $category ? 'selected' : '' }}>
                  {{ $category }}
              </option>
          @endforeach
      </select>
    </div>

    {{-- Quantity --}}
    <div class="mb-3">
      <label class="form-label fw-bold">Quantity</label>
      <input 
        type="number" 
        class="form-control" 
        name="qty" 
        min="0" 
        value="{{ old('qty') }}" 
        placeholder="Enter quantity"
        required
      >
    </div>

    {{-- Price --}}
    <div class="mb-3">
      <label class="form-label fw-bold">Price (₱)</label>
      <input 
        type="number" 
        step="0.01" 
        class="form-control" 
        name="price" 
        value="{{ old('price') }}" 
        placeholder="Enter price"
        required
      >
    </div>

    {{-- Product Picture --}}
    <div class="mb-3">
      <label class="form-label fw-bold">Product Picture</label>
      <input 
        type="file" {{-- Changed type to 'file' --}}
        class="form-control" 
        name="picture" {{-- Used 'picture' as input name --}}
        accept="image/*"
        required {{-- Changed to required as per instruction validation [cite: 2075] --}}
      >
      <small class="text-muted">Accepted formats: JPG, PNG (max: 2MB)</small>
    </div>

    <div class="d-grid gap-2">
      <button type="submit" class="btn btn-success">Save Product</button>
      <a href="{{ route('product.list') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection