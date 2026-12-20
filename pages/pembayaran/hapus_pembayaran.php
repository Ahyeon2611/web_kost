<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=pembayaran');
    exit;
}

$id_pembayaran_raw = $_POST['id_pembayaran'] ?? null;
$id_pembayaran = is_string($id_pembayaran_raw)
    ? filter_var($id_pembayaran_raw, FILTER_VALIDATE_INT)
    : false;

if ($id_pembayaran === false || $id_pembayaran === null || $id_pembayaran < 1) {
    header('Location: index.php?page=pembayaran&status=tidak_ditemukan');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM pembayaran WHERE id_pembayaran = :id_pembayaran');
    $stmt->execute([':id_pembayaran' => $id_pembayaran]);

    if ($stmt->rowCount() === 0) {
        header('Location: index.php?page=pembayaran&status=tidak_ditemukan');
        exit;
    }

    header('Location: index.php?page=pembayaran&status=hapus_sukses');
    exit;
} catch (PDOException $e) {
    error_log('Gagal menghapus data pembayaran: ' . $e->getMessage());

    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        header('Location: index.php?page=pembayaran&status=gagal_hapus_relasi');
        exit;
    }

    header('Location: index.php?page=pembayaran&status=gagal_hapus');
    exit;
}