# Bintan Medika — Backend Laravel

Folder ini adalah **overlay**: isinya file yang kamu tambahkan/timpa di atas project Laravel baru.
Butuh PHP ≥ 8.2 dan Laravel 11 atau 12.

## 1. Pasang
```bash
composer create-project laravel/laravel bintan-medika
cd bintan-medika

# salin isi folder ini ke dalam project (timpa jika ditanya)
cp -r /path/ke/overlay/* .

# salin folder assets milikmu (css, img) — js sudah ada di overlay
cp -r /path/ke/assets/css public/assets/css
cp -r /path/ke/assets/img public/assets/img
```
(JANGAN timpa `public/assets/js` milikmu dengan versi lama: `etalase.js`, `login.js`
sudah diganti, `bm.js`, `dashboard.js` tidak dipakai lagi.)

## 2. Edit `bootstrap/app.php` (satu baris)
Di dalam `->withMiddleware(function (Middleware $middleware) { ... })` tambahkan:
```php
$middleware->redirectGuestsTo(fn ($request) => $request->is('admin*') ? route('admin.login') : route('login'));
```

## 3. Edit `.env`
```
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
# Database: SQLite bawaan sudah jalan. Untuk MySQL isi DB_CONNECTION=mysql, DB_DATABASE, dst.
BM_BANK_NAMA="Bank BRI"
BM_BANK_NOREK="1234 5678 9012 345"
BM_BANK_AN="Apotek Bintan Medika"
```

## 4. Jalankan
```bash
php artisan migrate --seed
php artisan serve
```
Akun contoh (GANTI sebelum produksi, ada di `database/seeders/DatabaseSeeder.php`):
- Admin: `admin@bintanmedika.com` / `password` → buka `/admin/login`
- Pembeli: `demo@bintanmedika.com` / `password` → buka `/login`

## 5. Scheduler (untuk COD hangus otomatis)
Pesanan COD yang lewat 24 jam otomatis hangus & stok kembali (`php artisan orders:sweep`).
Lokal: `php artisan schedule:work`. Server: cron `* * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1`.
(Selain itu, pengecekan juga jalan setiap halaman struk/riwayat/pesanan dibuka.)

## Pemetaan dari versi lama (localStorage)
| Dulu | Sekarang |
|---|---|
| `bm.js` (localStorage) | Database + Eloquent (`app/Models`) |
| `login.js` / akun di browser | `AuthController`, tabel `users` (role `pembeli` / `admin`) |
| keranjang `bm_cart` | Session server (`CartController`) |
| `keranjang.html` order() | `OrderController@store` (transaksi DB + kunci stok) |
| `bukti_transfer.html` | `BuktiController` (file di disk privat) |
| `admin.html` CRUD | `Admin\ObatController`, `Admin\SupplierController` |
| `konfirmasi_pembayaran.html` | `Admin\PaymentController` |
| `scan_qr.html` | `Admin\ScanController` + `public/assets/js/scan.js` |
| `BM.sweep()` | `Order::sweep()` + command terjadwal |

## Yang perlu kamu tahu
- **Pembayaran QR masih simulasi** (tombol "Saya sudah bayar" langsung menandai Lunas), sama seperti versi lama.
  Untuk produksi pakai payment gateway (Midtrans/Xendit/QRIS) dan tandai lunas dari webhook, bukan dari klik pembeli.
- Harga dan stok sekarang selalu dihitung ulang di server, tidak bisa dimanipulasi dari browser.
- Resep & bukti transfer disimpan di `storage/app/private` (bukan publik), hanya bisa dibuka pemilik pesanan atau admin.
- Obat yang sudah kadaluarsa disembunyikan dari etalase dan tidak bisa dibeli.
- Pendapatan hari ini di dashboard tidak menghitung pesanan Ditolak/Hangus.
- Belum ada: lupa kata sandi, edit profil, laporan/ekspor, test otomatis.
