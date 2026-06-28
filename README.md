# E-Inventory: Sistem Manajemen Inventaris Barang

## Deskripsi Singkat
E-Inventory adalah sebuah sistem manajemen inventaris barang berbasis web yang dirancang untuk memudahkan pengelolaan stok barang pada gudang atau toko. Sistem ini mencakup manajemen produk, kategori barang, data supplier, serta pencatatan riwayat transaksi stok (masuk dan keluar) secara real-time. Dibangun dengan arsitektur RESTful API menggunakan Vanilla PHP di sisi backend dan Single Page Application (SPA) menggunakan VueJS 3 serta TailwindCSS di sisi frontend.

---

## Skema Relasi Tabel Database
Berikut adalah skema relasi tabel database yang dirancang menggunakan fitur Designer pada phpMyAdmin:
<img width="674" height="405" alt="Cuplikan layar 2026-06-28 150408" src="https://github.com/user-attachments/assets/e9875212-1de8-46de-9026-552d09084c6d" />

---

## Uji Coba API (Error 401 - Unauthorized)
Sistem ini menggunakan proteksi Bearer Token. Berikut adalah tampilan saat mencoba mengakses endpoint API yang diproteksi lewat Postman tanpa menyertakan token yang valid:
<img width="413" height="227" alt="Cuplikan layar 2026-06-28 150903" src="https://github.com/user-attachments/assets/74385f1c-2296-43f0-b869-ca834011b215" />


---

## Antarmuka Aplikasi

### 1. Halaman Login
Halaman awal untuk autentikasi admin sebelum masuk ke sistem.
<img width="959" height="449" alt="Cuplikan layar 2026-06-28 144840" src="https://github.com/user-attachments/assets/5dc8b310-f300-421d-ace4-65c5f7957de6" />


### 2. Halaman Dashboard Admin
Menampilkan statistik ringkas mengenai total produk, total stok, dan peringatan stok rendah.
<img width="959" height="452" alt="Cuplikan layar 2026-06-28 150020" src="https://github.com/user-attachments/assets/448f3f5e-e2dc-4b3f-a764-f92d3ea54289" />


### 3. Tampilan Form Modal (Tambah/Edit Data)
Formulir interaktif dalam bentuk modal untuk menambah atau mengubah data produk/kategori/supplier.
<img width="958" height="451" alt="Cuplikan layar 2026-06-28 150119" src="https://github.com/user-attachments/assets/ae78d385-11ad-4ebe-bf1b-feacd3335437" />



## Link Demo & Video Presentasi

- **Link Demo Aplikasi:** [Klik di Sini](https://sistemmanajemeninventarisbarangweb2.my.id/)
- **Link Video Presentasi:** [Klik di Sini](https://youtu.be/Nxe7Kwwj_d8?si=8HN7v6y3uL5btDpV)

---
*Dibuat untuk memenuhi tugas studi kasus sistem manajemen inventaris.*
