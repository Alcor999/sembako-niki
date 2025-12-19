# Aplikasi E-Commerce Sembako

Aplikasi website berbasis Laravel untuk toko sembako dengan 3 tipe user: Pelanggan, Kasir, dan Admin.

## Fitur Utama

### Untuk Pelanggan
- Registrasi dan login
- Melihat daftar produk dengan harga dan stok real-time
- Menambahkan produk ke keranjang belanja
- Checkout dengan berbagai metode pembayaran
- Integrasi Payment Gateway Midtrans
- Melihat status pesanan
- Memberikan review produk

### Untuk Admin
- Login ke dashboard
- Manajemen produk (tambah, edit, hapus)
- Manajemen stok (barang masuk dan keluar)
- Menerima dan memproses pesanan
- Memasukkan nomor resi pengiriman
- Melihat laporan penjualan (harian, mingguan, bulanan)
- Melihat laporan stok dan transaksi
- Mengatur akun karyawan

### Untuk Kasir
- Login ke dashboard kasir
- Memproses transaksi offline di toko
- Mencatat barang masuk dan keluar
- Membantu pengemasan dan konfirmasi pesanan
- Mencetak nota transaksi
- Melihat riwayat transaksi
- Melihat laporan stok harian

## Instalasi

### 1. Clone repository atau extract project
```bash
cd sembako-app
```

### 2. Install dependencies
```bash
composer install
```

### 3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sembako_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Import database
Anda sudah memiliki file SQL `sembako_db.sql`. Import ke database MySQL:
```bash
mysql -u root -p sembako_db < sembako_db.sql
```

Atau jalankan migrations:
```bash
php artisan migrate
```

### 6. Konfigurasi Midtrans
Tambahkan kredensial Midtrans di file `.env`:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

### 7. Setup storage link
```bash
php artisan storage:link
```

### 8. Jalankan aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Structure Database

Aplikasi menggunakan database MySQL dengan tabel-tabel berikut:
- `users` - Data user (admin, kasir, pelanggan)
- `products` - Data produk
- `transactions` - Data transaksi
- `transaction_details` - Detail transaksi
- `product_reviews` - Review produk
- `stok_barang` - Log stok barang

## Roles

- **Pelanggan**: Dapat membeli produk dan melakukan checkout
- **Kasir**: Dapat memproses transaksi offline dan mengelola stok
- **Admin**: Full access untuk semua fitur

## Notes

- Pastikan file `.env` sudah dikonfigurasi dengan benar
- API key Midtrans harus ditambahkan untuk fitur pembayaran
- Gunakan PHP 8.2 atau lebih tinggi
- Pastikan ekstensi MySQL/MariaDB sudah terinstall
