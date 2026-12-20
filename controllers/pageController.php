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
            'file'  => 'kamar/tampil_kamar.php',
            'title' => 'Data Kamar',
            'menu'  => 'kamar'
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
        $pageSubtitle = 'Sistem Manajemen Kost';
        $breadcrumb   = $config['title'];
        $menuAktif    = $config['menu'];

        $contentFile = __DIR__ . '/../pages/' . $config['file'];

        // Teruskan koneksi database ke halaman
        $pdo = $this->pdo;

        require __DIR__ . '/../layouts/main.php';
    }
}