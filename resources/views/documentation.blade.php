<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Wedding Book - Documentation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 5px; }
        code { background: #f8f9fa; padding: 2px 4px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">💄 Beauty Wedding Book - Admin Booking System</h1>

        <p>Sistem manajemen booking wedding makeup berbasis Laravel untuk:</p>
        <ul>
            <li>Landing page booking client</li>
            <li>Cek status booking via email / nomor HP</li>
            <li>CMS admin (Paket MUA, Jadwal MUA, Booking)</li>
            <li>Upload & preview bukti transfer</li>
            <li>Dashboard chart + kalender booking</li>
        </ul>

        <p>README ini dibuat agar setup bisa dilakukan dari nol sampai project benar-benar jalan di browser.</p>

        <hr>

        <h2>✨ Fitur Utama</h2>
        <ul>
            <li><strong>Landing Page Public</strong>: booking form, cek status booking, informasi paket</li>
            <li><strong>Admin Authentication</strong>: login/logout admin</li>
            <li><strong>CMS Module</strong>:
                <ul>
                    <li>Paket MUA (CRUD)</li>
                    <li>Jadwal MUA (CRUD)</li>
                    <li>Booking (CRUD + upload bukti transfer)</li>
                </ul>
            </li>
            <li><strong>Business Rule</strong>:
                <ul>
                    <li>Status <code>confirmed</code> hanya bisa dipilih jika bukti transfer tersedia</li>
                </ul>
            </li>
            <li><strong>UI Components</strong>:
                <ul>
                    <li>DataTables</li>
                    <li>Select2</li>
                    <li>Flatpickr</li>
                    <li>SweetAlert2</li>
                </ul>
            </li>
        </ul>

        <hr>

        <h2>🧱 Tech Stack</h2>
        <ul>
            <li><strong>PHP</strong> <code>^8.2</code></li>
            <li><strong>Laravel</strong> <code>^12</code></li>
            <li><strong>Database</strong>: MySQL / MariaDB</li>
            <li><strong>Frontend (Blade)</strong>: Bootstrap 4 + AdminLTE 3</li>
        </ul>

        <hr>

        <h2>✅ Prasyarat Install</h2>
        <p>Pastikan sudah terpasang di mesin lokal:</p>
        <ol>
            <li>PHP 8.2+</li>
            <li>Composer 2+</li>
            <li>MySQL atau MariaDB</li>
            <li>Node.js & npm (opsional, jika ingin build asset custom)</li>
        </ol>

        <p>Cek versi cepat:</p>
        <pre><code>php -v
composer -V
mysql --version
node -v
npm -v</code></pre>

        <hr>

        <h2>📦 Cara Install (Step by Step)</h2>

        <h3>1) Masuk ke folder project</h3>
        <pre><code>cd /Users/macbook/Documents/Pribadi/Project/Laravel/admin-wedding-book</code></pre>

        <h3>2) Install dependency PHP</h3>
        <pre><code>composer install</code></pre>

        <h3>3) Copy file environment</h3>
        <pre><code>cp .env.example .env</code></pre>

        <h3>4) Generate app key</h3>
        <pre><code>php artisan key:generate</code></pre>

        <h3>5) Konfigurasi database di <code>.env</code></h3>
        <pre><code>APP_NAME="Beauty Wedding Book"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_wedding_book
DB_USERNAME=root
DB_PASSWORD=</code></pre>

        <h3>6) Buat database kosong</h3>
        <p>Contoh via MySQL:</p>
        <pre><code>CREATE DATABASE admin_wedding_book;</code></pre>

        <h3>7) Jalankan migrasi</h3>
        <pre><code>php artisan migrate</code></pre>

        <h3>8) Jalankan seeder data awal</h3>
        <pre><code>php artisan db:seed --class=DatabaseSeeder
php artisan db:seed --class=MonthlyBookingDummySeeder</code></pre>

        <h3>9) Buat symbolic link storage (wajib untuk gambar bukti transfer)</h3>
        <pre><code>php artisan storage:link</code></pre>

        <h3>10) Bersihkan cache config (opsional tapi direkomendasikan)</h3>
        <pre><code>php artisan config:clear
