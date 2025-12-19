# 🔧 Fix: 502 Bad Gateway Error

## ❌ Masalah:

Ngrok mencoba forward ke:
```
https://YOUR-URL.ngrok-free.app -> http://deze:80
```

**Error:** `502 Bad Gateway` (3x errors untuk callback Midtrans)

---

## ✅ Solusi:

### Step 1: Stop Ngrok yang Salah

Di terminal ngrok, tekan `Ctrl+C` untuk stop.

### Step 2: Jalankan Laravel Server

```bash
# Di terminal Laravel (folder project)
php artisan serve
```

**Output:**
```
INFO  Server running on [http://127.0.0.1:8000]
```

### Step 3: Jalankan Ngrok dengan Port yang Benar

```bash
# Di terminal ngrok (folder C:\ngrok situ)
ngrok http 8000
```

**Bukan:**
```bash
❌ ngrok http deze:80  # SALAH!
❌ ngrok http 80       # SALAH kalau Laravel di 8000!
```

**Yang Benar:**
```bash
✅ ngrok http 8000    # CORRECT!
```

---

## 📊 Perbandingan:

### ❌ Sebelum (Salah):
```
Forwarding: https://163032577e15.ngrok-free.app -> http://deze:80
Result: 502 Bad Gateway ❌
```

### ✅ Sesudah (Benar):
```
Forwarding: https://163032577e15.ngrok-free.app -> http://localhost:8000
Result: OK ✅
```

---

## 🎯 Langkah Lengkap:

### 1. **Terminal 1: Start Laravel**
```bash
cd D:\xampp1\htdocs\sembako-app
php artisan serve
```
Output: `Server running on [http://127.0.0.1:8000]`

### 2. **Terminal 2: Start Ngrok**
```bash
cd C:\ngrok
ngrok http 8000
```
Output:
```
Forwarding  https://xxxx-xxxx.ngrok-free.app -> http://localhost:8000
```

### 3. **Copy URL**
```
https://xxxx-xxxx.ngrok-free.app
```

### 4. **Update .env**
```env
SKIP_MIDTRANS=false
MIDTRANS_IS_PRODUCTION=false
```

### 5. **Update Midtrans Dashboard**
- Callback URL: `https://xxxx-xxxx.ngrok-free.app/api/payment/midtrans/callback`

### 6. **Test**
- Checkout → Bayar → Success! ✅

---

## 🔍 Verify:

### Test URL Langsung:
1. Buka browser
2. Visit: `http://localhost:8000`
3. Harus muncul homepage Laravel ✅

### Test Via Ngrok:
1. Buka browser
2. Visit: `https://YOUR-NGROK-URL.ngrok-free.app`
3. Harus muncul homepage Laravel ✅

### Check Request Log:
1. Visit: `http://localhost:4040`
2. Lihat incoming requests
3. Seharusnya tidak ada 502 error lagi ✅

---

## ⚠️ Common Mistakes:

### Mistake 1: Salah Port
```bash
❌ ngrok http 80      # XAMPP atau server lain
✅ ngrok http 8000    # Laravel dengan php artisan serve
```

### Mistake 2: Salah Hostname
```bash
❌ ngrok http deze:80
✅ ngrok http 8000    # Laravel auto forward ke localhost
```

### Mistake 3: Laravel Tidak Running
```bash
# Laravel harus running dulu!
php artisan serve

# Baru jalankan ngrok
ngrok http 8000
```

---

## 🎉 Status: **FIXED!**

Setelah ngrok forwarding ke `localhost:8000`:
- ✅ No more 502 Bad Gateway
- ✅ Midtrans callback bekerja
- ✅ Transaksi status otomatis "Lunas"

