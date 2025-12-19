# Dummy Users untuk Testing

## ✅ Database sudah di-seed!

Berikut adalah credentials untuk login:

### 👤 Administrator (Admin)
```
Email: admin@sembako.com
Password: password
Role: Admin
```

**Akses:**
- Dashboard Admin
- Kelola Produk (tambah, edit, hapus)
- Kelola Transaksi (lihat semua transaksi, update status)
- Kelola User
- Laporan Penjualan

---

### 💼 Kasir (Kasir)
```
Email: kasir@sembako.com
Password: password
Role: Kasir
```

**Akses:**
- Dashboard Kasir
- Transaksi Offline
- Kelola Stok Barang
- Riwayat Transaksi

---

### 🛒 Pelanggan 1
```
Email: pelanggan1@sembako.com
Password: password
Role: Pelanggan
```

**Akses:**
- Berbelanja Produk
- Keranjang Belanja
- Checkout & Pembayaran
- Riwayat Pesanan
- Review Produk

---

### 🛒 Pelanggan 2
```
Email: pelanggan2@sembako.com
Password: password
Role: Pelanggan
```

**Akses:**
- Berbelanja Produk
- Keranjang Belanja
- Checkout & Pembayaran
- Riwayat Pesanan
- Review Produk

---

## Cara Login

1. Buka aplikasi di: `http://localhost:8000`
2. Klik **Login**
3. Masukkan email dan password di atas
4. Role akan otomatis terdeteksi dan redirect ke dashboard sesuai role

---

## Catatan Keamanan

⚠️ **Pentting**: Password default adalah `password`. 
   Pada production, pastikan untuk mengganti password semua users!

---

## Testing Flow

### Testing Sebagai Pelanggan:
1. Login dengan `pelanggan1@sembako.com`
2. Browse produk di halaman utama
3. Tambah produk ke keranjang
4. Checkout dengan Midtrans
5. Lihat riwayat pesanan

### Testing Sebagai Admin:
1. Login dengan `admin@sembako.com`
2. Dashboard akan menampilkan statistik
3. Tambah produk baru
4. Lihat dan kelola transaksi dari pelanggan
5. Lihat laporan penjualan

### Testing Sebagai Kasir:
1. Login dengan `kasir@sembako.com`
2. Buat transaksi offline
3. Kelola stok barang (masuk/keluar)
4. Lihat riwayat transaksi hari ini

---

**Selamat Testing! 🎉**

