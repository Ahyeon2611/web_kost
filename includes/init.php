
<?php

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Informasi pengguna
$nama_user = $_SESSION['nama_user'] ?? 'Administrator';

// Konfigurasi aplikasi
$nama_aplikasi = 'SIPESMA';

// Default halaman
$menuAktif = 'dashboard';
$pageTitle = 'Dashboard';
$pageSubtitle = 'Selamat datang di SIPESMA';
$breadcrumb = 'Dashboard';
