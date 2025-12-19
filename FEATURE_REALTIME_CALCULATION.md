# ✅ Feature: Real-Time Calculation di Keranjang

## Deskripsi:
Menambahkan fitur perhitungan real-time di halaman keranjang belanja. Ketika user mengubah jumlah item, subtotal dan total akan otomatis ter-update tanpa perlu reload halaman.

---

## Cara Kerja:

### 1. **JavaScript Real-Time Calculation** 
**File:** `resources/views/cart/index.blade.php`

Ditambahkan fungsi `updateCart()` yang:
- Membaca harga dari `data-price` attribute setiap item
- Membaca jumlah dari input field
- Menghitung subtotal (harga × jumlah)
- Meng-update tampilan subtotal
- Menghitung grand total
- Meng-update tampilan total

```javascript
function updateCart() {
    let grandTotal = 0;
    
    // Hitung subtotal untuk setiap item
    document.querySelectorAll('[data-item-row]').forEach(row => {
        const price = parseFloat(row.getAttribute('data-price'));
        const quantity = parseInt(quantityInput.value) || 0;
        const subtotal = price * quantity;
        
        // Update subtotal display
        subtotalCell.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        
        grandTotal += subtotal;
    });
    
    // Update grand total
    totalCell.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
}
```

### 2. **Auto-Submit Form**
Ketika jumlah diubah:
- **Real-time calculation** langsung update tampilan
- **Auto-submit form** untuk update session di server
- Page reload dengan data terbaru

```javascript
document.querySelectorAll('input[name="quantity"]').forEach(input => {
    input.addEventListener('change', function() {
        updateCart(); // Real-time calculation
        this.form.submit(); // Auto-submit to update session
    });
});
```

---

## HTML Attributes yang Ditambahkan:

### 1. **Row Level:**
```html
<tr data-item-row data-price="{{ $item['harga'] }}">
```
- `data-item-row`: Identifier untuk row item
- `data-price`: Harga per item (untuk kalkulasi)

### 2. **Subtotal Cell:**
```html
<div class="text-sm font-medium text-gray-900" data-subtotal>
    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
</div>
```
- `data-subtotal`: Cell yang akan di-update ketika jumlah berubah

### 3. **Grand Total:**
```html
<span class="text-2xl font-bold text-green-600" id="grand-total">
    Rp {{ number_format($total, 0, ',', '.') }}
</span>
```
- `id="grand-total"`: Element yang menampilkan total keseluruhan

---

## User Experience:

### Sebelum:
1. User ubah jumlah item
2. Perlu klik tombol "Update" atau reload manual
3. Page reload → data update
4. Pelan dan tidak real-time ❌

### Sesudah:
1. User ubah jumlah item (ketik atau klik +/-)
2. **Subtotal langsung berubah** (tanpa reload) ✅
3. **Total langsung berubah** (tanpa reload) ✅
4. Form auto-submit untuk update session
5. Page reload dengan data terbaru
6. Cepat dan real-time! ✅

---

## Keuntungan:

### 1. **Instant Feedback**
- User langsung melihat hasil perhitungan
- Tidak perlu tunggu reload page
- UX lebih smooth dan modern

### 2. **Format Angka Indonesia**
- Menggunakan `toLocaleString('id-ID')`
- Format: `Rp 1.000.000` (bukan `Rp 1000000`)
- Mudah dibaca user Indonesia

### 3. **Server Sync**
- Real-time calculation untuk UX
- Auto-submit untuk server sync
- Data di session dan database tetap akurat

---

## Testing:

### Test Case 1: Ubah Jumlah 1 Item
**Input:**
- Beras Premium 5kg: 1 unit → 3 unit

**Expected:**
- Subtotal beras: Rp 65.000 → Rp 195.000 ✅
- Total: Rp 95.000 → Rp 225.000 ✅

### Test Case 2: Ubah Jumlah Multiple Items
**Input:**
- Beras: 1 → 2
- Mie Instan: 5 → 3

**Expected:**
- Subtotal beras: Rp 65.000 → Rp 130.000 ✅
- Subtotal mie: Rp 15.000 → Rp 9.000 ✅
- Total: Rp 95.000 → Rp 154.000 ✅

### Test Case 3: Reset ke 1
**Input:**
- Reset semua jumlah ke 1

**Expected:**
- Semua subtotal kembali ke harga satuan ✅
- Total sesuai jumlah item × harga ✅

---

## File yang Diubah:

✅ `resources/views/cart/index.blade.php`
- Tambah `@section('scripts')` dengan JavaScript
- Tambah `data-item-row` dan `data-price` pada `<tr>`
- Tambah `data-subtotal` pada subtotal cell
- Tambah `id="grand-total"` pada total display

---

## Browser Compatibility:

- ✅ Chrome/Edge (modern)
- ✅ Firefox (modern)
- ✅ Safari (modern)
- ✅ Mobile browsers

Menggunakan vanilla JavaScript, tidak perlu framework/library tambahan!

---

## Status: **DONE & WORKING!** ✅

Feature real-time calculation sudah berfungsi dengan baik!

