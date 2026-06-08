# E-Inventory: Sistem Manajemen Inventaris Barang

## Deskripsi Singkat
E-Inventory adalah sebuah sistem manajemen inventaris barang berbasis web yang dirancang untuk memudahkan pengelolaan stok barang pada gudang atau toko. Sistem ini mencakup manajemen produk, kategori barang, data supplier, serta pencatatan riwayat transaksi stok (masuk dan keluar) secara real-time. Dibangun dengan arsitektur RESTful API menggunakan Vanilla PHP di sisi backend dan Single Page Application (SPA) menggunakan VueJS 3 serta TailwindCSS di sisi frontend.

---

## Skema Relasi Tabel Database
Berikut adalah skema relasi tabel database yang dirancang menggunakan fitur Designer pada phpMyAdmin:

![Skema Relasi Database](https://via.placeholder.com/800x400.png?text=Screenshot+Skema+Relasi+Database+phpMyAdmin)
*(Silakan ganti link di atas dengan screenshot Desainer database phpMyAdmin Anda)*

---

## Uji Coba API (Error 401 - Unauthorized)
Sistem ini menggunakan proteksi Bearer Token. Berikut adalah tampilan saat mencoba mengakses endpoint API yang diproteksi lewat Postman tanpa menyertakan token yang valid:

![Uji Coba API Gagal](https://via.placeholder.com/800x400.png?text=Screenshot+Postman+Error+401+Unauthorized)
*(Silakan ganti link di atas dengan screenshot Postman Anda saat mendapatkan Error 401)*

---

## Antarmuka Aplikasi

### 1. Halaman Login
Halaman awal untuk autentikasi admin sebelum masuk ke sistem.
![Halaman Login](https://via.placeholder.com/800x400.png?text=Screenshot+Halaman+Login)

### 2. Halaman Dashboard Admin
Menampilkan statistik ringkas mengenai total produk, total stok, dan peringatan stok rendah.
![Halaman Dashboard](https://via.placeholder.com/800x400.png?text=Screenshot+Halaman+Dashboard)

### 3. Tampilan Form Modal (Tambah/Edit Data)
Formulir interaktif dalam bentuk modal untuk menambah atau mengubah data produk/kategori/supplier.
![Form Modal](https://via.placeholder.com/800x400.png?text=Screenshot+Form+Modal+Tambah+Edit)

### 4. Visualisasi Data pada Tabel (TailwindCSS)
Tampilan data dalam bentuk tabel yang rapi dan responsif menggunakan utilitas TailwindCSS.
![Visualisasi Data Tabel](https://via.placeholder.com/800x400.png?text=Screenshot+Tabel+Data+TailwindCSS)

---

## Petunjuk Instalasi

### Prasyarat
- XAMPP (Apache & MySQL)
- Node.js & NPM

### Langkah-langkah Menjalankan Proyek:

#### 1. Persiapan Backend (PHP)
- Pindahkan folder `Sistem Manajemen Inventaris Barang` ke direktori `C:\xampp\htdocs\`.
- Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
- Buka browser dan akses `http://localhost/phpmyadmin`.
- Buat database baru bernama `inventory_db`.
- Import file `backend/database.sql` ke dalam database tersebut.
- Backend dapat diakses melalui URL: `http://localhost/Sistem%20Manajemen%20Inventaris%20Barang/backend/`.

#### 2. Persiapan Frontend (VueJS)
- Buka terminal/command prompt.
- Masuk ke direktori frontend:
  ```bash
  cd "C:\xampp\htdocs\Sistem Manajemen Inventaris Barang\frontend"
  ```
- Install dependencies:
  ```bash
  npm install
  ```
- Jalankan server development:
  ```bash
  npm run dev
  ```
- Aplikasi akan berjalan di `http://localhost:3000`.

---

## Link Demo & Video Presentasi

- **Link Demo Aplikasi:** [Klik di Sini](https://example.com/demo)
- **Link Video Presentasi:** [Klik di Sini](https://youtube.com/watch?example)

---
*Dibuat untuk memenuhi tugas studi kasus sistem manajemen inventaris.*
