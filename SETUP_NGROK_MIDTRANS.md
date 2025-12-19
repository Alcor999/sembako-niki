# 📚 Panduan Setup Ngrok & Midtrans Sandbox

## 🎯 Tujuan:
Setup ngrok untuk expose localhost ke internet + konfigurasi Midtrans Sandbox untuk development.

---

## 📦 Part 1: Install & Setup Ngrok

### Step 1: Download Ngrok

1. **Kunjungi:** https://ngrok.com/download
2. **Download** untuk Windows
3. **Extract** file `ngrok.exe` ke folder yang mudah diakses (contoh: `C:\ngrok\`)

### Step 2: Register Akun Ngrok (Opsional - untuk custom domain)

1. Buka https://ngrok.com/
2. Klik **"Sign up"** atau **"Sign in"**
3. Dapatkan **Authtoken** dari dashboard

### Step 3: Setup Ngrok Authtoken

```bash
# Buka Command Prompt atau PowerShell
ngrok config add-authtoken YOUR_AUTHTOKEN_HERE
```

> **Note:** Jika hanya untuk testing cepat, bisa skip registration (ada limit 40 connections/minute)

---

## 🚀 Part 2: Menjalankan Ngrok

### Cara 1: Command Line (Sederhana)

```bash
# Buka PowerShell/CMD di folder ngrok
cd C:\ngrok

# Expose port 8000 (Laravel default)
ngrok http 8000
```

**Output:**
```
Forwarding    https://abcd-157-20-252-229.ngrok-free.app -> http://localhost:8000
Forwarding    http://abcd-157-20-252-229.ngrok-free.app -> http://localhost:8000
```

**Copy URL:** `https://abcd-157-20-252-229.ngrok-free.app`

### Cara 2: Background Process (Terminal ini)

```bash
# Di terminal Laravel yang sama
# Buka terminal baru dan jalankan ngrok di sana
ngrok http 8000
```

---

## ⚙️ Part 3: Konfigurasi Midtrans Sandbox

### Step 1: Login ke Midtrans Dashboard

1. Buka: https://dashboard.midtrans.com/
2. Login dengan akun Anda
3. Pastikan menggunakan **Sandbox Mode** (bukan Production)

### Step 2: Dapatkan API Keys

Di dashboard Midtrans:

1. **Server Key** (untuk backend):
   - Sandbox: `SB-Mid-server-xxxxxxxxxxxxxx`
   - Production: `Mid-server-xxxxxxxxxxxxxx` (jangan pakai di sandbox!)

2. **Client Key** (untuk frontend):
   - Sandbox: `SB-Mid-client-xxxxxxxxxxxxxx`
   - Production: `Mid-client-xxxxxxxxxxxxxx` (jangan pakai di sandbox!)

### Step 3: Setup Callback URL

1. Di Midtrans Dashboard → **Settings** → **Configurations**
2. Scroll ke **"Push Notification URL"**
3. Masukkan ngrok URL:
   ```
   https://YOUR-NGROK-URL.ngrok-free.app/api/payment/midtrans/callback
   ```
4. **Save**

> **Important:** Setiap kali ngrok restart, URL akan berubah! Update lagi di dashboard.

### Step 4: Konfigurasi .env

**File:** `.env`

```env
# Midtrans Sandbox Configuration
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false

# Pilih salah satu:
SKIP_MIDTRANS=false    # Untuk test dengan Midtrans real
# SKIP_MIDTRANS=true   # Untuk development tanpa Midtrans
```

---

## 🎮 Part 4: Testing Flow

### Option A: Test dengan Midtrans Real (Sandbox)

```bash
# 1. Start Laravel
php artisan serve

# 2. Start Ngrok (terminal baru)
ngrok http 8000

# 3. Copy ngrok URL dan set di Midtrans dashboard
# 4. Copy URL ke .env (optional - untuk referensi)
NGROK_URL=https://abcd-157-20-252-229.ngrok-free.app
```

**Flow Testing:**
1. User checkout → Muncul Midtrans payment page
2. Pilih metode pembayaran (Transfer, E-Wallet, dll)
3. Gunakan **card testing** dari Midtrans:
   - **Success:** `4811 1111 1111 1114`
   - **Pending:** `4132 0012 3456 7890`
   - **Declined:** `4000 0000 0000 0002`
4. Masukkan CVV: `123` (random)
5. Setelah bayar → Midtrans kirim webhook ke server
6. Status otomatis jadi **"Lunas"**

### Option B: Development Mode (Skip Midtrans)

```env
SKIP_MIDTRANS=true
```

**Flow:**
1. User checkout → Langsung **"Lunas"** ✅
2. Tidak perlu ngrok
3. Tidak perlu Midtrans dashboard
4. Cocok untuk testing fitur lain

---

## 📋 Part 5: Test Cards Midtrans Sandbox

### Bank Transfer (Virtual Account):

| Bank | VA Number | Status |
|------|-----------|--------|
| BCA | `4811111111111114` | Success |
| BNI | `4811111111111115` | Success |
| Mandiri | `4811111111111116` | Success |

### Credit Card:

| Card Number | CVV | Status |
|-------------|-----|--------|
| `4811 1111 1111 1114` | `123` | Success (3DS) |
| `4011 1111 1111 1113` | `123` | Success (non-3DS) |
| `5500 0000 0000 0004` | `123` | Success (Mastercard) |
| `4132 0012 3456 7890` | `123` | Pending |
| `4000  тысячи of 0000 0002` | `123` | Denied |

### E-Wallet:

**Ovo:**
- Phone: `081234567890`
- OTP: `123456` (otomatis)

**Dana:**
- Phone: `081234567890`
- OTP: `123456` (otomatis)

---

## 🔍 Part 6: Debugging

### Check Ngrok Status:

```bash
# Buka di browser
http://localhost:4040
```

Akan menampilkan:
- Request log
- Response headers
- Request/Response body

### Check Midtrans Callback:

```bash
# Di Laravel, check log
tail -f storage/logs/laravel.log

# Atau check database
SELECT * FROM transactions ORDER BY created_at DESC;
```

### Error "Cannot reach callback"?

1. ✅ Pastikan ngrok running
2. ✅ Update URL di Midtrans dashboard
3. ✅ Clear cache Laravel: `php artisan config:clear`
4. ✅ Test manual: Buka `https://YOUR-NGROK.ngrok-free.app/api/payment/midtrans/callback` di browser (should show error, tapi berarti endpoint accessible)

---

## 🎯 Quick Start Summary

```bash
# 1. Terminal 1: Start Laravel
cd D:\xampp1\htdocs\sembako-app
php artisan serve

# 2. Terminal 2: Start Ngrok
ngrok http 8000

# 3. Copy URL dari ngrok (misal: https://abcd-123.ngrok-free.app)

# 4. Update .env
SKIP_MIDTRANS=false
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxx

# 5. Update Midtrans Dashboard:
# Settings → Push Notification URL
# https://abcd-123.ngrok-free.app/api/payment/midtrans/callback

# 6. Clear cache
php artisan config:clear

# 7. Test checkout!
```

---

## ⚠️ Important Notes

### Ngrok URL Berubah Setiap Restart:

**Solution:** Pakai custom domain (perlu ngrok paid plan) atau:
```bash
# Kita bisa store URL di .env
NGROK_URL=https://abcd-123.ngrok-free.app
```

### Development Mode vs Production:

**Development (Sandbox):**
```env
MIDTRANS_IS_PRODUCTION=false
SKIP_MIDTRANS=false  # atau true untuk skip Midtrans
```

**Production (Real Money):**
```env
MIDTRANS_IS_PRODUCTION=true
SKIP_MIDTRANS=false
# URL callback: https://your-domain.com/api/payment/midtrans/callback
```

---

## 🎉 Done!

Sekarang Anda bisa test Midtrans dengan sandbox mode! 🚀

