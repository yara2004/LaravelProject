@extends('layouts.app')
@section('content')

<div class="admin-layout">
    @include('admin.partials.sidebar')

    <div class="admin-content">
        <div class="mb-4">
            <a href="{{ route('admin.orders.index') }}" style="color:#9e8e7e; font-size:0.85rem; text-decoration:none;">&larr; Back to Orders</a>
            <h2 class="serif mt-2 mb-0" style="color:#3b2f2f;">Order #{{ $order->id }}</h2>
            <p style="color:#9e8e7e; font-size:0.85rem; margin:0;">{{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>

        <div class="row g-4">
            {{-- Left column --}}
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
                                    <th style="padding:0.8rem;">Unit Price</th>
                                    <th style="padding:0.8rem;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td style="padding:0.8rem 1.2rem; vertical-align:middle; color:#3b2f2f; font-weight:500; font-size:0.9rem;">
                                        {{ $item->product->name ?? 'Product deleted' }}
                                    </td>
                                    <td style="padding:0.8rem; vertical-align:middle; color:#6b5b5b;">{{ $item->quantity }}</td>
                                    <td style="padding:0.8rem; vertical-align:middle; color:#6b5b5b;">${{ number_format($item->price, 2) }}</td>
                                    <td style="padding:0.8rem; vertical-align:middle; font-weight:600; color:#c4a35a;">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="padding:0.8rem 1.2rem; text-align:right; font-weight:700; color:#3b2f2f; border-top:2px solid #f0e8dc;">Order Total</td>
                                    <td style="padding:0.8rem; font-weight:700; color:#c4a35a; font-size:1.1rem; border-top:2px solid #f0e8dc;">${{ number_format($order->total_price, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Order Notes --}}
                @if($order->order_notes)
                <div class="card mb-4" style="border-left:4px solid #c9a0a0;">
                    <div class="card-body p-3">
                        <h6 class="serif mb-2" style="color:#3b2f2f;">Order Notes</h6>
                        <p style="color:#6b5b5b; font-size:0.9rem; margin:0; line-height:1.8; font-style:italic;">
                            "{{ $order->order_notes }}"
                        </p>
                    </div>
                </div>
                @endif

                {{-- Customer Info --}}
                <div class="card">
                    <div class="card-body p-3">
                        <h6 class="serif mb-3" style="color:#3b2f2f;">Customer Information</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <p style="font-size:0.85rem; color:#9e8e7e; margin-bottom:2px;">Name</p>
                                <p style="font-size:0.88rem; color:#3b2f2f; font-weight:500; margin:0;">{{ $order->customer_name }}</p>
                            </div>
                            <div class="col-6">
                                <p style="font-size:0.85rem; color:#9e8e7e; margin-bottom:2px;">Email</p>
                                <p style="font-size:0.88rem; color:#3b2f2f; margin:0;">{{ $order->customer_email }}</p>
                            </div>
                            <div class="col-6 mt-2">
                                <p style="font-size:0.85rem; color:#9e8e7e; margin-bottom:2px;">Phone</p>
                                <p style="font-size:0.88rem; color:#3b2f2f; margin:0;">{{ $order->customer_phone }}</p>
                            </div>
                            <div class="col-6 mt-2">
                                <p style="font-size:0.85rem; color:#9e8e7e; margin-bottom:2px;">Account</p>
                                <p style="font-size:0.88rem; color:#3b2f2f; margin:0;">{{ $order->user->email }}</p>
                            </div>
                            <div class="col-12 mt-2">
                                <p style="font-size:0.85rem; color:#9e8e7e; margin-bottom:2px;">Delivery Address</p>
                                <p style="font-size:0.88rem; color:#3b2f2f; margin:0;">{{ $order->customer_address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right column - Status --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body p-3">
                        <h6 class="serif mb-3" style="color:#3b2f2f;">Order Status</h6>

                        <div class="mb-3">
                            <span class="badge badge-{{ $order->status }} px-3 py-2" style="font-size:0.9rem; border-radius:4px; font-weight:600;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label" style="font-size:0.85rem;">Update Status</label>
                                <select name="status" class="form-select" style="font-size:0.88rem;">
                                    <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" style="font-size:0.88rem;">
                                Update Status
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
