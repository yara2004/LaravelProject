<div class="admin-sidebar" style="min-width:200px;">
    <div style="padding:0 1.5rem 1.2rem; border-bottom:1px solid #f0e8dc; margin-bottom:0.5rem;">
        <div style="font-family:'Playfair Display',serif; color:#3b2f2f; font-weight:700; font-size:0.95rem;">Admin Panel</div>
        <div style="color:#9e8e7e; font-size:0.75rem;">Ayn Accessories</div>
    </div>
    <nav class="nav flex-column">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}"
           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            Products
        </a>
        <a href="{{ route('admin.orders.index') }}"
           class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            Orders
        </a>
        <hr style="border-color:#f0e8dc; margin:0.5rem 1rem;">
        <a href="{{ route('home') }}" class="nav-link" style="font-size:0.82rem; color:#9e8e7e !important;">
            View Store
        </a>
        <form action="{{ route('logout') }}" method="POST" class="px-3 mt-1">
            @csrf
            <button type="submit" class="btn btn-link p-0 nav-link" style="font-size:0.82rem; color:#c9a0a0 !important; text-align:left;">
                Logout
            </button>
        </form>
    </nav>
</div>
