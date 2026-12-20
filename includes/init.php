
<?php

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Informasi pengguna
$nama_user = (string) ($_SESSION['nama_user'] ?? 'Administrator');

// Konfigurasi aplikasi
$nama_aplikasi = 'WEB KOST';

// Default halaman
$menuAktif = 'dashboard';
$pageTitle = 'Dashboard';
$pageSubtitle = 'Selamat datang di WEB KOST';
$breadcrumb = 'Dashboard';
