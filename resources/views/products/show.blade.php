@extends('layouts.app')
@section('content')

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="font-size:0.85rem;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:#9e8e7e;">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" style="color:#9e8e7e;">Accessories</a></li>
            <li class="breadcrumb-item active" style="color:#3b2f2f;">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5 align-items-start">
        {{-- Image --}}
        <div class="col-md-5">
            <div class="card-img-placeholder large" style="border-radius:8px; font-size:5rem;">
                @php
                    $icons = ['💍','🎀','✨','🤍','🎓','🌸','💎','🎁','🪩','🌺'];
                    echo $icons[$product->id % count($icons)];
                @endphp
            </div>
        </div>

        {{-- Details --}}
        <div class="col-md-7">
            <span class="badge-occasion mb-3 d-inline-block">{{ $product->occasion->name }}</span>
            <h1 class="serif mb-2" style="color:#3b2f2f; font-size:2rem;">{{ $product->name }}</h1>
            <p class="price mb-3" style="font-size:1.5rem;">${{ number_format($product->price, 2) }}</p>
            <p style="color:#6b5b5b; line-height:1.9; margin-bottom:2rem;">{{ $product->description }}</p>

            <div class="mb-3">
                <small style="color:#9e8e7e; font-size:0.85rem;">
                    @if($product->stock > 10)
                        <span style="color:#2d7a4f;">✓ In Stock</span>
                    @elseif($product->stock > 0)
                        <span style="color:#c4a35a;">⚠ Only {{ $product->stock }} left</span>
                    @else
                        <span style="color:#c9a0a0;">✗ Out of Stock</span>
                    @endif
                </small>
            </div>

            @if($product->stock > 0)
                @auth
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-3 align-items-center">
                        @csrf
                        <div style="width:90px;">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="form-control text-center" style="border-color:#f0e8dc;">
                        </div>
                        <button type="submit" class="btn btn-primary px-4">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4">Login to Add to Cart</a>
                @endauth
            @else
                <button class="btn btn-secondary" disabled>Out of Stock</button>
            @endif

            <div class="mt-4 pt-3" style="border-top:1px solid #f0e8dc;">
                <p style="color:#9e8e7e; font-size:0.85rem; margin:0;">
                    🎀 Perfect for <strong>{{ $product->occasion->name }}</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
            &larr; Back to All Accessories
        </a>
    </div>
</div>

@endsection
