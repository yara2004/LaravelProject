@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="serif mb-1">Checkout</h1>
        <p class="mb-0">Complete your order</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        {{-- Checkout Form --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="serif mb-4" style="color:#3b2f2f;">Delivery Information</h5>

                    @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0" style="font-size:0.9rem;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Full Name <span style="color:#c9a0a0;">*</span></label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address <span style="color:#c9a0a0;">*</span></label>
                            <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', auth()->user()->email) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number <span style="color:#c9a0a0;">*</span></label>
                            <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="+966 5XX XXX XXXX" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Delivery Address <span style="color:#c9a0a0;">*</span></label>
                            <textarea name="customer_address" class="form-control" rows="3" required placeholder="City, District, Street...">{{ old('customer_address') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Order Notes <span style="color:#9e8e7e; font-weight:400;">(optional)</span></label>
                            <textarea name="order_notes" class="form-control" rows="3" placeholder="e.g. This is a gift for my sister's graduation. Please wrap it nicely. Preferred delivery after 5 PM.">{{ old('order_notes') }}</textarea>
                            <small style="color:#9e8e7e; font-size:0.8rem;">You can mention the occasion, gift notes, preferred delivery time, or any special request.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:1rem;">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-body p-4">
                    <h5 class="serif mb-3" style="color:#3b2f2f;">Your Order</h5>
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom:1px solid #f0e8dc; font-size:0.88rem;">
                        <div>
                            <div style="color:#3b2f2f; font-weight:500;">{{ $item->product->name }}</div>
                            <small style="color:#9e8e7e;">Qty: {{ $item->quantity }}</small>
                        </div>
                        <span style="color:#c4a35a; font-weight:600;">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                    </div>
                    @endforeach
                    <div class="d-flex justify-content-between mt-3" style="font-weight:700; color:#3b2f2f;">
                        <span class="serif">Total</span>
                        <span style="font-size:1.2rem; color:#c4a35a;">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-3">
                    <p style="color:#9e8e7e; font-size:0.82rem; margin:0; line-height:1.7;">
                        🎀 <strong>No payment required now.</strong><br>
                        We will contact you after receiving your order to arrange delivery and payment.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
