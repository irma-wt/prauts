<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang – Twinkle Charms</title>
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
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); min-height: 100vh; }

        .page-header {
            background: linear-gradient(135deg, #FDF0EC, var(--cream-dark));
            padding: 36px 24px;
            border-bottom: 1px solid rgba(232,201,176,0.4);
        }
        .page-header-inner { max-width: 900px; margin: 0 auto; }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--text); }
        .page-header p { color: var(--text-light); font-size: 14px; margin-top: 4px; }

        .content { max-width: 900px; margin: 0 auto; padding: 36px 24px; }

        .alert-success {
            background: #F0FAF4;
            border: 1px solid #A8D5B5;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #2E7D52;
            margin-bottom: 24px;
        }

        /* Cart layout */
        .cart-layout { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
        @media(max-width: 700px) { .cart-layout { grid-template-columns: 1fr; } }

        /* Cart items */
        .cart-items-card {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid rgba(232,201,176,0.35);
            box-shadow: 0 2px 16px rgba(180,130,100,0.07);
            overflow: hidden;
        }
        .cart-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid rgba(232,201,176,0.3);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            color: var(--text);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 22px;
            border-bottom: 1px solid rgba(232,201,176,0.2);
            transition: background 0.2s;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item:hover { background: rgba(253,248,242,0.6); }

        .item-img {
            width: 72px;
            height: 72px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .item-img-placeholder {
            width: 72px;
            height: 72px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--cream-dark), #F0E8E0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }
        .item-info { flex: 1; min-width: 0; }
        .item-name {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            color: var(--text);
            margin-bottom: 4px;
        }
        .item-price {
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 6px;
        }
        .item-qty {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--cream-dark);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
        }
        .item-subtotal {
            font-size: 15px;
            font-weight: 600;
            color: var(--rose-dark);
            text-align: right;
            flex-shrink: 0;
        }
        .btn-remove {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: var(--text-light);
            padding: 4px;
            border-radius: 6px;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .btn-remove:hover { color: #E05050; background: #FFF0F0; }

        /* Summary card */
        .summary-card {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid rgba(232,201,176,0.35);
            box-shadow: 0 2px 16px rgba(180,130,100,0.07);
            padding: 24px;
            position: sticky;
            top: 90px;
        }
        .summary-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--text);
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(232,201,176,0.4);
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
            color: var(--text-light);
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid rgba(232,201,176,0.4);
            font-size: 17px;
            font-weight: 600;
            color: var(--text);
        }
        .total-price { color: var(--rose-dark); }

        .btn-checkout {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--rose), var(--rose-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 18px;
            letter-spacing: 0.3px;
        }
        .btn-checkout:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(212,160,160,0.4);
        }
        .btn-continue {
            width: 100%;
            padding: 11px;
            background: transparent;
            color: var(--text-light);
            border: 1.5px solid var(--blush);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
            text-align: center;
            display: block;
            text-decoration: none;
        }
        .btn-continue:hover { border-color: var(--rose); color: var(--rose-dark); }

        .btn-clear {
            font-size: 12px;
            color: var(--text-light);
            background: none;
            border: none;
            cursor: pointer;
            text-decoration: underline;
            font-family: 'DM Sans', sans-serif;
            transition: color 0.2s;
        }
        .btn-clear:hover { color: #E05050; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 80px 24px;
        }
        .empty-bow { font-size: 64px; margin-bottom: 16px; display: block; }
        .empty-state h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--text);
            margin-bottom: 8px;
        }
        .empty-state p { color: var(--text-light); font-size: 14px; margin-bottom: 24px; }
        .btn-shop {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--blush), var(--rose));
            color: var(--text);
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-shop:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(212,160,160,0.3); }

        .items-count-badge {
            background: var(--cream-dark);
            color: var(--text-light);
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            font-family: 'DM Sans', sans-serif;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="page-header">
        <div class="page-header-inner">
            <h1>🛒 Keranjang Belanja</h1>
            <p>Produk pilihan kamu ada di sini ✨</p>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        @if(count($cart) > 0)
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items-card">
                    <div class="cart-card-header">
                        <span>Item Keranjang</span>
                        <span class="items-count-badge">{{ collect($cart)->sum('quantity') }} item</span>
                    </div>

                    @foreach($cart as $id => $item)
                        <div class="cart-item">
                            @if(!empty($item['image']))
                                <img
                                    src="{{ asset('storage/' . $item['image']) }}"
                                    alt="{{ $item['name'] }}"
                                    class="item-img"
                                >
                            @else
                                <div class="item-img-placeholder">🎀</div>
                            @endif

                            <div class="item-info">
                                <div class="item-name">{{ $item['name'] }}</div>
                                <div class="item-price">Rp {{ number_format($item['price'], 0, ',', '.') }} / pcs</div>
                                <div class="item-qty">
                                    <span>Qty:</span>
                                    <span>{{ $item['quantity'] }}</span>
                                </div>
                            </div>

                            <div class="item-subtotal">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </div>

                            <form method="POST" action="{{ route('cart.remove', $id) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-remove" title="Hapus">🗑️</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="summary-card">
                    <div class="summary-title">🧾 Ringkasan Pesanan</div>

                    @foreach($cart as $item)
                        <div class="summary-row">
                            <span>{{ Str::limit($item['name'], 22) }} ×{{ $item['quantity'] }}</span>
                            <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="summary-total">
                        <span>Total</span>
                        <span class="total-price">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button class="btn-checkout" onclick="alert('Fitur checkout segera hadir! 🎀')">
                        Checkout Sekarang 🌸
                    </button>

                    <a href="{{ route('landing') }}" class="btn-continue">
                        ← Lanjut Belanja
                    </a>

                    <div style="text-align:center; margin-top: 16px;">
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-clear" onclick="return confirm('Kosongkan semua keranjang?')">
                                Kosongkan keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        @else
            <!-- Empty State -->
            <div class="empty-state">
                <span class="empty-bow">🛒</span>
                <h2>Keranjangmu masih kosong</h2>
                <p>Yuk, pilih perhiasan cantik untuk melengkapi hari-harimu! 🎀</p>
                <a href="{{ route('landing') }}" class="btn-shop">🌸 Mulai Belanja</a>
            </div>
        @endif
    </div>
</body>
</html>
