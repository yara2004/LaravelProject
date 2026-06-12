@extends('layouts.app')
@section('content')

<div class="admin-layout">
    @include('admin.partials.sidebar')

    <div class="admin-content">
        <div class="mb-4">
            <a href="{{ route('admin.products.index') }}" style="color:#9e8e7e; font-size:0.85rem; text-decoration:none;">&larr; Back to Products</a>
            <h2 class="serif mt-2 mb-0" style="color:#3b2f2f;">Add New Product</h2>
        </div>

        <div class="card" style="max-width:680px;">
            <div class="card-body p-4">
                @if($errors->any())
                <div class="alert alert-danger mb-3" style="font-size:0.88rem;">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
                @endif

                <form action="{{ route('admin.products.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Occasion <span style="color:#c9a0a0;">*</span></label>
                        <select name="occasion_id" class="form-select" required>
                            <option value="">Select occasion</option>
                            @foreach($occasions as $occ)
                            <option value="{{ $occ->id }}" {{ old('occasion_id') == $occ->id ? 'selected' : '' }}>
                                {{ $occ->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Name <span style="color:#c9a0a0;">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span style="color:#c9a0a0;">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Price (USD) <span style="color:#c9a0a0;">*</span></label>
                            <input type="number" name="price" class="form-control" value="{{ old('price') }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Stock Quantity <span style="color:#c9a0a0;">*</span></label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" min="0" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Image URL <span style="color:#9e8e7e; font-weight:400;">(optional)</span></label>
                        <input type="text" name="image" class="form-control" value="{{ old('image') }}" placeholder="Leave empty for default display">
                        <small style="color:#9e8e7e; font-size:0.8rem;">You can add an image URL or leave it blank. Products display beautifully without images.</small>
                    </div>
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary px-4">Add Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
