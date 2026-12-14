# SIPENA - Sistem Informasi Perpustakaan Nusantara 

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" style="margin-right: 8px;" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" style="margin-right: 8px;" alt="MySQL" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" style="margin-right: 8px;" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" style="margin-right: 8px;" alt="CSS3" />
  <img src="https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" style="margin-right: 8px;" alt="Bootstrap" />
</p>

---

## Deskripsi 

**SIPENA (Sistem Informasi Perpustakaan Nusantara)** adalah solusi manajemen perpustakaan modern berbasis web yang dirancang untuk mendigitalisasi dan menyederhanakan alur kerja administrasi perpustakaan. Platform ini menjembatani interaksi antara pengelola perpustakaan (pustakawan) dan pemustaka (anggota) dalam sebuah ekosistem digital yang efisien, transparan, dan mudah digunakan.

Melalui sistem ini, proses manual pencatatan buku, verifikasi anggota, serta lalu lintas transaksi peminjaman dan pengembalian dapat diotomatisasi secara komprehensif. Dengan pemisahan hak akses antara portal **Admin** dan portal **Member**, SIPENA memastikan kontrol inventaris terlindungi optimal sembari memberikan pengalaman eksplorasi katalog yang nyaman bagi seluruh anggota.

---

## Fitur Utama 

*   ### **Manajemen Katalog Buku Terpusat (CRUD)**
    *   ⚡ Tambah, edit, perbarui, dan hapus koleksi buku pustaka dengan alur kerja yang ringkas.
    *   ⚡ Pengelolaan metadata buku secara mendalam untuk mempermudah kurasi pustaka.

*   ### **Sirkulasi Peminjaman & Pengembalian Otomatis**
    *   ⚡ Pencatatan transaksi peminjaman buku oleh anggota secara terintegrasi.
    *   ⚡ Log monitoring pengembalian buku guna melacak ketersediaan stok buku secara berkala.

*   ### **Tata Kelola Data Anggota (Member Management)**
    *   ⚡ Manajemen direktori akun anggota terdaftar dalam satu dashboard.
    *   ⚡ Hak akses penuh administrator untuk mengontrol, meninjau, dan menghapus akun member.

*   ### **Portal Eksplorasi Khusus Member**
    *   ⚡ Tampilan katalog buku interaktif yang responsif dan ramah pengguna.
    *   ⚡ Halaman detail buku terperinci guna mempercepat pemustaka menemukan referensi bacaan yang tepat.

---

## Tech Stack 

*   🔹 **Bahasa Pemrograman Utama**: [PHP](https://www.php.net/) (Native Web Engine)
*   🔹 **Database Relasional**: [MySQL](https://www.mysql.com/) / MariaDB
*   🔹 **Frontend & UI**: HTML5, CSS3, & Bootstrap (Responsive Component Library)
*   🔹 **Lingkungan Server Web**: Apache Web Server (XAMPP / Laragon / PHP Built-in Server)

---

## Instalasi & Menjalankan 

Ikuti langkah-langkah praktis berikut untuk menguji dan menjalankan SIPENA di lingkungan lokal komputer Anda:

### 1. Clone Repositori
Buka terminal/CMD Anda dan jalankan perintah:
```bash
git clone https://github.com/dnniskrn12/SIPENA
```

### 2. Masuk ke Direktori Proyek
```bash
cd SIPENA
```

### 3. Konfigurasi Lingkungan Lokal (Database)
1. Pindahkan folder proyek **SIPENA** ke dalam folder web server lokal Anda:
   * **XAMPP**: `C:/xampp/htdocs/SIPENA`
   * **Laragon**: `C:/laragon/www/SIPENA`
2. Buka **phpMyAdmin** melalui browser (`http://localhost/phpmyadmin`).
3. Buat database baru bernama `sipena` (atau sesuaikan dengan file skema SQL jika tersedia).
4. Pastikan kredensial koneksi database (host, user, password, database) pada file koneksi PHP proyek sudah sesuai dengan pengaturan server lokal Anda.

### 4. Jalankan Proyek
* **Cara A (Melalui Web Server XAMPP/Laragon):**
  Pastikan modul Apache & MySQL sudah dalam status **Running**, kemudian buka browser favorit Anda dan akses:
  ```text
  http://localhost/SIPENA
  ```
* **Cara B (Melalui PHP Built-in Server):**
  Jalankan perintah ini langsung dari direktori proyek:
  ```bash
  php -S localhost:8000
  ```
  Lalu buka tautan `http://localhost:8000` pada web browser Anda.

---

README.md ini dihasilkan secara otomatis oleh [README.MD Generator](https://github.com/emRival) — dibuat dengan ❤️ oleh [emRival](https://github.com/emRival)
