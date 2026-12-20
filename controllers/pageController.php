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
        'tambah_penghuni' => [
            'file'  => 'penghuni/tambah_penghuni.php',
            'title' => 'Tambah Penghuni',
            'subtitle' => 'Tambahkan data penghuni baru',
            'menu'  => 'penghuni'
        ],
        'edit_penghuni' => [
            'file'     => 'penghuni/edit_penghuni.php',
            'title'    => 'Edit Penghuni',
            'subtitle' => 'Perbarui data penghuni',
            'menu'     => 'penghuni'
        ],
        'update_penghuni' => [
            'file'       => 'penghuni/update_penghuni.php',
            'title'      => 'Update Penghuni',
            'subtitle'   => 'Simpan perubahan data penghuni',
            'menu'       => 'penghuni',
        ],
        'hapus_penghuni' => [
            'file'     => 'penghuni/hapus_penghuni.php',
            'title'    => 'Hapus Penghuni',
            'subtitle' => 'Hapus data penghuni',
            'menu'     => 'penghuni'
        ],
        'tagihan' => [
            'file'  => 'tagihan/tampil_tagihan.php',
            'title' => 'Data Tagihan',
            'menu'  => 'tagihan'
        ],
        'tambah_tagihan' => [
            'file'  => 'tagihan/tambah_tagihan.php',
            'title' => 'Tambah Tagihan',
            'subtitle' => 'Tambahkan data tagihan baru',
            'menu'  => 'tagihan'
        ],
        'edit_tagihan' => [
            'file'     => 'tagihan/edit_tagihan.php',
            'title'    => 'Edit Tagihan',
            'subtitle' => 'Perbarui data tagihan',
            'menu'     => 'tagihan'
        ],
        'update_tagihan' => [
            'file'       => 'tagihan/update_tagihan.php',
            'title'      => 'Update Tagihan',
            'subtitle'   => 'Simpan perubahan data tagihan',
            'menu'       => 'tagihan',
        ],
        'hapus_tagihan' => [
            'file'     => 'tagihan/hapus_tagihan.php',
            'title'    => 'Hapus Tagihan',
            'subtitle' => 'Hapus data tagihan',
            'menu'     => 'tagihan'
        ],
        'pembayaran' => [
            'file'  => 'pembayaran/tampil_pembayaran.php',
            'title' => 'Data Pembayaran',
            'menu'  => 'pembayaran'
        ],
        'tambah_pembayaran' => [
            'file'  => 'pembayaran/tambah_pembayaran.php',
            'title' => 'Tambah Pembayaran',
            'subtitle' => 'Tambahkan data pembayaran baru',
            'menu'  => 'pembayaran'
        ],
        'edit_pembayaran' => [
            'file'     => 'pembayaran/edit_pembayaran.php',
            'title'    => 'Edit Pembayaran',
            'subtitle' => 'Perbarui data pembayaran',
            'menu'     => 'pembayaran'
        ],
        'update_pembayaran' => [
            'file'       => 'pembayaran/update_pembayaran.php',
            'title'      => 'Update Pembayaran',
            'subtitle'   => 'Simpan perubahan data pembayaran',
            'menu'       => 'pembayaran',
        ],
        'hapus_pembayaran' => [
            'file'     => 'pembayaran/hapus_pembayaran.php',
            'title'    => 'Hapus Pembayaran',
            'subtitle' => 'Hapus data pembayaran',
            'menu'     => 'pembayaran'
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

        $nama_user    = $_SESSION['nama_user'] ?? 'Fauzan Noviandri';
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
