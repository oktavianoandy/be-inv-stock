# Backend Inventory Stock Management

Backend service untuk memanajemen stok produk berdasarkan lokasi penyimpanan.


## Tentang Project

Project ini berfungsi sebagai **RESTful API backend** yang menangani:
- Manajemen data produk
- Manajemen lokasi penyimpanan
- Pengelolaan stok masuk dan keluar
- Autentikasi berbasis token

note: untuk dokumentasi api, berada di file 


## Stack

- **Framework**: Laravel `^11.31`
- **Authentication**: Laravel Sanctum `^4.0`
- **Database**: MySQL
- **Web Server**: Apache / Nginx
- **Local Environment**: Laragon

## Requirement

- **PHP**: `^8.2`
- **Composer**: Latest
- **Database**: MySQL `8.0.30`
- **Web Server**: Apache HTTPD `2.4.65`
- **Laragon**: `6` (Opsional, untuk local development)

## Cara Install

### 1. Install dependency PHP

```bash
composer install
```

### 2. Salin dan setup .env

```bash
cp .env.example .env
```

Berikut Config yang digunakan dalam project ini:
```
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://be-inv-stock.test

APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inv_stock
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate APP_KEY
```
php artisan key:generate
```

### 4. Clear cache bawaan clone
```
php artisan optimize:clear
```

### 5. Setup Database

Lakukan migrasi database
```
php artisan migrate
```

Lakukan seeding data di database
```
php artisan db:seed
```

### 6. Jalankan project
```
php artisan serve
```


