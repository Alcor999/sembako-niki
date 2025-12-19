# 🚀 Quick Start: Ngrok + Midtrans Sandbox

## ⚡ Langkah Cepat:

### 1. Download & Install Ngrok

```bash
# Download dari: https://ngrok.com/download
# Extract ke C:\ngrok\

# Register (opsional - free):
# Dapatkan authtoken dari https://dashboard.ngrok.com/get-started/your-authtoken

ngrok config add-authtoken YOUR_TOKEN
```

### 2. Start Ngrok (Terminal Baru)

```bash
cd C:\ngrok
ngrok http 8000
```

**Copy URL yang muncul, contoh:**
```
https://abcd-157-20-252-229.ngrok-free.app
```

### 3. Update .env

```env
# SKIP_MIDTRANS=false untuk test Midtrans real
SKIP_MIDTRANS=false

# API Keys dari Midtrans Dashboard (Sandbox)
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

### 4. Update Midtrans Dashboard

1. Login: https://dashboard.midtrans.com/
2. **Settings** → **Configurations** → **Push Notification URL**
3. Paste: `https://YOUR-NGROK-URL.ngrok-free.app/api/payment/midtrans/callback`
4. **Save**

### 5. Clear Cache

```bash
php artisan config:clear
```

### 6. Test Checkout!

Use test cards:
- **Success:** `4811 1111 1111 1114` (CVV: `123`)
- **Pending:** `4132 0012 3456 7890` (CVV: `123`)

---

## 🎯 Two Options:

### Option 1: **Development Mode (Tidak Pakai Midtrans)**
```env
SKIP_MIDTRANS=true
```
✅ Auto "Lunas" tanpa Midtrans  
✅ Tidak perlu ngrok  
✅ Cocok untuk testing fitur

### Option 2: **Midtrans Sandbox Mode**
```env
SKIP_MIDTRANS=false
MIDTRANS_IS_PRODUCTION=false
```
✅ Test dengan Midtrans real (sandbox)  
✅ Perlu ngrok running  
✅ Cocok untuk testing payment flow

---

## 📋 Checklist:

- [ ] Ngrok running → `ngrok http 8000`
- [ ] URL ngrok ditambahkan ke Midtrans dashboard
- [ ] `.env` sudah di-update
- [ ] `php artisan config:clear` sudah dijalankan
- [ ] Test checkout dengan test card

---

## 🐛 Troubleshooting:

**Ngrok URL error:**
- Pastikan ngrok masih running
- URL ngrok berubah setiap restart → update di Midtrans dashboard lagi

**Callback tidak masuk:**
- Check ngrok web UI: http://localhost:4040
- Pastikan route ada: `/api/payment/midtrans/callback`
- Check Laravel log: `storage/logs/laravel.log`

**Status masih pending:**
- Set `SKIP_MIDTRANS=true` untuk development mode
- Atau pastikan callback URL di Midtrans sudah benar

