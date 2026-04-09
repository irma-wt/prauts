<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twinkle Charms – Toko Perhiasan Lucu</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #FDF8F2;
            --cream-dark: #F5EDE0;
            --blush: #E8C9B0;
            --rose: #D4A0A0;
            --rose-dark: #B87878;
            --gold: #C9A96E;
            --text: #5C4A3A;
            --text-light: #9E8A78;
            --white: #FFFDF9;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); }

        .hero {
            background: linear-gradient(135deg, var(--cream-dark) 0%, var(--white) 50%, #FDF0EC 100%);
            padding: 60px 24px 48px;
            text-align: center;
            border-bottom: 1px solid rgba(232,201,176,0.4);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '🎀';
            position: absolute;
            font-size: 200px;
            opacity: 0.04;
            top: -40px;
            left: -40px;
            transform: rotate(-20deg);
        }
        .hero::after {
            content: '✨';
            position: absolute;
            font-size: 160px;
            opacity: 0.05;
            bottom: -30px;
            right: -20px;
        }
        .hero-badge {
            display: inline-block;
            background: var(--blush);
            color: var(--text);
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 20px;
            margin-bottom: 16px;
        }
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px, 5vw, 48px);
            color: var(--text);
            margin-bottom: 10px;
            line-height: 1.2;
        }
        .hero p { color: var(--text-light); font-size: 15px; max-width: 400px; margin: 0 auto; }

        .section { max-width: 1200px; margin: 0 auto; padding: 40px 24px; }

        /* Flash messages */
        .alert-success {
            background: linear-gradient(135deg, #F0FAF4, #E8F5EC);
            border: 1px solid #A8D5B5;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 14px;
            color: #2E7D52;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Filter bar */
        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 32px;
            padding: 16px 20px;
            background: var(--white);
            border-radius: 16px;
            border: 1px solid rgba(232,201,176,0.4);
        }
        .filter-bar form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; width: 100%; }
        .filter-input {
            flex: 1;
            min-width: 180px;
            padding: 9px 14px;
            border: 1.5px solid var(--blush);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--text);
            background: var(--cream);
            outline: none;
        }
        .filter-input:focus { border-color: var(--rose); }
        .filter-select {
            padding: 9px 14px;
            border: 1.5px solid var(--blush);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--text);
            background: var(--cream);
            outline: none;
            cursor: pointer;
        }
        .btn-filter {
            padding: 9px 18px;
            background: var(--rose);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-filter:hover { background: var(--rose-dark); }
        .btn-reset {
            padding: 9px 14px;
            background: transparent;
            color: var(--text-light);
            border: 1.5px solid var(--blush);
            border-radius: 10px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-reset:hover { border-color: var(--rose); color: var(--rose-dark); }

        /* Section heading */
        .section-head {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 24px;
        }
        .section-head h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--text);
        }
        .section-head span {
            font-size: 12px;
            color: var(--text-light);
            background: var(--cream-dark);
            padding: 3px 10px;
            border-radius: 20px;
        }

        /* Products grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(232,201,176,0.3);
            box-shadow: 0 2px 12px rgba(180,130,100,0.06);
            transition: all 0.25s;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(180,130,100,0.14);
            border-color: var(--blush);
        }
        .product-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: var(--cream-dark);
        }
        .product-img-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--cream-dark), #F0E8E0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }
        .product-body { padding: 16px; }
        .product-name {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            color: var(--text);
            margin-bottom: 6px;
            line-height: 1.3;
        }
        .product-cats {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-bottom: 10px;
        }
        .cat-tag {
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
            background: var(--cream-dark);
            color: var(--text-light);
            letter-spacing: 0.5px;
        }
        .product-price {
            font-size: 16px;
            font-weight: 600;
            color: var(--rose-dark);
            margin-bottom: 12px;
        }
        .product-stock {
            font-size: 11px;
            color: var(--text-light);
            margin-bottom: 12px;
        }
        .btn-cart {
            width: 100%;
            padding: 10px;
            background: linear-gradient(135deg, var(--blush), var(--rose));
            color: var(--text);
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-cart:hover { background: linear-gradient(135deg, var(--rose), var(--rose-dark)); color: white; }
        .btn-cart:disabled { opacity: 0.5; cursor: not-allowed; }

        .empty-state {
            text-align: center;
            padding: 60px 24px;
            color: var(--text-light);
        }
        .empty-state .emoji { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 15px; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="hero">
        <div class="hero-badge">✨ Koleksi Terbaru</div>
        <h1>Twinkle Charms</h1>
        <p>Perhiasan lucu & cantik untuk melengkapi hari-harimu 🎀</p>
    </div>

    <div class="section">
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- Filter Bar -->
        <div class="filter-bar">
            <form method="GET" action="{{ route('landing') }}">
                <input
                    class="filter-input"
                    type="text"
                    name="search"
                    placeholder="🔍 Cari produk..."
                    value="{{ request('search') }}"
                >
                <select class="filter-select" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-filter">Filter 🌸</button>
                <a href="{{ route('landing') }}" class="btn-reset">Reset</a>
            </form>
        </div>

        <!-- Products -->
        <div class="section-head">
            <h2>Produk Kami</h2>
            <span>{{ $products->count() }} item</span>
        </div>

        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        @if($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-img"
                            >
                        @else
                            <div class="product-img-placeholder">🎀</div>
                        @endif
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-cats">
                                @foreach($product->categories as $cat)
                                    <span class="cat-tag">{{ $cat->name }}</span>
                                @endforeach
                            </div>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <div class="product-stock">Stok: {{ $product->stock }}</div>
                            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="btn-cart"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}
                                >
                                    {{ $product->stock > 0 ? '🛒 Tambah ke Keranjang' : '😢 Stok Habis' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="emoji">🎀</div>
                <p>Belum ada produk yang ditemukan.</p>
            </div>
        @endif
    </div>
</body>
</html>
