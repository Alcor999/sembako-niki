# 🔧 Fix: 419 Unknown Status (CSRF Token Error)

## ❌ Masalah:

```
POST /api/payment/midtrans/callback 419 unknown status
```

Ini adalah CSRF token mismatch error. Midtrans callback di-block oleh CSRF protection.

---

## ✅ Solusi:

### Step 1: Verify Middleware Sudah Ter-Register

File `bootstrap/app.php` sudah di-update untuk register custom VerifyCsrfToken middleware.

### Step 2: Restart Laravel Server

```bash
# Stop server yang lama (Ctrl+C)
# Restart lagi
php artisan serve
```

### Step 3: Test Midtrans Callback

1. Lakukan checkout
2. Bayar di Midtrans
3. Check ngrok log → seharusnya sekarang **200 OK** bukan **419**

---

## 🔍 Alternative: Disable CSRF untuk Webhook

Jika masih error, tambahkan ini di `app/Http/Middleware/VerifyCsrfToken.php`:

```php
protected $except = [
    'api/*',           // Disable CSRF untuk semua API routes
    'checkout/callback',
];
```

Atau disable CSRF untuk POST tertentu:

```php
public function handle($request, Closure $next)
{
    if ($this->shouldPassThrough($request)) {
        return $next($request);
    }
    
    return parent::handle($request, $next);
}

protected function shouldPassThrough($request)
{
    // Disable CSRF untuk Midtrans callback
    if ($request->is('api/payment/midtrans/callback')) {
        return true;
    }
    
    return false;
}
```

---

## 🎯 Status:

Setelah restart, Midtrans callback akan berhasil! ✅

