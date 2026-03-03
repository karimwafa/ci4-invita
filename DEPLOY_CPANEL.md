# Panduan Deploy CodeIgniter 4 ke cPanel

## Struktur File untuk cPanel

```
/home/username/
├── public_html/              ← File publik (dari folder public/)
│   ├── index.php            ← Entry point (PERLU DIEDIT)
│   ├── .htaccess
│   ├── css/
│   ├── js/
│   ├── images/
│   └── templates/
│
└── undangan-ci4/            ← Kode aplikasi (DI LUAR public_html)
    ├── app/
    ├── vendor/
    ├── writable/
    └── .env
```

## Langkah-Langkah

### 1. Siapkan File untuk Upload

```bash
# Di server development, jalankan:
cd /var/www/undangan-ci4
zip -r undangan-ci4.zip app vendor writable .env
zip -r public_files.zip public/*
```

### 2. Upload ke cPanel

1. Login ke cPanel
2. Buka **File Manager**
3. Upload `undangan-ci4.zip` ke `/home/username/` (root, bukan public_html)
4. Extract di sana
5. Upload isi `public/` ke `public_html/`

### 3. Edit `/public_html/index.php`

Ubah baris berikut sesuai path hosting Anda:

```php
<?php
// Ganti 'username' dengan username cPanel Anda

// Path ke folder app
$pathsPath = '/home/username/undangan-ci4/app/Config/Paths.php';

// Bootstrap file
require $pathsPath;
$paths = new Config\Paths();

// Location of the framework bootstrap file
require rtrim($paths->systemDirectory, '/') . '/Boot.php';

exit(CodeIgniter\Boot::bootWeb($paths));
```

### 4. Edit `/home/username/undangan-ci4/app/Config/Paths.php`

Pastikan path mengarah ke lokasi yang benar:

```php
public string $systemDirectory = '/home/username/undangan-ci4/vendor/codeigniter4/framework/system';
public string $appDirectory = '/home/username/undangan-ci4/app';
public string $writableDirectory = '/home/username/undangan-ci4/writable';
public string $testsDirectory = '/home/username/undangan-ci4/tests';
```

### 5. Edit `/home/username/undangan-ci4/.env`

```ini
CI_ENVIRONMENT = production

app.baseURL = 'https://namadomain.com/'

database.default.hostname = localhost
database.default.database = username_wedding
database.default.username = username_dbuser
database.default.password = password_database
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 6. Buat/Edit `/public_html/.htaccess`

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirect trailing slashes
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)/$ /$1 [L,R=301]
    
    # Rewrite to index.php
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [L]
</IfModule>

# Security - block access to sensitive files
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>
```

### 7. Set Permissions (via File Manager atau SSH)

```
undangan-ci4/writable/     → 755 atau 775
undangan-ci4/writable/cache/   → 755
undangan-ci4/writable/logs/    → 755
undangan-ci4/writable/session/ → 755
undangan-ci4/writable/uploads/ → 755
```

### 8. Setup Database

1. Di cPanel, buka **MySQL Databases**
2. Buat database baru (misal: `username_wedding`)
3. Buat user database baru
4. Assign user ke database dengan ALL PRIVILEGES
5. Import database dari Laravel (export dulu via phpMyAdmin)

### 9. Test Aplikasi

Buka browser: `https://namadomain.com/`

---

## Troubleshooting

### Error 500 / Blank Page
- Periksa `writable/logs/log-*.php` untuk melihat error
- Pastikan permissions sudah benar
- Periksa path di `index.php` dan `Paths.php`

### Error "Class not found"
- Jalankan `composer dump-autoload` di local, lalu upload ulang folder `vendor/`

### CSRF Error pada Form
- Pastikan session bisa ditulis di `writable/session/`

### Assets (CSS/JS) tidak muncul
- Pastikan folder `css/`, `js/`, `images/` ada di `public_html/`

---

## Checklist Upload

- [ ] Folder `app/` sudah di `/home/username/undangan-ci4/`
- [ ] Folder `vendor/` sudah di `/home/username/undangan-ci4/`
- [ ] Folder `writable/` sudah di `/home/username/undangan-ci4/` dengan permission 755
- [ ] File `.env` sudah diedit dengan credential database hosting
- [ ] File `index.php` di `public_html/` sudah diedit path-nya
- [ ] File `Paths.php` sudah diedit dengan path hosting
- [ ] File `.htaccess` sudah ada di `public_html/`
- [ ] Database sudah diimport
- [ ] Assets (css, js, images) sudah di `public_html/`
