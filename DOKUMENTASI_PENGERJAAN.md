# Dokumentasi Pengerjaan — SmartInventory System

Dokumentasi ini mencatat seluruh langkah pemeriksaan kode, pembuatan database, serta verifikasi yang telah dilakukan pada proyek **Enterprise System UAS**.

---

## 1. Pemeriksaan Kode Proyek

Dilakukan pengecekan terhadap 3 file utama di direktori proyek:

- **`koneksi.php`**
  - Menggunakan ekstensi `mysqli` untuk terhubung ke MySQL Laragon (`host: localhost`, `user: root`, `pass: ""`).
  - Nama database yang dituju: `smartinventory_db`.
- **`api.php`**
  - Menyediakan endpoint REST API (`GET`, `POST`, `DELETE`) dengan format JSON.
  - Menggunakan tabel `products` dengan kolom: `id`, `sku`, `name`, `category`, `stock`, `min_stock`, `buy_price`, `sell_price`, `unit`.
  - Menggunakan view `view_stok_kritis` untuk filter `?view=kritis`.
- **`index.html`**
  - Antarmuka frontend berbasis Tailwind CSS & Chart.js yang berkomunikasi dengan `api.php` untuk menampilkan daftar produk, stok kritis, form tambah/edit produk, dan hapus produk.

---

## 2. Pembuatan File Database (`smartinventory_db.sql`)

Dibuat file SQL di `smartinventory_db.sql` yang berisi:

1. **Pembuatan Database**: `smartinventory_db` dengan charset `utf8mb4` (`utf8mb4_unicode_ci`).
2. **Pembuatan Tabel `products`**:
   - `id` (`INT AUTO_INCREMENT PRIMARY KEY`)
   - `sku` (`VARCHAR(50) NOT NULL UNIQUE`)
   - `name` (`VARCHAR(255) NOT NULL`)
   - `category` (`VARCHAR(100) NOT NULL`)
   - `stock` (`INT NOT NULL DEFAULT 0`)
   - `min_stock` (`INT NOT NULL DEFAULT 5`)
   - `buy_price` (`DECIMAL(15, 2) NOT NULL DEFAULT 0.00`)
   - `sell_price` (`DECIMAL(15, 2) NOT NULL DEFAULT 0.00`)
   - `unit` (`VARCHAR(50) NOT NULL DEFAULT 'Pcs'`)
   - `created_at` & `updated_at` (`TIMESTAMP`)
3. **Pembuatan View `view_stok_kritis`**:
   - Menampilkan produk dengan kondisi `stock <= min_stock` diurutkan berdasarkan `stock` terkecil.
4. **Data Contoh (Sample Data)**:
   - 6 data produk awal (kategori *Sembako* dan *Minuman*), termasuk beberapa produk dengan stok kritis untuk pengujian tampilan.

---

## 3. Import & Verifikasi Database di MySQL

- File `smartinventory_db.sql` telah di-import langsung ke MySQL Laragon (`mysql -u root`).
- Hasil verifikasi query:
  - Tabel `products` berhasil diakses (`total_products: 11`).
  - View `view_stok_kritis` berhasil diakses (`total_kritis: 5`).
