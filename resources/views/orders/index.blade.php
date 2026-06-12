@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="serif mb-1">My Orders</h1>
        <p class="mb-0">Track your accessory orders</p>
    </div>
</div>

<div class="container mb-5">
    @if($orders->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:3.5rem; margin-bottom:1.5rem;">📦</div>
        <h4 class="serif" style="color:#3b2f2f;">No orders yet</h4>
        <p style="color:#9e8e7e;">Browse our accessories and place your first order.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Shop Accessories</a>
    </div>
    @else
    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="padding:1rem 1.2rem;">Order #</th>
                        <th style="padding:1rem;">Date</th>
                        <th style="padding:1rem;">Items</th>
                        <th style="padding:1rem;">Total</th>
                        <th style="padding:1rem;">Status</th>
                        <th style="padding:1rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td style="padding:1rem 1.2rem; vertical-align:middle; font-weight:600; color:#3b2f2f;">
                            #{{ $order->id }}
                        </td>
                        <td style="padding:1rem; vertical-align:middle; color:#6b5b5b; font-size:0.88rem;">
                            {{ $order->created_at->format('d M Y') }}
                        </td>
                        <td style="padding:1rem; vertical-align:middle; color:#6b5b5b; font-size:0.88rem;">
                            {{ $order->orderItems->sum('quantity') }} items
                        </td>
                        <td style="padding:1rem; vertical-align:middle; color:#c4a35a; font-weight:600;">
                            ${{ number_format($order->total_price, 2) }}
                        </td>
                        <td style="padding:1rem; vertical-align:middle;">
                            <span class="badge badge-{{ $order->status }} px-2 py-1" style="font-size:0.78rem; border-radius:4px; font-weight:600;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td style="padding:1rem; vertical-align:middle;">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="font-size:0.78rem;">
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@endsection
