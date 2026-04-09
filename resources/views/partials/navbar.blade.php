<nav class="navbar">
    <div class="nav-container">
        <a href="{{ route('landing') }}" class="nav-brand">
            <span class="brand-bow">🎀</span>
            <div>
                <div class="brand-name">TWINKLE CHARMS</div>
                <div class="brand-sub">by irma</div>
            </div>
        </a>
        <div class="nav-links">
            @auth
                <a href="{{ route('landing') }}" class="nav-link">🏠 Toko</a>
                <a href="{{ route('cart') }}" class="nav-link cart-link">
                    🛒 Keranjang
                    @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                    @if($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-link admin-link">⚙️ Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
<style>
.navbar {
    background: rgba(255,253,249,0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(232,201,176,0.5);
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 20px rgba(180,130,100,0.08);
}
.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.nav-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}
.brand-bow { font-size: 32px; }
.brand-name { font-family: 'Playfair Display', serif; font-size: 16px; color: #5C4A3A; letter-spacing: 2px; }
.brand-sub { font-size: 10px; color: #9E8A78; letter-spacing: 3px; text-transform: uppercase; }
.nav-links { display: flex; align-items: center; gap: 8px; }
.nav-link {
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: #5C4A3A;
    font-weight: 500;
    transition: all 0.2s;
    position: relative;
}
.nav-link:hover { background: #F5EDE0; }
.cart-link { background: #FDF0E8; }
.cart-badge {
    position: absolute;
    top: 2px; right: 8px;
    background: #D4A0A0;
    color: white;
    font-size: 10px;
    width: 16px; height: 16px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
}
.admin-link { background: #F0EAF8; color: #7B5EA7; }
.btn-logout {
    padding: 8px 16px;
    border-radius: 20px;
    border: 1.5px solid #E8C9B0;
    background: transparent;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: #9E8A78;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-logout:hover { background: #FFF0F0; border-color: #D4A0A0; color: #B87878; }
</style>
