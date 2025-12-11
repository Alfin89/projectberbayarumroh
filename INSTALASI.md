# Panduan Instalasi Sistem Website Travel Umroh Laravel

## Ringkasan Instalasi
Berikut adalah langkah-langkah instalasi yang disederhanakan untuk pengguna baru:

### 1. Persiapan Awal
- Pastikan PHP 8.0+, Composer, MySQL sudah terinstal
- Ekstrak file ke folder project (contoh: `C:\xampp\htdocs\umroh`)

### 2. Instalasi Dependencies
Buka terminal/command prompt di folder project dan jalankan:
```bash
composer install
```

### 3. Konfigurasi Aplikasi
- Copy file `.env.example` menjadi `.env`:
```bash
copy .env.example .env
```

### 4. Konfigurasi Database
- Buat database baru di phpMyAdmin (contoh: `umroh_travel`)
- Edit file `.env`, ubah konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umroh_travel
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Setting Folder Permission
```bash
php artisan storage:link
```

### 7. Jalankan Migrasi dan Seeder
**UNTUK INSTALASI PERTAMA KALI:**
```bash
php artisan migrate --seed
```

**JIKA INGIN INSTALL ULANG DI LAPTOP LAIN ATAU DATABASE BARU:**
```bash
php artisan migrate:fresh --seed
```

## Panduan Rinci

### Persyaratan Sistem
- PHP: versi 8.0 atau lebih tinggi
- Database: MySQL 5.7 atau MariaDB 10.3
- Web Server: Apache atau Nginx
- Composer: untuk manajemen dependencies

### Langkah-Langkah Instalasi Lengkap

#### 1. Siapkan File Project
- Ekstrak file source code ke folder project Anda
- Contoh: `C:\xampp\htdocs\umroh` atau `/var/www/html/umroh`
- Buka terminal/command prompt di folder project Anda

#### 2. Install Dependencies Laravel
```bash
composer install
```
atau jika ingin install tanpa development dependencies:
```bash
composer install --no-dev --optimize-autoloader
```

#### 3. Copy File Environment
Copy file `.env.example` menjadi `.env`:
- Di Windows: `copy .env.example .env`
- Di Linux/Mac: `cp .env.example .env`

#### 4. Konfigurasi Database

##### Membuat Database Baru
- Buka phpMyAdmin atau tools database Anda
- Buat database baru (contoh: `umroh_travel`)
- Catat nama database, username, dan password

##### Edit File .env
Buka file `.env` dan ubah konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umroh_travel
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

##### Generate Application Key
```bash
php artisan key:generate
```

#### 5. Setting Folder dan Permissions

##### Hak Akses Folder
Pastikan folder berikut memiliki hak akses yang benar:
- `storage/` - CHMOD 775
- `bootstrap/cache/` - CHMOD 775
- `public/` - CHMOD 755

Di Linux/Mac:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 755 public
```

##### Buat Storage Link
```bash
php artisan storage:link
```

#### 6. Jalankan Migrasi Database

**UNTUK INSTALASI PERTAMA KALI (DATABASE KOSONG):**
```bash
php artisan migrate --seed
```

**JIKA INGIN INSTALL ULANG:**
```bash
php artisan migrate:fresh --seed
```

Perintah `migrate:fresh` akan menghapus semua tabel dan membuatnya kembali, menghindari error "table already exists".

#### 7. Jalankan Aplikasi

**Development Mode:**
```bash
php artisan serve
```
Kemudian buka browser di http://127.0.0.1:8000

**Production Mode:**
- Pastikan folder `public` sebagai document root
- Akses http://domain-anda.com (untuk hosting)
- Akses http://localhost/nama-folder/public (untuk localhost)

## Menangani Error Umum

### Error "Base table or view already exists"
Jika mendapatkan error seperti:
```
SQLSTATE[42S01]: Base table or view already exists: 1050 Table 'settings' already exists
```

**Solusi:**
Gunakan perintah ini untuk menghapus semua tabel dan membuat kembali:
```bash
php artisan migrate:fresh --seed
```

Atau hapus migrasi satu per satu jika hanya ingin menghapus beberapa tabel tertentu.

### Error Lainnya

#### Class 'X' not found
```
Solusi: Jalankan kembali composer install
```

#### SQLSTATE[HY000] [2002] Connection refused
```
Solusi: Cek konfigurasi database di .env
```

#### The stream or file "/storage/logs/laravel.log" could not be opened
```
Solusi: Periksa hak akses folder storage/
```

## Akun Default

### Akun Admin Default
```
Email: admin@umroh.com
Password: password123
```
*Segera ganti password setelah login pertama*

## Tips Instalasi untuk Laptop Baru

**Langkah-langkah penting agar instalasi lancar di laptop lain:**

1. Pastikan database benar-benar baru/kosong
2. Ikuti urutan:
   - `composer install`
   - `copy .env.example .env`
   - Konfigurasi database di .env
   - `php artisan key:generate`
   - `php artisan migrate:fresh --seed`
3. Jangan coba jalankan `migrate` di database yang sudah terisi sebagian
4. Gunakan `migrate:fresh --seed` untuk instalasi baru di database kosong

---

**Catatan Penting:**
- Simpan file .env dengan aman dan jangan dishare
- Backup file sebelum melakukan update
- Gunakan SSL untuk keamanan data transaksi
- Lakukan backup database secara rutin

**Lisensi:**
Produk ini adalah lisensi satu kali pakai. Tidak diperkenankan untuk didistribusikan atau dijual kembali. Hak cipta dilindungi oleh undang-undang.

---

*Panduan Instalasi Sistem Website Travel Umroh Laravel v1.1*
*Terakhir diperbarui: Desember 2025*