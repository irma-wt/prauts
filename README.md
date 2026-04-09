<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# 🎀 Twinkle Charms – E-Commerce Laravel

Aplikasi e-commerce sederhana berbasis Laravel dengan tema cream yang lucu untuk UTS Sistem Informasi Web.

---

## 📁 Struktur File yang Perlu Disalin

### app/Http/Controllers/
- `AuthController.php`
- `ProductController.php`
- `CategoryController.php`
- `CartController.php`
- `LandingController.php`

### app/Models/
- `User.php`
- `Product.php`
- `Category.php`
- `CategoryProduct.php`

### database/migrations/
- `0001_01_01_000000_create_users_table.php`
- `2026_04_08_074953_create_products_table.php`
- `2026_04_08_075142_create_categories_table.php`
- `2026_04_08_075209_create_category_products_table.php`

### database/seeders/
- `DatabaseSeeder.php`

### resources/views/
- `login.blade.php`
- `register.blade.php`
- `landing.blade.php`
- `admin.blade.php`
- `cart.blade.php`
- `welcome.blade.php`
- `partials/navbar.blade.php`

### routes/
- `web.php`

---

## 🚀 Cara Setup

```bash
# 1. Install dependencies
composer install

# 2. Copy .env
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi
php artisan migrate

# 4. Seed data awal (opsional tapi direkomendasikan)
php artisan db:seed

# 5. Buat symlink storage untuk gambar
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

---

## 👤 Akun Default (setelah seeder)

| Role  | Email               | Password  |
|-------|---------------------|-----------|
| Admin | admin@twinkle.com   | password  |
| User  | user@twinkle.com    | password  |

---

## ✅ Fitur yang Diimplementasikan

### A. Database & Migration
- [x] Tabel `users` dengan field `role`
- [x] Tabel `products`
- [x] Tabel `categories`
- [x] Tabel `category_product` (pivot many-to-many)

### B. Relasi Eloquent ORM
- [x] User → Products (one-to-many)
- [x] Product ↔ Category (many-to-many via category_product)

### C. Authentication
- [x] Register
- [x] Login dengan redirect berdasarkan role
- [x] Logout

### D. Fitur Admin
- [x] Lihat daftar produk
- [x] Tambah produk (dengan upload foto + pilih kategori)
- [x] Edit produk (modal pop-up)
- [x] Hapus produk
- [x] Kelola kategori (tambah & hapus)

### E. Fitur User (Landing Page)
- [x] Tampil semua produk
- [x] Filter by kategori
- [x] Search by nama
- [x] Tampil kategori tiap produk

### F. Fitur Keranjang (Session)
- [x] Tambah produk ke keranjang
- [x] Tampilkan isi keranjang
- [x] Hapus item dari keranjang
- [x] Kosongkan seluruh keranjang
- [x] Hitung total harga

### G. Struktur MVC
- [x] ProductController, CartController, AuthController, CategoryController, LandingController
- [x] Blade Template untuk semua view
- [x] Halaman: login, register, admin, landing (user), cart

---

## 🎨 Tema Desain
Tema **cream & blush** dengan aksen gold — terinspirasi dari brand Twinkle Charms by Irma.
Font: Playfair Display (heading) + DM Sans (body)
