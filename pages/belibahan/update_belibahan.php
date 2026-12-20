<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=belibahan');
    exit;
}

$old_tgl_transaksi = trim($_POST['old_tgl_transaksi'] ?? '');
$old_id_bahan = trim($_POST['old_id_bahan'] ?? '');
$tgl_transaksi = trim($_POST['tgl_transaksi'] ?? '');
$id_bahan = trim($_POST['id_bahan'] ?? '');
$qty = trim($_POST['qty'] ?? '');
$id_satuan = trim($_POST['id_satuan'] ?? '');
$harga_beli = trim($_POST['harga_beli'] ?? '');

if (
    $old_tgl_transaksi === '' ||
    $old_id_bahan === '' ||
    $tgl_transaksi === '' ||
    $id_bahan === '' ||
    $qty === '' ||
    filter_var($qty, FILTER_VALIDATE_INT) === false ||
    (int) $qty < 1 ||
    $id_satuan === '' ||
    $harga_beli === '' ||
    !is_numeric($harga_beli) ||
    (float) $harga_beli < 0
) {
    header('Location: index.php?page=belibahan&status=gagal');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "UPDATE belibahan
         SET tgl_transaksi = :tgl_transaksi,
             id_bahan = :id_bahan,
             qty = :qty,
             id_satuan = :id_satuan,
             harga_beli = :harga_beli
         WHERE tgl_transaksi = :old_tgl_transaksi
           AND id_bahan = :old_id_bahan"
    );
    $stmt->execute([
        'tgl_transaksi' => $tgl_transaksi,
        'id_bahan' => $id_bahan,
        'qty' => (int) $qty,
        'id_satuan' => $id_satuan,
        'harga_beli' => (float) $harga_beli,
        'old_tgl_transaksi' => $old_tgl_transaksi,
        'old_id_bahan' => $old_id_bahan,
    ]);

    header('Location: index.php?page=belibahan&status=sukses');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?page=belibahan&status=gagal');
    exit;
}
