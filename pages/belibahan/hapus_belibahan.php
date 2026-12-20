<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode permintaan tidak diizinkan.');
}

$tgl_transaksi = trim($_POST['tgl_transaksi'] ?? '');
$id_bahan = trim($_POST['id_bahan'] ?? '');

if ($tgl_transaksi === '' || $id_bahan === '') {
    header('Location: index.php?page=belibahan&status=gagal');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM belibahan
         WHERE tgl_transaksi = :tgl_transaksi
           AND id_bahan = :id_bahan"
    );
    $stmt->execute([
        'tgl_transaksi' => $tgl_transaksi,
        'id_bahan' => $id_bahan,
    ]);

    header(
        $stmt->rowCount() > 0
            ? 'Location: index.php?page=belibahan&status=hapus_sukses'
            : 'Location: index.php?page=belibahan&status=tidak_ditemukan'
    );
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?page=belibahan&status=gagal_hapus');
    exit;
}
