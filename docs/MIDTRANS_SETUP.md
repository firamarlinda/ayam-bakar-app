# Setup Midtrans Payment Gateway

Panduan lengkap integrasi Midtrans Snap di project Laravel Ayam Bakarin!

---

## 📋 Daftar File yang Dibuat

| File | Fungsi |
|------|--------|
| `config/midtrans.php` | Konfigurasi Midtrans (server key, client key, environment) |
| `app/Services/MidtransService.php` | Business logic: buat Snap token, handle webhook |
| `app/Http/Controllers/PaymentController.php` | HTTP handler: halaman bayar, token endpoint, webhook |
| `resources/views/payment/show.blade.php` | Halaman konfirmasi + tombol bayar (Snap popup) |
| `resources/views/admin/payments/index.blade.php` | Admin: daftar semua transaksi |
| `resources/views/admin/payments/show.blade.php` | Admin: detail transaksi + raw gateway response |

---

## 🚀 Cara Setup

### 1. Daftar Akun Midtrans

Buka [https://dashboard.midtrans.com](https://dashboard.midtrans.com) dan daftar akun.

### 2. Ambil Credentials

Di Midtrans Dashboard:
- Pilih environment: **Sandbox** (testing) atau **Production** (live)
- Buka **Settings → Access Keys**
- Copy **Server Key** dan **Client Key**

### 3. Isi `.env`

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

> **Sandbox keys** diawali `SB-Mid-`, **Production keys** diawali `Mid-`.

### 4. Setup Webhook (Notification URL)

Di Midtrans Dashboard → **Settings → Configuration**:

```
Payment Notification URL: https://yourdomain.com/payment/notification
Finish Redirect URL:      https://yourdomain.com/payment/finish
Unfinish Redirect URL:    https://yourdomain.com/payment/unfinish
Error Redirect URL:       https://yourdomain.com/payment/error
```

> Untuk **local development**, gunakan [ngrok](https://ngrok.com) atau [Expose](https://expose.dev):
> ```bash
> ngrok http 8000
> # Gunakan URL ngrok sebagai Notification URL di Midtrans Dashboard
> ```

### 5. Clear config cache

```bash
php artisan config:clear
php artisan config:cache
```

---

## 🔄 Alur Pembayaran

```
Customer submit order
        ↓
GET /order/{id}/status          ← Halaman status pesanan
        ↓
[Tombol "Bayar Sekarang" muncul jika payment_status = unpaid]
        ↓
GET /order/{id}/pay             ← Halaman konfirmasi pembayaran
        ↓
POST /order/{id}/pay/token      ← AJAX: server buat Snap token via Midtrans API
        ↓
[Midtrans Snap popup terbuka]   ← Customer pilih metode & bayar
        ↓
[Midtrans kirim webhook]
POST /payment/notification      ← Server terima notifikasi, update order
        ↓
GET /order/{id}/status          ← Customer redirect ke status (via onSuccess callback)
```

---

## 📡 Webhook Handler

Endpoint: `POST /payment/notification`

Midtrans mengirim notifikasi ke endpoint ini setiap kali status transaksi berubah.

### Mapping Status Midtrans → Order

| Midtrans Status | Fraud Status | Order Status | Payment Status |
|-----------------|--------------|--------------|----------------|
| `capture`       | `accept`     | `confirmed`  | `paid`         |
| `settlement`    | -            | `confirmed`  | `paid`         |
| `pending`       | -            | (tidak berubah) | `unpaid`    |
| `cancel`        | -            | `cancelled`  | `unpaid`       |
| `deny`          | -            | `cancelled`  | `unpaid`       |
| `expire`        | -            | `cancelled`  | `unpaid`       |
| `refund`        | -            | (tidak berubah) | `refunded`  |
| `capture`       | `challenge`  | (tidak berubah) | `unpaid`   |

### Keamanan Webhook

Midtrans memverifikasi webhook dengan **signature key**:
```
SHA512(order_id + status_code + gross_amount + server_key)
```

Library `midtrans/midtrans-php` otomatis memverifikasi ini via `new Notification()`.

---

## 🧪 Testing di Sandbox

### Test Cards

| Kartu | Nomor | CVV | Expiry | Hasil |
|-------|-------|-----|--------|-------|
| Visa  | `4811 1111 1111 1114` | `123` | `01/25` | Success |
| Visa  | `4911 1111 1111 1113` | `123` | `01/25` | Failure |
| Mastercard | `5211 1111 1111 1117` | `123` | `01/25` | Success |

### Test GoPay / QRIS

Di Sandbox, semua pembayaran GoPay/QRIS otomatis **pending** → perlu di-trigger manual:

1. Buka Midtrans Dashboard Sandbox
2. **Transactions** → cari transaksi
3. Klik **Accept** untuk simulate settlement

### Simulate Webhook Lokal

```bash
# Install Midtrans CLI (opsional)
# Atau gunakan curl untuk simulate webhook:

curl -X POST http://localhost:8000/payment/notification \
  -H "Content-Type: application/json" \
  -d '{
    "transaction_time": "2024-01-01 12:00:00",
    "transaction_status": "settlement",
    "transaction_id": "test-transaction-id",
    "status_message": "midtrans payment notification",
    "status_code": "200",
    "signature_key": "...",
    "payment_type": "credit_card",
    "order_id": "AYAM-1-1234567890",
    "merchant_id": "G123456789",
    "gross_amount": "25000.00",
    "fraud_status": "accept",
    "currency": "IDR"
  }'
```

---

## 🔧 Konfigurasi Lanjutan

### Mengaktifkan Production Mode

```env
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_SERVER_KEY=Mid-server-xxxxxxxxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=Mid-client-xxxxxxxxxxxxxxxxxxxx
```

### Disable 3DS (tidak disarankan)

```env
MIDTRANS_IS_3DS=false
```

### Custom Snap Options

Edit `MidtransService::createSnapToken()` untuk menambahkan opsi:

```php
$params = [
    'transaction_details' => [...],
    'customer_details'    => [...],
    'item_details'        => [...],

    // Batasi metode pembayaran yang tersedia
    'enabled_payments' => ['credit_card', 'gopay', 'bank_transfer'],

    // Custom expiry
    'expiry' => [
        'start_time' => date('Y-m-d H:i:s O'),
        'unit'       => 'hours',
        'duration'   => 24,
    ],
];
```

---

## 🐛 Troubleshooting

### "Gagal membuat token pembayaran"

- Cek `MIDTRANS_SERVER_KEY` di `.env` sudah benar
- Pastikan tidak ada spasi di awal/akhir key
- Cek log: `storage/logs/laravel.log`

### Webhook tidak diterima

- Pastikan Notification URL di Midtrans Dashboard sudah benar
- Untuk local: pastikan ngrok aktif dan URL sudah diupdate
- Cek endpoint tidak diblokir CSRF (sudah dikecualikan di `routes/web.php`)
- Cek log: `storage/logs/laravel.log` untuk error

### Order tidak terupdate setelah bayar

- Webhook mungkin belum diterima — cek Midtrans Dashboard → **Transactions** → **Retry Notification**
- Atau trigger manual via Midtrans Dashboard Sandbox

---

## 📊 Admin Monitoring

Setelah setup, admin bisa monitor pembayaran di:

- **`/admin/payments`** — Daftar semua transaksi Midtrans
- **`/admin/payments/{id}`** — Detail transaksi + raw gateway response JSON
- **`/admin/orders`** — Filter by `payment_status=unpaid` untuk order belum bayar
