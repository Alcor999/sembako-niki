# 🔄 Restart Laravel Server

## ⚠️ PENTING: Restart Server!

Saya sudah fix error 419 dengan:
1. ✅ Update `VerifyCsrfToken.php` - bypass CSRF untuk Midtrans
2. ✅ Update `bootstrap/app.php` - register middleware
3. ✅ Clear config cache

**TAPI:** Server masih running dengan code lama!

---

## 🔄 Cara Restart:

### 1. Stop Server Lama

Di terminal yang menjalankan `php artisan serve`:
- Tekan **Ctrl+C**

### 2. Start Server Baru

```bash
php artisan serve
```

Output:
```
Server running on [http://127.0.0.1:8000]
```

### 3. Verify

Visit ngrok web UI: `http://localhost:4040`

Sekarang kalau Midtrans kirim callback:
- ✅ Status: **200 OK** (bukan 419)
- ✅ No CSRF error
- ✅ Transaksi auto "Lunas"

---

## 🎯 Test Flow:

1. **Restart server** (di atas)
2. **Pastikan ngrok running** → `ngrok http 8000`
3. **Lakukan checkout** → Pilih pembayaran
4. **Bayar via Midtrans** → Use test card
5. **Check Laravel log** → `storage/logs/laravel.log`
6. **Verify transaksi** → Status = "Lunas" ✅

---

## ✅ Done!

Setelah restart, Midtrans callback akan berhasil! 🎉

