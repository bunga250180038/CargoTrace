# Cara Menjalankan CargoTrace di Laragon (Windows)

## 1. Ekstrak project

Ekstrak folder `CargoTrace` dari ZIP ke:

`D:\laragon\www\CargoTrace`

Pastikan file `artisan`, `composer.json`, `app`, `routes`, `database`, dan `resources` berada langsung di dalam folder `CargoTrace`.

## 2. Siapkan environment

1. Salin `.env.example` menjadi `.env`.
2. Buka `.env` dan sesuaikan nama database dengan database MySQL yang kamu pakai.
3. Pastikan MySQL di Laragon sudah Start.
4. ZIP ini sengaja tidak menyertakan `.env` asli karena file tersebut dapat berisi password dan secret lokal.

Contoh konfigurasi:

```env
APP_NAME=CargoTrace
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=
```

## 3. Jalankan perintah

Buka Terminal/PowerShell di folder `D:\laragon\www\CargoTrace`.

Jika perintah `php` tidak dikenali, gunakan executable PHP Laragon yang sudah ada di komputermu. Contoh path yang pernah dipakai pada komputer pengembang:

```powershell
$PHP = "D:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe"
& $PHP artisan key:generate
& $PHP artisan optimize:clear
& $PHP artisan migrate --seed
& $PHP artisan test
```

Jika `vendor` tidak tersedia, jalankan `composer install` terlebih dahulu. Jika PHPUnit mengeluhkan extension PHP, aktifkan extension `dom`, `mbstring`, `xml`, `xmlwriter`, `pdo_mysql`, `pdo_sqlite` (untuk test), `fileinfo`, `openssl`, dan `curl` di konfigurasi PHP Laragon lalu restart Laragon.

**Penting:** Jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah itu menghapus tabel dan data. Gunakan `php artisan migrate --seed` hanya jika kamu memang ingin memasukkan/memperbarui data demo.

## 4. Buka aplikasi

```powershell
& $PHP artisan serve
```

Buka `http://127.0.0.1:8000`.

## 5. Akun demo

- Admin: `admin@cargotrace.com` / `Admin123!`
- Operator: `operator@cargotrace.com` / `Operator123!`
- Customer: `customer1@gmail.com` / `Customer123!`

Ganti password demo sebelum aplikasi dipublikasikan.