php artisan cache:clear</code></pre>

        <hr>

        <h2>▶️ Cara Menjalankan Project</h2>
        <p>Jalankan server Laravel:</p>
        <pre><code>php artisan serve</code></pre>

        <p>Default URL yang muncul:</p>
        <ul>
            <li><code>http://127.0.0.1:8000</code></li>
        </ul>

        <blockquote>
            <p>Buka URL tersebut di browser (Chrome / Edge / Safari).</p>
        </blockquote>

        <hr>

        <h2>🔐 Akun Login Admin (Seeder)</h2>
        <p>Gunakan akun dummy berikut:</p>
        <ul>
            <li><strong>Email</strong>: <code>admin@wedding.com</code></li>
            <li><strong>Password</strong>: <code>admin123</code></li>
        </ul>

        <p>Login page:</p>
        <ul>
            <li><code>http://127.0.0.1:8000/login</code></li>
        </ul>

        <hr>

        <h2>🧭 Alur Cek Cepat Setelah Run</h2>
        <ol>
            <li>Buka landing page <code>/</code></li>
            <li>Isi form booking client lalu submit</li>
            <li>Login admin ke <code>/login</code></li>
            <li>Buka menu <strong>Booking</strong></li>
            <li>Upload bukti transfer pada data booking</li>
            <li>Ubah status ke <code>confirmed</code> (baru bisa jika bukti transfer ada)</li>
            <li>Kembali ke landing page, lakukan <strong>Cek Status Booking</strong> via email/no HP</li>
        </ol>

        <hr>

        <h2>🧪 Command Berguna</h2>
        <p>Jalankan test:</p>
        <pre><code>php artisan test</code></pre>

        <p>Lihat route:</p>
        <pre><code>php artisan route:list</code></pre>

        <p>Reset data (hati-hati, hapus semua data):</p>
        <pre><code>php artisan migrate:fresh --seed
php artisan storage:link</code></pre>

        <hr>

        <h2>🛠 Troubleshooting</h2>

        <h3>1) Gambar bukti transfer tidak tampil</h3>
        <p>Pastikan sudah jalankan:</p>
        <pre><code>php artisan storage:link</code></pre>
        <p>Lalu cek file tersimpan di <code>storage/app/public/transfer-proofs</code>.</p>

        <h3>2) Error koneksi database</h3>
        <ul>
            <li>Cek credential DB di <code>.env</code></li>
            <li>Pastikan service MySQL aktif</li>
            <li>Jalankan ulang:</li>
        </ul>
        <pre><code>php artisan config:clear</code></pre>

        <h3>3) Seeder tidak masuk</h3>
        <p>Jalankan manual:</p>
        <pre><code>php artisan db:seed --class=DatabaseSeeder
php artisan db:seed --class=MonthlyBookingDummySeeder</code></pre>

        <h3>4) Port 8000 sudah dipakai</h3>
        <p>Ganti port:</p>
        <pre><code>php artisan serve --port=8080</code></pre>

        <hr>

        <h2>📂 Struktur Folder Penting</h2>
        <ul>
            <li><code>app/Http/Controllers/Admin</code> → controller CMS</li>
            <li><code>resources/views</code> → Blade pages (landing, dashboard, modules)</li>
            <li><code>database/migrations</code> → skema tabel</li>
            <li><code>database/seeders</code> → data dummy awal</li>
            <li><code>routes/web.php</code> → route aplikasi</li>
        </ul>

        <hr>

        <h2>📝 Catatan Deploy Singkat</h2>
        <p>Untuk deploy production, minimal lakukan:</p>
        <pre><code>composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache</code></pre>

        <p>Pastikan <code>APP_DEBUG=false</code> di production.</p>

        <hr>

        <h2>© Copyright</h2>
        <p>All rights reserved.</p>
        <p><strong>Beauty Wedding Book</strong> © 2026</p>
        <p>Dokumentasi dan identitas project ini disusun untuk kebutuhan internal Beauty Wedding Book.</p>
    </div>
</body>
</html>
