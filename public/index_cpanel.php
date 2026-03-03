<?php

/**
 * CodeIgniter 4 - Entry Point untuk cPanel Hosting
 * 
 * INSTRUKSI:
 * 1. Upload file ini ke public_html/
 * 2. Ganti 'username' dengan username cPanel Anda
 * 3. Pastikan path sesuai dengan struktur hosting
 */

// ============================================
// KONFIGURASI PATH - EDIT SESUAI HOSTING ANDA
// ============================================

// Ganti 'username' dengan username cPanel Anda
$username = 'username';

// Path ke folder aplikasi (di luar public_html)
$appPath = "/home/{$username}/undangan-ci4";

// ============================================
// JANGAN EDIT DI BAWAH INI
// ============================================

// Path ke file Paths.php
$pathsPath = "{$appPath}/app/Config/Paths.php";

// Validasi file exists
if (!file_exists($pathsPath)) {
    die("Error: File Paths.php tidak ditemukan di: {$pathsPath}<br>Pastikan path sudah benar!");
}

// Load the paths config file
require $pathsPath;

// Location of the framework bootstrap file
$paths = new Config\Paths();

require rtrim($paths->systemDirectory, '/') . '/Boot.php';

exit(CodeIgniter\Boot::bootWeb($paths));
