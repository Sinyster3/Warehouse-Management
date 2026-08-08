# 📦 Warehouse Management System

Warehouse Management System adalah aplikasi web sederhana untuk membantu pengelolaan stok barang dan memantau pergerakan barang masuk maupun keluar.

Aplikasi ini dibuat sebagai bagian dari **Technical Challenge** dengan menerapkan sistem role-based access untuk dua jenis pengguna, yaitu **Admin** dan **Management**.

---

## 🚀 Features

### 👨‍💻 Admin
Admin memiliki akses untuk mengelola data dan transaksi gudang.

- 📊 Dashboard stok barang
- 📦 Melihat data produk
- ➕ Menambahkan produk
- ✏️ Mengubah data produk
- 🗑️ Menghapus produk
- 📥 Mencatat barang masuk
- 📤 Mencatat barang keluar
- 📋 Melihat Activity Log
- 🔐 Login dan Logout

### 👔 Management
Management memiliki akses untuk memantau aktivitas gudang.

- 📊 Melihat Dashboard
- 📋 Melihat Activity Log
- 🔐 Login dan Logout
- 👁️ Tidak dapat melakukan perubahan data atau transaksi

---

## 📊 Dashboard

Dashboard menampilkan informasi utama mengenai kondisi gudang, yaitu:

- Total Produk
- Total Stock
- Barang Masuk Hari Ini
- Barang Keluar Hari Ini
- Aktivitas Transaksi Terbaru

Dashboard membantu pengguna mendapatkan gambaran kondisi stok secara cepat.

![Dashboard](./public/screenshots/dashboard.png)

---

## 📦 Product Management

Admin dapat mengelola data produk yang terdiri dari:

- Kode Produk
- Nama Produk
- Stock
- Unit

![Products](./public/screenshots/product.png)

---

## 📥 Stock In

Fitur Stock In digunakan untuk mencatat barang yang masuk ke gudang.

Proses:

1. Memilih produk
2. Memasukkan jumlah barang
3. Menambahkan catatan jika diperlukan
4. Menyimpan transaksi
5. Sistem otomatis menambahkan jumlah stock
6. Transaksi tercatat pada Activity Log

---

## 📤 Stock Out

Fitur Stock Out digunakan untuk mencatat barang yang keluar dari gudang.

Proses:

1. Memilih produk
2. Memasukkan jumlah barang
3. Menambahkan catatan jika diperlukan
4. Menyimpan transaksi
5. Sistem otomatis mengurangi stock
6. Transaksi tercatat pada Activity Log

Sistem juga melakukan validasi agar jumlah barang yang keluar tidak melebihi stock yang tersedia.

---

## 📋 Activity Log

Activity Log digunakan untuk melihat riwayat pergerakan barang.

Informasi yang ditampilkan:

- Tanggal transaksi
- Produk
- Jenis transaksi
- Jumlah barang
- User
- Catatan

Jenis transaksi terdiri dari:

- 🟢 IN — Barang Masuk
- 🔴 OUT — Barang Keluar

![Activity Log](./public/screenshots/activity-log.png)

---

## 🔐 Role & Access

| Fitur | Admin | Management |
|---|:---:|:---:|
| Dashboard | ✅ | ✅ |
| Lihat Produk | ✅ | ✅  |
| Barang Masuk | ✅ | ❌ |
| Barang Keluar | ✅ | ❌ |
| Activity Log | ✅ | ✅ |

---

## 🛠️ Tech Stack

### Backend
- PHP
- Laravel 10

### Frontend
- Vue.js 3
- Inertia.js
- Tailwind CSS

### Database
- MySQL

### Development Tools
- Vite
- NPM
- Composer
- Git

---

## 📁 Project Structure

```text
warehouse-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   └── js/
│       ├── Components/
│       ├── Layouts/
│       └── Pages/
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── public/
├── storage/
├── package.json
├── composer.json
├── tailwind.config.js
└── vite.config.js