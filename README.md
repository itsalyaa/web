# 🍽️ Rastoran --- Restaurant Management Website

Rastoran adalah aplikasi website sederhana untuk mengelola menu
restoran.
Project ini dibuat menggunakan **PHP Native** dan **MySQL**, dengan
tampilan berbasis **Bootstrap**.

Website ini memiliki fitur login admin, dashboard untuk mengelola menu,
serta halaman publik seperti Home, About, Service, Menu, dan Contact.

------------------------------------------------------------------------

## 🚀 Fitur Utama

### 🔐 Authentication

-   Login Admin
-   Registrasi Admin
-   Logout
-   Session Protection (halaman dashboard hanya bisa diakses jika login)

### 📋 Menu Management (CRUD)

-   Tambah menu (nama, harga, keterangan, kategori)
-   Hapus menu
-   (Opsional: Edit dan upload gambar)

### 📄 Halaman Publik

-   Home (`index.php`)
-   About (`about.php`)
-   Service (`service.php`)
-   Menu (`menu.php`)
-   Contact (`contact.php`)

### ⚙️ Dashboard Admin

-   Melihat seluruh menu
-   Menghapus menu
-   Akses terbatas hanya untuk admin yang login

------------------------------------------------------------------------

## 📁 Struktur Folder

    rastoran/
    │── about.php
    │── contact.php
    │── dashboard.php
    │── db.php
    │── delete_menu.php
    │── form.php
    │── index.php
    │── logout.php
    │── menu.php
    │── save_menu.php
    │── service.php
    │── signin.php
    │── signup.php
    │── signup_process.php
    │── assets/    (opsional)
    └── README.md

------------------------------------------------------------------------

## 🛠️ Teknologi

-   PHP Native
-   MySQL
-   Bootstrap 5
-   HTML / CSS
-   Font Awesome

------------------------------------------------------------------------

## ⚙️ Cara Instalasi

### 1️⃣ Clone Repository

``` bash
git clone https://github.com/username/rastoran.git
cd rastoran
```

### 2️⃣ Import Database

1.  Buka **phpMyAdmin**
2.  Buat database, misalnya: `rastoran_db`
3.  Import file SQL (jika tersedia)

### 3️⃣ Sesuaikan Konfigurasi Database

Edit file `db.php`:

``` php
$conn = mysqli_connect("localhost", "root", "", "rastoran_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
```

### 4️⃣ Jalankan Proyek

Jika menggunakan XAMPP, buka di browser:

    http://localhost/rastoran/

------------------------------------------------------------------------

## 👤 Login Admin

Daftar akun admin melalui:

    /signup.php

Lalu login melalui:

    /signin.php

------------------------------------------------------------------------

## 💡 Rencana Pengembangan (Optional)

-   Upload gambar menu
-   Edit menu
-   Mode gelap (dark mode)
-   Dashboard statistik
-   API JSON untuk aplikasi mobile
-   Role Super Admin

------------------------------------------------------------------------

## 📄 License

https://htmlcodex.com/license

Project ini bebas digunakan untuk belajar atau pengembangan pribadi.

------------------------------------------------------------------------

## 👨‍💻 Author

Dibuat oleh Arya --- untuk latihan ✨
