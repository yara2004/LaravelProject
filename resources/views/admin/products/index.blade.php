@extends('layouts.app')
@section('content')

<div class="admin-layout">
    @include('admin.partials.sidebar')

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="serif mb-1" style="color:#3b2f2f;">Products</h2>
                <p style="color:#9e8e7e; font-size:0.9rem; margin:0;">Manage your accessory collection</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Add Product</a>
        </div>

        <div class="card">
            <div class="card-body p-0">
                @if($products->isEmpty())
                <div class="text-center py-5" style="color:#9e8e7e;">No products yet. <a href="{{ route('admin.products.create') }}" style="color:#c9a0a0;">Add one</a>.</div>
                @else
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="padding:1rem 1.2rem;">#</th>
                            <th style="padding:1rem;">Product</th>
                            <th style="padding:1rem;">Occasion</th>
                            <th style="padding:1rem;">Price</th>
                            <th style="padding:1rem;">Stock</th>
                            <th style="padding:1rem;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td style="padding:1rem 1.2rem; vertical-align:middle; color:#9e8e7e; font-size:0.85rem;">{{ $product->id }}</td>
                            <td style="padding:1rem; vertical-align:middle;">
                                <div style="font-weight:600; color:#3b2f2f; font-size:0.9rem;">{{ $product->name }}</div>
                                <small style="color:#9e8e7e;">{{ Str::limit($product->description, 50) }}</small>
                            </td>
                            <td style="padding:1rem; vertical-align:middle;">
                                <span class="badge-occasion">{{ $product->occasion->name }}</span>
                            </td>
                            <td style="padding:1rem; vertical-align:middle; color:#c4a35a; font-weight:600;">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td style="padding:1rem; vertical-align:middle; font-size:0.88rem; color:{{ $product->stock > 0 ? '#2d7a4f' : '#c9a0a0' }};">
                                {{ $product->stock }}
                            </td>
                            <td style="padding:1rem; vertical-align:middle;">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" style="font-size:0.75rem;">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-rose" style="font-size:0.75rem;">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
