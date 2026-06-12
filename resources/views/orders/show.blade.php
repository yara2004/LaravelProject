@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="serif mb-1">Order #{{ $order->id }}</h1>
        <p class="mb-0">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Items --}}
            <div class="card mb-4">
                <div class="card-body p-0">
                    <div style="padding:1rem 1.2rem; border-bottom:1px solid #f0e8dc;">
                        <h6 class="serif mb-0" style="color:#3b2f2f;">Items Ordered</h6>
                    </div>
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th style="padding:0.8rem 1.2rem;">Product</th>
                                <th style="padding:0.8rem;">Qty</th>
                                <th style="padding:0.8rem;">Price</th>
                                <th style="padding:0.8rem;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                            <tr>
                                <td style="padding:0.8rem 1.2rem; vertical-align:middle; color:#3b2f2f; font-size:0.9rem;">
                                    {{ $item->product->name ?? 'Product unavailable' }}
                                </td>
                                <td style="padding:0.8rem; vertical-align:middle; color:#6b5b5b;">{{ $item->quantity }}</td>
                                <td style="padding:0.8rem; vertical-align:middle; color:#6b5b5b;">${{ number_format($item->price, 2) }}</td>
                                <td style="padding:0.8rem; vertical-align:middle; font-weight:600; color:#c4a35a;">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="padding:0.8rem 1.2rem; text-align:right; font-weight:700; color:#3b2f2f; border-top:2px solid #f0e8dc;">Total</td>
                                <td style="padding:0.8rem; font-weight:700; color:#c4a35a; font-size:1.1rem; border-top:2px solid #f0e8dc;">
                                    ${{ number_format($order->total_price, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if($order->order_notes)
            <div class="card mb-4">
                <div class="card-body p-3">
                    <h6 class="serif mb-2" style="color:#3b2f2f;">Order Notes</h6>
                    <p style="color:#6b5b5b; font-size:0.9rem; margin:0; line-height:1.8;">{{ $order->order_notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            {{-- Status --}}
            <div class="card mb-3">
                <div class="card-body p-3">
                    <h6 class="serif mb-3" style="color:#3b2f2f;">Order Status</h6>
                    <span class="badge badge-{{ $order->status }} px-3 py-2" style="font-size:0.9rem; border-radius:4px; font-weight:600;">
                        {{ ucfirst($order->status) }}
                    </span>
                    <div class="mt-3">
                        @php
                            $statuses = ['pending','processing','completed'];
                            $currentIndex = array_search($order->status, $statuses);
                        @endphp
                        @foreach($statuses as $i => $s)
                        <div class="d-flex align-items-center mb-1" style="font-size:0.83rem;">
                            <div style="width:20px; height:20px; border-radius:50%; background:{{ $i <= $currentIndex ? '#c9a0a0' : '#f0e8dc' }}; color:{{ $i <= $currentIndex ? 'white' : '#9e8e7e' }}; display:flex; align-items:center; justify-content:center; margin-right:0.7rem; font-size:0.65rem; font-weight:700; flex-shrink:0;">
                                {{ $i <= $currentIndex ? '✓' : ($i+1) }}
                            </div>
                            <span style="color:{{ $i <= $currentIndex ? '#3b2f2f' : '#9e8e7e' }}; font-weight:{{ $i <= $currentIndex ? '600' : '400' }};">
                                {{ ucfirst($s) }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Delivery Info --}}
            <div class="card">
                <div class="card-body p-3">
                    <h6 class="serif mb-3" style="color:#3b2f2f;">Delivery Information</h6>
                    <p style="font-size:0.85rem; color:#6b5b5b; margin-bottom:0.3rem;"><strong>Name:</strong> {{ $order->customer_name }}</p>
                    <p style="font-size:0.85rem; color:#6b5b5b; margin-bottom:0.3rem;"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p style="font-size:0.85rem; color:#6b5b5b; margin-bottom:0.3rem;"><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                    <p style="font-size:0.85rem; color:#6b5b5b; margin-bottom:0;"><strong>Address:</strong> {{ $order->customer_address }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">&larr; Back to My Orders</a>
    </div>
</div>

@endsection
