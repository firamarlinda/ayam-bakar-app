# Project Brief: Ayam Bakarin! QR Table Ordering System

## 1. Project Overview
**Ayam Bakarin!** is an AI-native UI/UX project focused on creating a seamless, mobile-first QR-based table ordering system for a restaurant POS web application. The design targets students and young professionals ("Sobat Tugas"), offering a "Legendary Taste" at "Wallet-Friendly" prices.

## 2. Brand Identity
- **Name:** Ayam Bakarin!
- **Slogan:** "Rasa Bos, Harga Anak Kos." (Boss Taste, Boarding House Prices)
- **Primary Color:** #be1e2d (Deep Red) / #e53935 (Primary Red)
- **Typography:** Plus Jakarta Sans (Modern, Clean, Energetic)
- **Visual Style:** High-fidelity, appetizing food photography, clean cards, and "Gojek-style" tiered categorization.

## 3. Core User Journeys & Screens

### A. Discovery & Onboarding
- **QR Landing Screen (Mobile):** The entry point where users scan a QR code at their table. Requires Name and Phone Number to start ordering without a full account setup.
- **Home & Menu (Desktop/Mobile):** High-impact hero section with clear "Pesan Sekarang" (Order Now) and "Cek Promo" CTAs.

### B. Menu Browsing & Selection
- **Tiered Categorization:** 
    - **Primary Categories:** Makanan (Food) & Minuman (Drinks).
    - **Sub-Categories (Food):** Paket Bundle, Jagoan Utama, Karbo & Sides.
    - **Sub-Categories (Drinks):** Coffee, Non-Coffee.
- **Menu Detail:** Focused view for custom options (e.g., spice level "Level Pedas", add-ons).

### C. Checkout & Payment
- **Cart & Checkout:** Summarizes order with integrated user contact info (fetched from landing). Supports multiple payment methods:
    - **QRIS Payment:** Digital payment flow.
    - **Cashier Payment:** Instructions for manual payment.
- **Payment Success:** Celebratory confirmation screen showing:
    - Order ID & Table Number.
    - Full list of ordered items (Rincian Pesanan).
    - Estimated preparation time (15–20 mins).

### D. Post-Order Experience
- **Order Tracking:** Live status updates (Preparing -> Ready -> Served).

## 4. Design Principles
- **Clarity & Speed:** Large, touch-friendly buttons and clear price tags for quick decision-making.
- **Consistency:** Unified design language across Mobile and Desktop versions.
- **Appetite Appeal:** Use of high-quality, steaming food imagery to drive conversion.
- **Frictionless Entry:** Low barrier to entry by using simple contact fields instead of heavy registration.

## 5. Technical Specification (UI)
- **Framework:** Tailwind CSS for styling.
- **Components:** Custom TopAppBar, BottomNavBar (Mobile), and Sticky TopNavBar (Desktop).
- **Design System:** "Ayam Bakarin Design System" (Mobile) and "Bakaran Core" (Desktop).

## 6. Ringkasan Project — Ayam Bakarin! QR Table Ordering System

Ayam Bakarin! QR Table Ordering System merupakan sebuah sistem pemesanan makanan berbasis web mobile-first yang dirancang untuk membantu proses pemesanan di restoran menjadi lebih cepat, praktis, dan efisien tanpa memerlukan login atau bantuan waiter secara terus-menerus. Sistem ini mengintegrasikan konsep QR Code pada setiap meja sehingga pelanggan dapat langsung melakukan pemesanan menggunakan smartphone mereka.

Alur penggunaan sistem dimulai ketika pelanggan datang ke restoran dan duduk di meja yang tersedia. Pelanggan kemudian melakukan scan QR Code unik pada meja menggunakan perangkat mobile, lalu sistem secara otomatis mengenali nomor meja pelanggan. Setelah itu pelanggan dapat memilih jumlah orang di meja, menentukan jenis pesanan (Dine In atau Takeaway), memilih menu makanan dan minuman, menambahkan catatan pesanan, mengatur jumlah item, hingga melakukan pembayaran menggunakan QRIS atau pembayaran langsung ke kasir.

Sistem ini dirancang menggunakan pendekatan mobile-first karena mayoritas pengguna restoran menggunakan smartphone saat melakukan pemesanan. Selain tampilan mobile, sistem juga mendukung tampilan desktop responsif untuk kebutuhan kasir maupun perangkat tablet restoran. Fokus utama desain adalah menciptakan pengalaman pengguna yang sederhana, cepat, intuitif, dan minim hambatan dengan menghilangkan fitur yang tidak relevan seperti login, profile pengguna, maupun navigasi kompleks.

Fitur utama yang tersedia dalam sistem meliputi:

QR Table Ordering per meja
Pemilihan Dine In dan Takeaway
Pencarian menu (Search Bar)
Detail menu dan catatan pesanan
Add to cart dengan pengaturan quantity
Voucher (opsional)
Pemilihan metode pembayaran
Pembayaran QRIS dan Cashier
Tracking status pesanan secara realtime
Countdown/progress proses pesanan
Responsive design mobile & desktop

Dengan adanya sistem ini, proses pemesanan di restoran menjadi lebih modern, efisien, dan mampu meningkatkan pengalaman pelanggan sekaligus membantu operasional restoran dalam mengelola pesanan secara digital.