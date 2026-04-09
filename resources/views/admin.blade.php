<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – Twinkle Charms</title>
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
            --purple: #C8B4E8;
            --purple-dark: #9B7DC8;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); }

        .page-header {
            background: linear-gradient(135deg, #F0EAF8, var(--cream-dark));
            padding: 36px 24px;
            border-bottom: 1px solid rgba(200,180,232,0.3);
        }
        .page-header-inner { max-width: 1200px; margin: 0 auto; }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--text); }
        .page-header p { color: var(--text-light); font-size: 14px; margin-top: 4px; }

        .content { max-width: 1200px; margin: 0 auto; padding: 32px 24px; }

        /* Alerts */
        .alert-success { background: #F0FAF4; border: 1px solid #A8D5B5; border-radius: 12px; padding: 12px 16px; font-size: 14px; color: #2E7D52; margin-bottom: 24px; }
        .alert-error { background: #FFF0F0; border: 1px solid #F5C6C6; border-radius: 12px; padding: 12px 16px; font-size: 14px; color: #C0392B; margin-bottom: 24px; }

        /* Grid layout */
        .admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-bottom: 40px; }
        @media(max-width: 768px) { .admin-grid { grid-template-columns: 1fr; } }

        /* Cards */
        .card {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid rgba(232,201,176,0.35);
            box-shadow: 0 2px 16px rgba(180,130,100,0.07);
            overflow: hidden;
        }
        .card-header {
            padding: 18px 22px 14px;
            border-bottom: 1px solid rgba(232,201,176,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-title { font-family: 'Playfair Display', serif; font-size: 17px; color: var(--text); }
        .card-body { padding: 22px; }

        /* Form elements */
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 11px; font-weight: 500; color: var(--text-light); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 5px; }
        input[type=text], input[type=number], input[type=file], textarea, select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--blush);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--text);
            background: var(--cream);
            outline: none;
            transition: all 0.2s;
        }
        input:focus, textarea:focus, select:focus { border-color: var(--rose); background: var(--white); box-shadow: 0 0 0 3px rgba(212,160,160,0.12); }
        textarea { resize: vertical; min-height: 80px; }

        /* Checkbox grid for categories */
        .cat-checkboxes { display: flex; flex-wrap: wrap; gap: 8px; }
        .cat-check-label {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: var(--cream-dark);
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s;
            border: 1.5px solid transparent;
        }
        .cat-check-label:hover { border-color: var(--rose); }
        .cat-check-label input[type=checkbox] { width: auto; padding: 0; background: none; border: none; }

        /* Buttons */
        .btn-primary {
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--rose), var(--rose-dark));
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(212,160,160,0.35); }
        .btn-purple {
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--purple), var(--purple-dark));
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-sm-edit {
            padding: 5px 10px;
            background: #EEF4FF;
            color: #5B86E5;
            border: 1px solid #BDD0FF;
            border-radius: 8px;
            font-size: 12px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-sm-delete {
            padding: 5px 10px;
            background: #FFF0F0;
            color: #E05050;
            border: 1px solid #F5C6C6;
            border-radius: 8px;
            font-size: 12px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
        }

        /* Products table */
        .products-section h2 { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--text); margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; background: var(--white); border-radius: 16px; overflow: hidden; box-shadow: 0 2px 16px rgba(180,130,100,0.07); border: 1px solid rgba(232,201,176,0.3); }
        thead { background: linear-gradient(135deg, var(--cream-dark), #F0E8E0); }
        th { padding: 13px 16px; text-align: left; font-size: 11px; font-weight: 600; color: var(--text-light); letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid rgba(232,201,176,0.4); }
        td { padding: 13px 16px; font-size: 13px; color: var(--text); border-bottom: 1px solid rgba(232,201,176,0.2); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(253,248,242,0.6); }

        .product-thumb { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; background: var(--cream-dark); }
        .product-thumb-placeholder { width: 48px; height: 48px; border-radius: 8px; background: var(--cream-dark); display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .cat-tag { display: inline-block; font-size: 10px; padding: 2px 8px; border-radius: 20px; background: var(--cream-dark); color: var(--text-light); margin: 1px; }
        .price-text { font-weight: 600; color: var(--rose-dark); }

        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(92,74,58,0.3); backdrop-filter: blur(4px); z-index: 200; align-items: center; justify-content: center; padding: 20px; }
        .modal-overlay.active { display: flex; }
        .modal { background: var(--white); border-radius: 20px; padding: 32px; max-width: 520px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(92,74,58,0.2); border: 1px solid rgba(232,201,176,0.4); }
        .modal h3 { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--text); margin-bottom: 20px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
        .btn-cancel { padding: 10px 20px; background: transparent; border: 1.5px solid var(--blush); border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--text-light); cursor: pointer; }

        .empty-state { text-align: center; padding: 40px; color: var(--text-light); font-size: 14px; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="page-header">
        <div class="page-header-inner">
            <h1>⚙️ Dashboard Admin</h1>
            <p>Kelola produk dan kategori Twinkle Charms</p>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">⚠️ {{ $errors->first() }}</div>
        @endif

        <!-- Top grid: Add Product + Manage Categories -->
        <div class="admin-grid">
            <!-- Add Product Form -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">🌸 Tambah Produk Baru</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="name" placeholder="cth: Gelang Mutiara" required>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" placeholder="Deskripsi produk..."></textarea>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                            <div class="form-group">
                                <label>Harga (Rp)</label>
                                <input type="number" name="price" placeholder="25000" min="0" required>
                            </div>
                            <div class="form-group">
                                <label>Stok</label>
                                <input type="number" name="stock" placeholder="10" min="0" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Foto Produk</label>
                            <input type="file" name="image" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>Kategori (bisa lebih dari satu)</label>
                            <div class="cat-checkboxes">
                                @foreach($categories as $cat)
                                    <label class="cat-check-label">
                                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </label>
                                @endforeach
                                @if($categories->isEmpty())
                                    <span style="font-size:12px;color:var(--text-light)">Belum ada kategori, tambahkan dulu →</span>
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="btn-primary">Tambah Produk 🎀</button>
                    </form>
                </div>
            </div>

            <!-- Category Management -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">🏷️ Kelola Kategori</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('categories.store') }}" style="display:flex;gap:8px;margin-bottom:20px">
                        @csrf
                        <input type="text" name="name" placeholder="Nama kategori baru..." required style="flex:1">
                        <button type="submit" class="btn-purple" style="white-space:nowrap">Tambah ✨</button>
                    </form>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        @forelse($categories as $cat)
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--cream-dark);border-radius:10px">
                                <span style="font-size:13px">{{ $cat->name }}</span>
                                <form method="POST" action="{{ route('categories.destroy', $cat->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-delete" onclick="return confirm('Hapus kategori ini?')">✕</button>
                                </form>
                            </div>
                        @empty
                            <p style="font-size:13px;color:var(--text-light);text-align:center;padding:20px">Belum ada kategori</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="products-section">
            <h2>📦 Daftar Produk ({{ $products->count() }})</h2>
            @if($products->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb" alt="">
                                    @else
                                        <div class="product-thumb-placeholder">🎀</div>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight:500">{{ $product->name }}</div>
                                    @if($product->description)
                                        <div style="font-size:11px;color:var(--text-light);margin-top:2px">{{ Str::limit($product->description, 40) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @foreach($product->categories as $cat)
                                        <span class="cat-tag">{{ $cat->name }}</span>
                                    @endforeach
                                    @if($product->categories->isEmpty())
                                        <span style="font-size:11px;color:var(--text-light)">–</span>
                                    @endif
                                </td>
                                <td class="price-text">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <div style="display:flex;gap:6px">
                                        <button class="btn-sm-edit"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-description="{{ $product->description }}"
                                            data-price="{{ $product->price }}"
                                            data-stock="{{ $product->stock }}"
                                            data-categories="{{ $product->categories->pluck('id')->implode(',') }}"
                                            onclick="openEditModal(this)">Edit</button>
                                        <form method="POST" action="{{ route('products.destroy', $product->id) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-sm-delete" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">🎀 Belum ada produk. Tambahkan produk pertama kamu!</div>
            @endif
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <h3>✏️ Edit Produk</h3>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" id="editName" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="editDescription"></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" id="editPrice" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stock" id="editStock" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Foto Baru (opsional)</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <div class="cat-checkboxes" id="editCategories">
                        @foreach($categories as $cat)
                            <label class="cat-check-label">
                                <input type="checkbox" name="categories[]" value="{{ $cat->id }}" class="edit-cat-check" data-id="{{ $cat->id }}">
                                {{ $cat->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan ✨</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(btn) {
            const id          = btn.dataset.id;
            const name        = btn.dataset.name;
            const description = btn.dataset.description;
            const price       = btn.dataset.price;
            const stock       = btn.dataset.stock;
            const catStr      = btn.dataset.categories;
            const categoryIds = catStr ? catStr.split(',').map(Number) : [];

            document.getElementById('editName').value        = name;
            document.getElementById('editDescription').value = description;
            document.getElementById('editPrice').value       = price;
            document.getElementById('editStock').value       = stock;
            document.getElementById('editForm').action       = '/admin/products/' + id;

            document.querySelectorAll('.edit-cat-check').forEach(cb => {
                cb.checked = categoryIds.includes(parseInt(cb.dataset.id));
            });

            document.getElementById('editModal').classList.add('active');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });
    </script>
</body>
</html>
