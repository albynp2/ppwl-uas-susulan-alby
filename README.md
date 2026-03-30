# 💄 Beauty Wedding Book - Admin Booking System

Sistem manajemen booking wedding makeup berbasis Laravel untuk:
- Landing page booking client
- Cek status booking via email / nomor HP
- CMS admin (Paket MUA, Jadwal MUA, Booking)
- Upload & preview bukti transfer
- Dashboard chart + kalender booking
s
README ini dibuat agar setup bisa dilakukan dari nol sampai project benar-benar jalan di browser.

---

## ✨ Fitur Utama

- **Landing Page Public**: booking form, cek status booking, informasi paket
- **Admin Authentication**: login/logout admin
- **CMS Module**:
	- Paket MUA (CRUD)
	- Jadwal MUA (CRUD)
	- Booking (CRUD + upload bukti transfer)
- **Business Rule**:
	- Status `confirmed` hanya bisa dipilih jika bukti transfer tersedia
- **UI Components**:
	- DataTables
	- Select2
	- Flatpickr
	- SweetAlert2

---

## 🧱 Tech Stack

- **PHP** `^8.2`
- **Laravel** `^12`
- **Database**: MySQL / MariaDB
- **Frontend (Blade)**: Bootstrap 4 + AdminLTE 3

---

## ✅ Prasyarat Install

Pastikan sudah terpasang di mesin lokal:

1. PHP 8.2+
2. Composer 2+
3. MySQL atau MariaDB
4. Node.js & npm (opsional, jika ingin build asset custom)

Cek versi cepat:

```bash
php -v
composer -V
mysql --version
node -v
npm -v
```

---

## 📦 Cara Install (Step by Step)

### 1) Masuk ke folder project

```bash
cd /Users/macbook/Documents/Pribadi/Project/Laravel/admin-wedding-book
```

### 2) Install dependency PHP

```bash
composer install
```

### 3) Copy file environment

```bash
cp .env.example .env
```

### 4) Generate app key

```bash
php artisan key:generate
```

### 5) Konfigurasi database di `.env`

Edit bagian berikut:

```env
APP_NAME="Beauty Wedding Book"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_wedding_book
DB_USERNAME=root
DB_PASSWORD=
```

### 6) Buat database kosong

Contoh via MySQL:

```sql
CREATE DATABASE admin_wedding_book;
```

### 7) Jalankan migrasi

```bash
php artisan migrate
```

### 8) Jalankan seeder data awal

```bash
php artisan db:seed --class=DatabaseSeeder
php artisan db:seed --class=MonthlyBookingDummySeeder
```

### 9) Buat symbolic link storage (wajib untuk gambar bukti transfer)

```bash
php artisan storage:link
```

### 10) Bersihkan cache config (opsional tapi direkomendasikan)

```bash
php artisan config:clear
php artisan cache:clear
```

---

## ▶️ Cara Menjalankan Project

Jalankan server Laravel:

```bash
php artisan serve
```

Default URL yang muncul:

- `http://127.0.0.1:8000`

> Buka URL tersebut di browser (Chrome / Edge / Safari).

---

## 🔐 Akun Login Admin (Seeder)

Gunakan akun dummy berikut:

- **Email**: `admin@wedding.com`
- **Password**: `admin123`

Login page:

- `http://127.0.0.1:8000/login`

---

## 🧭 Alur Cek Cepat Setelah Run

1. Buka landing page `/`
2. Isi form booking client lalu submit
3. Login admin ke `/login`
4. Buka menu **Booking**
5. Upload bukti transfer pada data booking
6. Ubah status ke `confirmed` (baru bisa jika bukti transfer ada)
7. Kembali ke landing page, lakukan **Cek Status Booking** via email/no HP

---

## 🧪 Command Berguna

Jalankan test:

```bash
php artisan test
```

Lihat route:

```bash
php artisan route:list
```

Reset data (hati-hati, hapus semua data):

```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

---

## 🛠 Troubleshooting

### 1) Gambar bukti transfer tidak tampil

Pastikan sudah jalankan:

```bash
php artisan storage:link
```

Lalu cek file tersimpan di `storage/app/public/transfer-proofs`.

### 2) Error koneksi database

- Cek credential DB di `.env`
- Pastikan service MySQL aktif
- Jalankan ulang:

```bash
php artisan config:clear
```

### 3) Seeder tidak masuk

Jalankan manual:

```bash
php artisan db:seed --class=DatabaseSeeder
php artisan db:seed --class=MonthlyBookingDummySeeder
```

### 4) Port 8000 sudah dipakai

Ganti port:

```bash
php artisan serve --port=8080
```

---

## 📂 Struktur Folder Penting

- `app/Http/Controllers/Admin` → controller CMS
- `resources/views` → Blade pages (landing, dashboard, modules)
- `database/migrations` → skema tabel
- `database/seeders` → data dummy awal
- `routes/web.php` → route aplikasi

---

## 📝 Catatan Deploy Singkat

Untuk deploy production, minimal lakukan:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan `APP_DEBUG=false` di production.

---

## © Copyright

All rights reserved.

**Beauty Wedding Book** © 2026

Dokumentasi dan identitas project ini disusun untuk kebutuhan internal Beauty Wedding Book.
