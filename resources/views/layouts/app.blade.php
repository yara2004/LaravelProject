<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Ayn Accessories' }} — Details for every occasion.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream:       #faf6f1;
            --beige:       #f0e8dc;
            --dusty-rose:  #c9a0a0;
            --soft-gold:   #c4a35a;
            --taupe:       #9e8e7e;
            --dark-brown:  #3b2f2f;
            --charcoal:    #333333;
            --white:       #ffffff;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        h1, h2, h3, h4, .serif { font-family: 'Playfair Display', serif; }
        main { flex: 1; }

        /* Navbar */
        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--beige);
            padding: 1rem 0;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--dark-brown) !important;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .navbar-brand span { color: var(--soft-gold); }
        .nav-link {
            color: var(--charcoal) !important;
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
            padding: 0.4rem 0.8rem !important;
            transition: color 0.2s;
        }
        .nav-link:hover { color: var(--dusty-rose) !important; }
        .nav-link.active { color: var(--dusty-rose) !important; }
        .cart-badge {
            background: var(--dusty-rose);
            color: white;
            border-radius: 50%;
            font-size: 0.7rem;
            padding: 2px 6px;
            margin-left: 2px;
        }

        /* Buttons */
        .btn-primary {
            background: var(--dark-brown);
            border-color: var(--dark-brown);
            color: white;
            font-weight: 500;
            letter-spacing: 0.3px;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background: var(--charcoal);
            border-color: var(--charcoal);
        }
        .btn-outline-primary {
            border-color: var(--dark-brown);
            color: var(--dark-brown);
            font-weight: 500;
        }
        .btn-outline-primary:hover {
            background: var(--dark-brown);
            color: white;
        }
        .btn-gold {
            background: var(--soft-gold);
            border-color: var(--soft-gold);
            color: white;
            font-weight: 500;
            border-radius: 4px;
        }
        .btn-gold:hover { background: #b8943d; border-color: #b8943d; color: white; }
        .btn-rose {
            background: var(--dusty-rose);
            border-color: var(--dusty-rose);
            color: white;
            font-weight: 500;
        }
        .btn-rose:hover { background: #b88a8a; border-color: #b88a8a; color: white; }

        /* Cards */
        .card {
            border: 1px solid var(--beige);
            border-radius: 8px;
            background: white;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .card:hover { box-shadow: 0 4px 20px rgba(59,47,47,0.08); transform: translateY(-2px); }
        .card-img-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--beige) 0%, var(--cream) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--taupe);
            font-size: 2rem;
            border-radius: 8px 8px 0 0;
        }
        .card-img-placeholder.large { height: 320px; font-size: 4rem; }
        .badge-occasion {
            background: var(--beige);
            color: var(--dark-brown);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .price { color: var(--soft-gold); font-weight: 600; font-size: 1.1rem; }

        /* Status badges */
        .badge-pending    { background: #fef3cd; color: #856404; }
        .badge-processing { background: #cfe2ff; color: #084298; }
        .badge-completed  { background: #d1e7dd; color: #0a3622; }
        .badge-cancelled  { background: #f8d7da; color: #842029; }

        /* Page header */
        .page-header {
            background: white;
            border-bottom: 1px solid var(--beige);
            padding: 2.5rem 0 1.5rem;
            margin-bottom: 2rem;
        }
        .page-header h1 { color: var(--dark-brown); }
        .page-header p { color: var(--taupe); }

        /* Section */
        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-brown);
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
        }
        .section-divider {
            width: 50px;
            height: 2px;
            background: var(--soft-gold);
            margin: 0.8rem auto 2rem;
        }

        /* Tables */
        .table thead th {
            background: var(--beige);
            color: var(--dark-brown);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: none;
        }
        .table tbody tr:hover { background: var(--cream); }

        /* Forms */
        .form-control, .form-select {
            border-color: var(--beige);
            border-radius: 4px;
            padding: 0.6rem 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--dusty-rose);
            box-shadow: 0 0 0 0.2rem rgba(201,160,160,0.15);
        }
        .form-label { font-weight: 500; color: var(--dark-brown); font-size: 0.9rem; }

        /* Alerts */
        .alert-success { background: #f0f7f4; border-color: #c3e6cb; color: #155724; }
        .alert-danger  { background: #fdf3f3; border-color: #f5c6cb; color: #721c24; }

        /* Footer */
        footer {
            background: var(--dark-brown);
            color: var(--beige);
            padding: 2rem 0;
            margin-top: auto;
        }
        footer a { color: var(--dusty-rose); text-decoration: none; }
        footer .brand { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: white; }
        footer small { color: var(--taupe); font-size: 0.8rem; }

        /* Admin sidebar */
        .admin-sidebar {
            background: white;
            border-right: 1px solid var(--beige);
            min-height: calc(100vh - 70px);
            padding: 1.5rem 0;
        }
        .admin-sidebar .nav-link {
            padding: 0.7rem 1.5rem !important;
            border-radius: 0;
            border-left: 3px solid transparent;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            border-left-color: var(--dusty-rose);
            background: var(--cream);
            color: var(--dark-brown) !important;
        }
        .admin-layout { display: flex; }
        .admin-content { flex: 1; padding: 2rem; }
        .admin-stat-card {
            border-left: 4px solid var(--soft-gold);
            background: white;
            border-radius: 6px;
            padding: 1.2rem 1.5rem;
        }
        .admin-stat-card.rose  { border-left-color: var(--dusty-rose); }
        .admin-stat-card.taupe { border-left-color: var(--taupe); }
        .admin-stat-card.brown { border-left-color: var(--dark-brown); }
        .admin-stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-brown);
            font-family: 'Playfair Display', serif;
        }
        .admin-stat-card .stat-label {
            color: var(--taupe);
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Ayn<span> Accessories</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Products</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Orders</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Accessories</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                Cart
                                @php $cartCount = auth()->user()->cartItems()->count(); @endphp
                                @if($cartCount > 0)
                                    <span class="cart-badge">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">My Orders</a></li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link p-0" style="font-size:0.9rem;font-weight:500;">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Accessories</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary px-3 py-2 text-white ms-2" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-0 rounded-0 py-2 text-center" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 py-2 text-center" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<main>
    @yield('content')
</main>

<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="brand mb-1">Ayn Accessories</div>
                <small>Details for every occasion.</small>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <small>Graduation &bull; Engagement &bull; Eid &bull; Wedding &bull; University &bull; Gifts</small>
            </div>
        </div>
        <hr style="border-color:#5a4040; margin: 1.2rem 0 0.8rem;">
        <small style="color:#7a6060;">© {{ date('Y') }} Ayn Accessories. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
