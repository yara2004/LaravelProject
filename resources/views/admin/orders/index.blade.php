@extends('layouts.app')
@section('content')

<div class="admin-layout">
    @include('admin.partials.sidebar')

    <div class="admin-content">
        <div class="mb-4">
            <h2 class="serif mb-1" style="color:#3b2f2f;">All Orders</h2>
            <p style="color:#9e8e7e; font-size:0.9rem; margin:0;">{{ $orders->count() }} total orders</p>
        </div>

        <div class="card">
            <div class="card-body p-0">
                @if($orders->isEmpty())
                <div class="text-center py-5" style="color:#9e8e7e;">No orders yet.</div>
                @else
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="padding:1rem 1.2rem;">Order #</th>
                            <th style="padding:1rem;">Customer</th>
                            <th style="padding:1rem;">Phone</th>
                            <th style="padding:1rem;">Total</th>
                            <th style="padding:1rem;">Status</th>
                            <th style="padding:1rem;">Date</th>
                            <th style="padding:1rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td style="padding:1rem 1.2rem; vertical-align:middle; font-weight:700; color:#3b2f2f;">#{{ $order->id }}</td>
                            <td style="padding:1rem; vertical-align:middle;">
                                <div style="font-weight:600; color:#3b2f2f; font-size:0.88rem;">{{ $order->customer_name }}</div>
                                <small style="color:#9e8e7e;">{{ $order->customer_email }}</small>
                            </td>
                            <td style="padding:1rem; vertical-align:middle; color:#6b5b5b; font-size:0.85rem;">{{ $order->customer_phone }}</td>
                            <td style="padding:1rem; vertical-align:middle; color:#c4a35a; font-weight:600;">${{ number_format($order->total_price, 2) }}</td>
                            <td style="padding:1rem; vertical-align:middle;">
                                <span class="badge badge-{{ $order->status }} px-2 py-1" style="font-size:0.75rem; border-radius:4px;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td style="padding:1rem; vertical-align:middle; color:#9e8e7e; font-size:0.82rem;">{{ $order->created_at->format('d M Y') }}</td>
                            <td style="padding:1rem; vertical-align:middle;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="font-size:0.75rem;">View</a>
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
