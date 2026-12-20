<?php

class PageController
{
    private PDO $pdo;

    private array $pages = [
        'dashboard' => [
            'file'  => 'dashboard.php',
            'title' => 'Dashboard',
            'menu'  => 'dashboard'
        ],
        'kamar' => [
            'file'     => 'kamar/tampil_kamar.php',
            'title'    => 'Data Kamar',
            'subtitle' => 'Kelola data kamar',
            'menu'     => 'kamar'
        ],
        'tambah_kamar' => [
            'file'     => 'kamar/tambah_kamar.php',
            'title'    => 'Tambah Kamar',
            'subtitle' => 'Tambahkan data kamar baru',
            'menu'     => 'kamar'
        ],
        'edit_kamar' => [
            'file'     => 'kamar/edit_kamar.php',
            'title'    => 'Edit Kamar',
            'subtitle' => 'Perbarui data kamar',
            'menu'     => 'kamar'
        ],
        'update_kamar' => [
            'file'       => 'kamar/update_kamar.php',
            'title'      => 'Perbarui Kamar',
            'subtitle'   => 'Simpan perubahan data kamar',
            'menu'       => 'kamar',
        ],
        'hapus_kamar' => [
            'file'     => 'kamar/hapus_kamar.php',
            'title'    => 'Hapus Kamar',
            'subtitle' => 'Hapus data kamar',
            'menu'     => 'kamar'
        ],
        'penghuni' => [
            'file'  => 'penghuni/tampil_penghuni.php',
            'title' => 'Data Penghuni',
            'menu'  => 'penghuni'
        ],
        'tagihan' => [
            'file'  => 'tagihan/tampil_tagihan.php',
            'title' => 'Data Tagihan',
            'menu'  => 'tagihan'
        ],
        'pembayaran' => [
            'file'  => 'pembayaran/tampil_pembayaran.php',
            'title' => 'Data Pembayaran',
            'menu'  => 'pembayaran'
        ],
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function show(string $page): void
    {
        if (!isset($this->pages[$page])) {
            http_response_code(404);
            $page = 'dashboard';
        }

        $config = $this->pages[$page];

        $nama_user    = $_SESSION['nama_user'] ?? 'Administrator';
        $pageTitle    = $config['title'];
        $pageSubtitle = $config['subtitle'] ?? 'Sistem Manajemen Kost';
        $breadcrumb   = $config['title'];
        $menuAktif    = $config['menu'];

        $contentFile = __DIR__ . '/../pages/' . $config['file'];

        // Teruskan koneksi database ke halaman
        $pdo = $this->pdo;

        if (!empty($config['standalone'])) {
            require $contentFile;
            return;
        }

        require __DIR__ . '/../layouts/main.php';
    }
}