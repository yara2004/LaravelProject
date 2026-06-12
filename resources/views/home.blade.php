@extends('layouts.app')
@section('content')

{{-- Hero --}}
<section style="background: linear-gradient(135deg, #faf6f1 0%, #f0e8dc 100%); padding: 5rem 0 4rem;">
    <div class="container text-center">
        <p style="color:#c9a0a0; font-size:0.85rem; letter-spacing:3px; text-transform:uppercase; font-weight:600; margin-bottom:1rem;">
            Women's Accessories
        </p>
        <h1 class="serif mb-3" style="font-size:3.2rem; color:#3b2f2f; line-height:1.2;">
            Ayn Accessories
        </h1>
        <p style="color:#9e8e7e; font-size:1.15rem; margin-bottom:1rem; font-style:italic;">
            Details for every occasion.
        </p>
        <p style="color:#6b5b5b; max-width:550px; margin:0 auto 2rem; line-height:1.8;">
            Discover elegant accessories designed for graduation, engagement, Eid, weddings,
            university events, and meaningful gifts.
        </p>
        <a href="{{ route('products.index') }}" class="btn btn-primary px-5 py-3" style="font-size:1rem; letter-spacing:0.5px;">
            Shop Accessories
        </a>
    </div>
</section>

{{-- Occasions --}}
<section style="padding: 4rem 0; background: white;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Shop by Occasion</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-3 justify-content-center">
            @php
                $icons = [
                    'graduation'     => '🎓',
                    'engagement'     => '💍',
                    'eid'            => '✨',
                    'wedding-guest'  => '🤍',
                    'university-style' => '🎀',
                    'gifts'          => '🎁',
                ];
            @endphp
            @foreach($occasions as $occasion)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('products.index', ['occasion' => $occasion->slug]) }}" class="text-decoration-none">
                    <div class="card text-center p-3 h-100" style="border-color:#f0e8dc;">
                        <div style="font-size:2rem; margin-bottom:0.5rem;">
                            {{ $icons[$occasion->slug] ?? '✦' }}
                        </div>
                        <div style="color:#3b2f2f; font-weight:600; font-size:0.85rem;">{{ $occasion->name }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured Products --}}
<section style="padding: 4rem 0; background: #faf6f1;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Featured Accessories</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4">
            @foreach($featured as $product)
            <div class="col-sm-6 col-md-4 col-lg-4">
                <div class="card h-100">
                    <div class="card-img-placeholder">
                        @php
                            $icons = ['💍','🎀','✨','🤍','🎓','🌸','💎','🎁'];
                            echo $icons[$loop->index % count($icons)];
                        @endphp
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="mb-2">
                            <span class="badge-occasion">{{ $product->occasion->name }}</span>
                        </div>
                        <h6 class="serif mb-1" style="color:#3b2f2f; font-size:0.95rem;">{{ $product->name }}</h6>
                        <p class="text-muted mb-2" style="font-size:0.82rem; line-height:1.5;">
                            {{ Str::limit($product->description, 65) }}
                        </p>
                        <div class="mt-auto d-flex align-items-center justify-content-between">
                            <span class="price">${{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm" style="font-size:0.8rem;">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary px-4">
                View All Accessories
            </a>
        </div>
    </div>
</section>

{{-- How it works --}}
<section style="padding: 4rem 0; background: white;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">How It Works</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4 justify-content-center text-center">
            @php
                $steps = [
                    ['num'=>'01', 'icon'=>'✨', 'title'=>'Choose your occasion', 'desc'=>'Browse our curated collection organized by your special moment.'],
                    ['num'=>'02', 'icon'=>'🎀', 'title'=>'Pick your accessory',  'desc'=>'Select the elegant piece that speaks to your style and occasion.'],
                    ['num'=>'03', 'icon'=>'🛍️', 'title'=>'Place your order',     'desc'=>'Checkout easily and we will prepare your order with care.'],
                ];
            @endphp
            @foreach($steps as $step)
            <div class="col-md-4">
                <div style="background:#faf6f1; border-radius:8px; padding:2rem 1.5rem;">
                    <div style="font-size:2rem; margin-bottom:0.8rem;">{{ $step['icon'] }}</div>
                    <div style="color:#c4a35a; font-size:0.8rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:0.5rem;">Step {{ $step['num'] }}</div>
                    <h5 class="serif" style="color:#3b2f2f; margin-bottom:0.5rem;">{{ $step['title'] }}</h5>
                    <p style="color:#9e8e7e; font-size:0.9rem; margin:0;">{{ $step['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
