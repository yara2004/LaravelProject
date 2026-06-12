@extends('layouts.app')
@section('content')

<div class="admin-layout">
    @include('admin.partials.sidebar')

    <div class="admin-content">
        <h2 class="serif mb-1" style="color:#3b2f2f;">Dashboard</h2>
        <p style="color:#9e8e7e; font-size:0.9rem; margin-bottom:2rem;">Welcome back, {{ auth()->user()->name }}</p>

        {{-- Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="admin-stat-card">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value">{{ $totalOrders }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="admin-stat-card rose">
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-value" style="font-size:1.6rem;">${{ number_format($totalRevenue, 0) }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="admin-stat-card taupe">
                    <div class="stat-label">Products</div>
                    <div class="stat-value">{{ $totalProducts }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="admin-stat-card brown">
                    <div class="stat-label">Customers</div>
                    <div class="stat-value">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="card">
            <div class="card-body p-0">
                <div style="padding:1rem 1.2rem; border-bottom:1px solid #f0e8dc; display:flex; justify-content:space-between; align-items:center;">
                    <h6 class="serif mb-0" style="color:#3b2f2f;">Recent Orders</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary" style="font-size:0.78rem;">View All</a>
                </div>
                @if($recentOrders->isEmpty())
                <div class="text-center py-4" style="color:#9e8e7e; font-size:0.9rem;">No orders yet.</div>
                @else
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="padding:0.8rem 1.2rem;">Order #</th>
                            <th style="padding:0.8rem;">Customer</th>
                            <th style="padding:0.8rem;">Total</th>
                            <th style="padding:0.8rem;">Status</th>
                            <th style="padding:0.8rem;">Date</th>
                            <th style="padding:0.8rem;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td style="padding:0.8rem 1.2rem; vertical-align:middle; font-weight:600; color:#3b2f2f;">#{{ $order->id }}</td>
                            <td style="padding:0.8rem; vertical-align:middle; font-size:0.88rem; color:#6b5b5b;">{{ $order->customer_name }}</td>
                            <td style="padding:0.8rem; vertical-align:middle; color:#c4a35a; font-weight:600;">${{ number_format($order->total_price, 2) }}</td>
                            <td style="padding:0.8rem; vertical-align:middle;">
                                <span class="badge badge-{{ $order->status }} px-2 py-1" style="font-size:0.75rem; border-radius:4px;">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td style="padding:0.8rem; vertical-align:middle; color:#9e8e7e; font-size:0.82rem;">{{ $order->created_at->format('d M Y') }}</td>
                            <td style="padding:0.8rem; vertical-align:middle;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="font-size:0.75rem; padding:0.25rem 0.6rem;">View</a>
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
