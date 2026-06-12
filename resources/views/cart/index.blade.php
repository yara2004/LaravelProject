@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="serif mb-1">Your Cart</h1>
        <p class="mb-0">Review your selected accessories</p>
    </div>
</div>

<div class="container mb-5">
    @if($cartItems->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:3.5rem; margin-bottom:1.5rem;">🛍️</div>
        <h4 class="serif" style="color:#3b2f2f;">Your cart is empty</h4>
        <p style="color:#9e8e7e;">Browse our accessories and add something beautiful.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Shop Accessories</a>
    </div>
    @else
    <div class="row g-4">
        {{-- Cart Items --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th style="padding:1rem 1.2rem;">Product</th>
                                <th style="padding:1rem;">Price</th>
                                <th style="padding:1rem;">Quantity</th>
                                <th style="padding:1rem;">Subtotal</th>
                                <th style="padding:1rem;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td style="padding:1rem 1.2rem; vertical-align:middle;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width:50px; height:50px; background:#f0e8dc; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0;">
                                            @php
                                                $icons = ['💍','🎀','✨','🤍','🎓','🌸','💎','🎁','🪩','🌺'];
                                                echo $icons[$item->product->id % count($icons)];
                                            @endphp
                                        </div>
                                        <div>
                                            <div style="font-weight:600; color:#3b2f2f; font-size:0.9rem;">{{ $item->product->name }}</div>
                                            <small style="color:#9e8e7e;">{{ $item->product->occasion->name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding:1rem; vertical-align:middle; color:#c4a35a; font-weight:600;">
                                    ${{ number_format($item->product->price, 2) }}
                                </td>
                                <td style="padding:1rem; vertical-align:middle;">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex align-items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                               class="form-control" style="width:70px; font-size:0.85rem;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary" style="font-size:0.75rem; padding:0.3rem 0.6rem;">Update</button>
                                    </form>
                                </td>
                                <td style="padding:1rem; vertical-align:middle; font-weight:600; color:#3b2f2f;">
                                    ${{ number_format($item->product->price * $item->quantity, 2) }}
                                </td>
                                <td style="padding:1rem; vertical-align:middle;">
                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="color:#c9a0a0; font-size:0.8rem; padding:0.3rem 0.6rem;" onclick="return confirm('Remove this item?')">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">
                    &larr; Continue Shopping
                </a>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="serif mb-3" style="color:#3b2f2f;">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem; color:#6b5b5b;">
                        <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem; color:#6b5b5b;">
                        <span>Shipping</span>
                        <span style="color:#2d7a4f; font-weight:500;">Free</span>
                    </div>
                    <hr style="border-color:#f0e8dc;">
                    <div class="d-flex justify-content-between mb-4" style="font-weight:700; color:#3b2f2f;">
                        <span class="serif">Total</span>
                        <span style="font-size:1.2rem; color:#c4a35a;">${{ number_format($total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-2">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
