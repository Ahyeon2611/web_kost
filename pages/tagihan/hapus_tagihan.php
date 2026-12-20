<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=tagihan');
    exit;
}

$id_tagihan = filter_var($_POST['id_tagihan'] ?? null, FILTER_VALIDATE_INT);

if ($id_tagihan === false || $id_tagihan === null || $id_tagihan < 1) {
    header('Location: index.php?page=tagihan&status=tidak_ditemukan');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM tagihan WHERE id_tagihan = :id_tagihan');
    $stmt->execute([':id_tagihan' => $id_tagihan]);

    if ($stmt->rowCount() === 0) {
        header('Location: index.php?page=tagihan&status=tidak_ditemukan');
        exit;
    }

    header('Location: index.php?page=tagihan&status=hapus_sukses');
    exit;
} catch (PDOException $e) {
    error_log('Gagal menghapus data tagihan: ' . $e->getMessage());

    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        header('Location: index.php?page=tagihan&status=gagal_hapus_relasi');
        exit;
    }

    header('Location: index.php?page=tagihan&status=gagal_hapus');
    exit;
}