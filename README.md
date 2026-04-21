# Sistem Informasi Posyandu

Project ini adalah aplikasi web sederhana berbasis Laravel yang digunakan untuk mengelola data bayi di posyandu.

---

## Fitur yang ada
- Tambah data bayi
- Lihat daftar data bayi
- Edit data bayi
- Hapus data bayi

---

## Data yang disimpan
- Nama bayi
- NIK
- Nama ibu
- Tanggal lahir
- Jenis kelamin
- Panjang badan
- Berat badan

---

## Teknologi yang dipakai
- Laravel
- PHP
- MySQL (phpMyAdmin)
- Bootstrap (untuk merapihkan dan mempercantik tampilan)

---

## Cara menjalankan project

1. Clone repository dari GitHub
2. Masuk ke folder project
3. Install dependency Laravel:
   composer install

4. Copy file .env:
   cp .env.example .env

5. Atur database di file .env (sesuaikan dengan MySQL di XAMPP)

6. Jalankan migration:
   php artisan migrate

7. Jalankan server:
   php artisan serve

8. Buka di browser:
   http://127.0.0.1:8000

---

## Catatan penting
- Pastikan XAMPP (Apache & MySQL) sudah aktif sebelum menjalankan project
- Pastikan database sudah dibuat di phpMyAdmin

---

## Dibuat oleh
Chairunnisa Prasanti