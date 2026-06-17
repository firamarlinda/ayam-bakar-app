# Panduan Lengkap Pembuatan Use Case Diagram - Ayam Bakarin

Dokumen ini berisi panduan teknis dan penjelasan mendalam untuk membuat Use Case Diagram yang sesuai dengan struktur sistem **Ayam Bakarin**.

---

## 1. Identifikasi Aktor (Actors)

Berdasarkan analisis kode pada [UserRole.php](../app/Enums/UserRole.php) dan [web.php](../routes/web.php), berikut adalah aktor yang terlibat:

| Aktor | Peran & Deskripsi |
| :--- | :--- |
| **Customer** | Pelanggan yang memesan melalui scan QR meja (Tanpa Login). |
| **Staff** | Petugas operasional yang mengelola status pesanan dan meja. |
| **Cashier** | Petugas yang fokus pada transaksi pembayaran (Cash/Digital). |
| **Manager** | Pengelola yang mengatur menu, melihat laporan, dan rating. |
| **Admin** | Super user yang mengelola akun Staff/Manager/Cashier. |
| **Midtrans** | *External System Actor* yang menangani pembayaran otomatis dan notifikasi status transaksi. |

---

## 2. Penjelasan Khusus Aktor: Midtrans (External System)

Dalam Use Case Diagram, Midtrans bukanlah manusia, melainkan sebuah sistem eksternal yang berinteraksi dengan aplikasi kamu. Berikut adalah peran spesifiknya:

### A. Interaksi Utama
1. **Menerima Permintaan Pembayaran**: Saat Customer memilih metode pembayaran digital (VA/QRIS), sistem Ayam Bakarin mengirimkan data transaksi ke Midtrans.
2. **Memproses Transaksi**: Midtrans menyediakan antarmuka (Snap/Core API) bagi Customer untuk menyelesaikan pembayaran di luar kendali langsung aplikasi kita.
3. **Mengirim Notifikasi (Webhook)**: Setelah Customer membayar, Midtrans secara otomatis mengirimkan sinyal "pembayaran sukses" ke server kita melalui endpoint `/payment/notification` (Lihat [PaymentController.php](../app/Http/Controllers/Frontend/PaymentController.php)).

### B. Visualisasi Midtrans dalam Diagram
- **Bentuk**: Biasanya digambarkan sebagai kotak (box) dengan label `<<system>>` atau aktor dengan ikon komputer/sistem untuk membedakannya dari aktor manusia.
- **Arah Garis**:
  - Garis dari **Sistem** ke **Midtrans**: Untuk proses *Request Payment*.
  - Garis dari **Midtrans** ke **Sistem**: Untuk proses *Send Notification* (Update status otomatis).

---

## 3. Daftar Use Case & Penjelasan Mendalam

### A. Area Pelanggan (Customer Facing)
1. **Verifikasi Akses Meja (QR Signature)**
   - **Penjelasan**: Sistem memvalidasi parameter `sig` pada URL untuk memastikan pelanggan benar-benar di lokasi. 
   - **Teknis**: Mengacu pada [TableQrSignatureService.php](../app/Services/TableQrSignatureService.php).
2. **Melihat & Mencari Menu**
   - **Penjelasan**: Menjelajahi kategori menu, melihat harga, dan foto makanan.
3. **Mengelola Keranjang Belanja**
   - **Penjelasan**: Menambah item, mengatur kuantitas, dan melihat estimasi total harga.
4. **Checkout Pesanan**
   - **Penjelasan**: Mengirimkan data pesanan ke database agar diproses dapur.
5. **Melakukan Pembayaran**
   - **Penjelasan**: Proses memilih metode pembayaran (E-Wallet, VA, atau Tunai).
6. **Memberikan Rating & Feedback**
   - **Penjelasan**: Memberikan bintang 1-5 dan komentar untuk menu yang telah dipesan.

### B. Area Operasional & Manajemen (Admin Panel)
1. **Otentikasi (Login/Logout)**
   - **Penjelasan**: Gerbang masuk untuk semua staf restoran ke dashboard.
2. **Manajemen Meja & QR**
   - **Penjelasan**: Menambah meja dan generate QR code unik untuk setiap meja.
3. **Update Status Pesanan**
   - **Penjelasan**: Mengubah status dari `Pending` -> `Cooking` -> `Ready` -> `Completed`.
4. **Manajemen Item Menu**
   - **Penjelasan**: Menambah menu baru, update harga, atau hapus menu (CRUD).
5. **Melihat Laporan Penjualan**
   - **Penjelasan**: Analisis pendapatan harian/bulanan dalam bentuk tabel atau grafik.
6. **Manajemen Pengguna (User Management)**
   - **Penjelasan**: Khusus Admin untuk mengelola akun Staff/Manager/Cashier.

---

## 3. Hubungan Antar Use Case (Relationships)

| Relasi | Contoh Kasus |
| :--- | :--- |
| **<<include>>** | *Checkout Pesanan* wajib melalui *Verifikasi Akses Meja*. |
| **<<include>>** | *Update Status Pesanan* wajib melalui *Login*. |
| **<<extend>>** | *Pembayaran via Midtrans* muncul hanya jika memilih metode digital. |
| **Generalization** | *Admin* mewarisi semua hak akses *Manager*. |

---

## 4. Langkah-Langkah Pengerjaan (How-to-Draw)

Berikut adalah urutan pengerjaan untuk membuat visualisasi diagram:

### Langkah 1: Persiapan Tool
Gunakan tool visualisasi seperti **Draw.io**, **Lucidchart**, atau **StarUML**.

### Langkah 2: Membuat System Boundary
Buat kotak besar di tengah dan beri nama **"Sistem Website Ayam Bakarin"**. Use Case (lingkaran) diletakkan di dalam kotak ini, sedangkan Aktor diletakkan di luar.

### Langkah 3: Menentukan Posisi Aktor
- Letakkan **Customer** di sisi kiri (karena dia pemicu utama pesanan).
- Letakkan **Admin, Manager, Staff, Cashier** di sisi kanan.
- Letakkan **Midtrans** (Sistem Eksternal) di sisi kanan sebagai kotak aktor.

### Langkah 4: Menambahkan Use Case
1. Gambar lingkaran untuk **Verifikasi Akses Meja** di bagian atas.
2. Gambar lingkaran untuk **Melihat Menu**, **Keranjang**, dan **Checkout**.
3. Tarik garis hubung dari **Customer** ke Use Case tersebut.
4. Gambar lingkaran untuk fungsi admin (Manajemen Menu, Laporan, dll).
5. Tarik garis hubung dari aktor yang relevan (Staff, Manager, Admin).

### Langkah 5: Menambahkan Relasi Khusus
1. Tambahkan garis putus-putus dengan panah dan label `<<include>>` dari *Checkout* ke *Verifikasi Akses Meja*.
2. Tambahkan garis pewarisan (panah segitiga kosong) dari *Admin* ke *Manager*.

---

## 5. Tips Teknis Tambahan
- **Keunikan Project**: Tonjolkan fitur **QR Signature**. Ini adalah nilai jual teknis project kamu.
- **Warna**: Berikan warna yang berbeda pada lingkaran Use Case untuk membedakan antara fungsi *Frontend* (Pelanggan) dan *Backend* (Admin).
- **Konsistensi**: Gunakan nama Use Case dengan kata kerja (misal: "Mengelola Menu", bukan "Menu").

---
*Dokumentasi ini dibuat secara otomatis berdasarkan struktur kode Ayam Bakarin.*
