@extends('layouts.app')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="serif mb-1">Accessories</h1>
        <p class="mb-0">Elegant pieces for every special moment</p>
    </div>
</div>

<div class="container mb-5">
    {{-- Occasion Filter --}}
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="{{ route('products.index') }}"
               class="btn btn-sm {{ !$selectedOccasion ? 'btn-primary' : 'btn-outline-primary' }}">
                All
            </a>
            @foreach($occasions as $occ)
            <a href="{{ route('products.index', ['occasion' => $occ->slug]) }}"
               class="btn btn-sm {{ ($selectedOccasion && $selectedOccasion->id === $occ->id) ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $occ->name }}
            </a>
            @endforeach
        </div>
    </div>

    @if($selectedOccasion)
    <p class="text-muted mb-3" style="font-size:0.9rem;">
        Showing {{ $products->count() }} {{ Str::plural('result', $products->count()) }} for
        <strong>{{ $selectedOccasion->name }}</strong>
    </p>
    @endif

    @if($products->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:3rem; margin-bottom:1rem;">🔍</div>
        <h5 class="serif" style="color:#3b2f2f;">No accessories found</h5>
        <p style="color:#9e8e7e;">Try selecting a different occasion.</p>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">View All</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100">
                <div class="card-img-placeholder" style="height:180px;">
                    @php
                        $icons = ['💍','🎀','✨','🤍','🎓','🌸','💎','🎁','🪩','🌺'];
                        echo $icons[$loop->index % count($icons)];
                    @endphp
                </div>
                <div class="card-body d-flex flex-column p-3">
                    <div class="mb-1">
                        <span class="badge-occasion">{{ $product->occasion->name }}</span>
                    </div>
                    <h6 class="serif mt-2 mb-1" style="color:#3b2f2f; font-size:0.95rem;">{{ $product->name }}</h6>
                    <p class="text-muted mb-2" style="font-size:0.8rem; line-height:1.5;">
                        {{ Str::limit($product->description, 60) }}
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="price">${{ number_format($product->price, 2) }}</span>
                            <small style="color:#9e8e7e; font-size:0.75rem;">
                                @if($product->stock > 0) In stock @else Out of stock @endif
                            </small>
                        </div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm w-100" style="font-size:0.82rem;">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@endsection
