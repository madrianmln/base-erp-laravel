# ELP App - Laravel Application

Aplikasi Laravel dengan PostgreSQL yang sudah dikonfigurasi dengan package-package berikut:

## Package yang Terinstall

- **maatwebsite/excel** - Untuk import/export Excel
- **spatie/laravel-pdf** - Untuk generate PDF
- **laravel/breeze** - Authentication system
- **spatie/laravel-medialibrary** - Media upload management
- **spatie/laravel-permission** - Role dan permission management
- **Bootstrap 5** - CSS Framework

## Setup Database PostgreSQL

### 1. Install PostgreSQL
Pastikan PostgreSQL sudah terinstall di sistem Anda.

### 2. Buat Database
```bash
# Login ke PostgreSQL
psql -U postgres

# Buat database
CREATE DATABASE elp_app;

# Keluar dari psql
\q
```

### 3. Konfigurasi .env
Update file `.env` dengan konfigurasi database PostgreSQL:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=elp_app
DB_USERNAME=postgres
DB_PASSWORD=your_password_here
```

### 4. Jalankan Migration
```bash
php artisan migrate
```

## Coding Standards

Aplikasi ini menggunakan **camelCase** untuk:
- Variable names: `userName`, `isActive`, `createdAt`
- Function names: `getUserName()`, `isUserActive()`, `createNewUser()`
- Method names: `updateUserProfile()`, `deleteUserData()`
- Property names: `userEmail`, `lastLoginAt`

## Struktur Aplikasi

### Models
- `User` model sudah dikonfigurasi dengan:
  - `HasRoles` trait untuk permission management
  - `InteractsWithMedia` trait untuk media upload

### Controllers
- `ExampleController` berisi contoh penggunaan camelCase dan integrasi dengan package-package yang terinstall

### Configuration Files
- `config/coding_standards.php` - Panduan coding standards
- `config/excel.php` - Konfigurasi Excel
- `config/permission.php` - Konfigurasi permission
- `config/medialibrary.php` - Konfigurasi media library

## Commands yang Berguna

```bash
# Install dependencies
composer install
npm install

# Build assets
npm run build

# Run development server
php artisan serve

# Generate application key
php artisan key:generate

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Features

### Excel Import/Export
```php
use Maatwebsite\Excel\Facades\Excel;

// Export data
Excel::download($data, 'filename.xlsx');

// Import data
Excel::import(new YourImportClass, 'file.xlsx');
```

### PDF Generation
```php
use Spatie\Pdf\Facades\Pdf;

$pdf = Pdf::loadView('template', $data);
return $pdf->download('filename.pdf');
```

### Media Upload
```php
$user = auth()->user();
$user->addMediaFromRequest('file')
    ->toMediaCollection('collection_name');
```

### Permission Management
```php
// Assign role
$user->assignRole('admin');

// Check permission
if ($user->can('edit posts')) {
    // User can edit posts
}
```

## Development

1. Clone repository
2. Install dependencies: `composer install && npm install`
3. Setup database PostgreSQL
4. Copy `.env.example` to `.env` dan konfigurasi
5. Generate key: `php artisan key:generate`
6. Run migration: `php artisan migrate`
7. Build assets: `npm run build`
8. Start server: `php artisan serve`

## Notes

- Pastikan Node.js versi 20.19+ atau 22.12+ untuk kompatibilitas dengan Vite
- PostgreSQL harus berjalan di port 5432
- Semua variable dan function menggunakan camelCase sesuai standar yang ditetapkan