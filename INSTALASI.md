# Panduan Instalasi Sistem Website Travel Umroh Laravel

## Daftar Isi
1. [Prasyarat Sistem](#prasyarat-sistem)
2. [Langkah-Langkah Instalasi](#langkah-langkah-instalasi)
3. [Konfigurasi Database](#konfigurasi-database)
4. [Konfigurasi Aplikasi](#konfigurasi-aplikasi)
5. [Instalasi Dependencies](#instalasi-dependencies)
6. [Setting Folder](#setting-folder)
7. [Import Database](#import-database)
8. [Testing Aplikasi](#testing-aplikasi)
9. [Troubleshooting](#troubleshooting)
10. [User Default](#user-default)

## Prasyarat Sistem
Pastikan server/hosting Anda memiliki spesifikasi berikut:
- **PHP**: versi 8.0 atau lebih tinggi
- **Database**: MySQL 5.7 atau MariaDB 10.3
- **Web Server**: Apache atau Nginx
- **Composer**: untuk manajemen dependencies
- **Git** (opsional)

### Spesifikasi Minimum
- RAM: 512MB
- HDD: 1GB space kosong
- SSL/TLS (disarankan untuk produksi)

## Langkah-Langkah Instalasi

### 1. Ekstrak File
```
- Ekstrak file source code ke folder project Anda
- Contoh: C:\xampp\htdocs\umroh atau /var/www/html/umroh
```

### 2. Buka Command Prompt/Terminal
```
Buka terminal/command prompt di folder project Anda
```

### 3. Instalasi Dependencies Laravel
```
composer install
```
atau jika ingin install tanpa development dependencies:
```
composer install --no-dev --optimize-autoloader
```

### 4. Copy File Environment
```
Copy file .env.example menjadi .env
```
Di Windows:
```
copy .env.example .env
```
Di Linux/Mac:
```
cp .env.example .env
```

## Konfigurasi Database

### 1. Buat Database Baru
- Buka phpMyAdmin atau tools database Anda
- Buat database baru (contoh: `umroh_travel`)
- Catat nama database, username, dan password

### 2. Edit File .env
Buka file `.env` dan ubah konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umroh_travel
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

### 3. Generate Application Key
```
php artisan key:generate
```

## Konfigurasi Aplikasi

### 1. Setting Nama Aplikasi
Di file `.env`, Anda bisa mengatur:
```
APP_NAME="Nama Travel Anda"
APP_URL=http://localhost/umroh
```

### 2. Setting Email (jika diperlukan)
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
```

## Instalasi Dependencies

### 1. Instal Dependencies Frontend (jika diperlukan)
```
npm install
npm run build
```
atau
```
yarn install
yarn build
```

### 2. Publish Laravel Assets
```
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

## Setting Folder

### 1. Hak Akses Folder
Pastikan folder berikut memiliki hak akses yang benar:
```
storage/ - CHMOD 775
bootstrap/cache/ - CHMOD 775
public/ - CHMOD 755
```

Di Linux/Mac:
```
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 755 public
```

### 2. Buat Storage Link
```
php artisan storage:link
```

## Import Database

### 1. Import File Database
Ada 2 cara untuk import database:

**Cara 1: Menggunakan phpMyAdmin**
- Buka phpMyAdmin
- Pilih database Anda
- Klik tab "Import"
- Pilih file database (umroh_database.sql) yang ada di folder
- Klik "Go"

**Cara 2: Menggunakan Command Line**
```
mysql -u your_username -p your_database_name < umroh_database.sql
```

## Testing Aplikasi

### 1. Jalankan Migration (jika diperlukan)
```
php artisan migrate --force
```

### 2. Jalankan Seeder (jika diperlukan)
```
php artisan db:seed
```

### 3. Jalankan Aplikasi Development
```
php artisan serve
```
Kemudian buka browser di http://127.0.0.1:8000

### 4. Testing di Web Server
- Pastikan folder `public` sebagai document root
- Akses http://domain-anda.com (untuk hosting)
- Akses http://localhost/nama-folder/public (untuk localhost)

## Troubleshooting

### 1. Error: Class 'X' not found
```
Solusi: Jalankan kembali composer install
```

### 2. Error: SQLSTATE[HY000] [2002] Connection refused
```
Solusi: Cek konfigurasi database di .env
```

### 3. Error: The stream or file "/storage/logs/laravel.log" could not be opened
```
Solusi: Periksa hak akses folder storage/
```

### 4. Error: Maximum execution time exceeded
```
Solusi: Tambahkan di php.ini:
max_execution_time = 300
memory_limit = 512M
```

### 5. Error: TokenMismatchException
```
Solusi: Clear cache dan session:
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

### 6. SSL Error saat composer install
```
Solusi:
composer config -g --unset repos.packagist
composer clear-cache
```

## User Default

### Akun Admin Default
```
Email: admin@umroh.com
Password: password123
```
*Segera ganti password setelah login pertama*

### Hak Akses
- Full access ke semua fitur admin
- Manajemen paket, jamaah, blog, galeri
- Dashboard statistik
- Manajemen pengguna

## Konfigurasi Tambahan

### 1. Setting SMTP Email (Opsional)
Untuk mengirim email notifikasi, konfigurasi SMTP di `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email@domain.com
MAIL_PASSWORD=password
```

### 2. Setting API Keys (Jika diperlukan)
```
GOOGLE_MAPS_API_KEY=your_api_key
GOOGLE_ANALYTICS_ID=your_tracking_id
```

### 3. Backup dan Cron Job
Tambahkan cron job untuk backup otomatis (production):
```
0 2 * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Optimasi Produksi

### 1. Optimasi Aplikasi
```
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Security Check
- Pastikan file .env tidak dapat diakses publik
- Gunakan .htaccess di folder public
- Aktifkan HTTPS di produksi

### 3. Performance
- Gunakan caching (Redis/Database)
- Optimize gambar dan assets
- Gunakan CDN untuk static files

## Dukungan

Jika mengalami masalah selama instalasi, silakan hubungi:

- **Email**: support@umroh-app.com
- **WhatsApp**: +62 XXXX XXXX XXXX
- **Catatan**: Kirimkan error message lengkap dan spesifikasi server Anda

---

**Catatan Penting:**
- Simpan file .env dengan aman dan jangan dishare
- Backup file sebelum melakukan update
- Gunakan SSL untuk keamanan data transaksi
- Lakukan backup database secara rutin

**Lisensi:**
Produk ini adalah lisensi satu kali pakai. Tidak diperkenankan untuk didistribusikan atau dijual kembali. Hak cipta dilindungi oleh undang-undang.

---

*Panduan Instalasi Sistem Website Travel Umroh Laravel v1.0*  
*Terakhir diperbarui: Oktober 2025*