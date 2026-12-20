<?php


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=penghuni');
    exit;
}

$id_penghuni = filter_var($_POST['id_penghuni'] ?? null, FILTER_VALIDATE_INT);

if ($id_penghuni === false || $id_penghuni === null || $id_penghuni < 1) {
    header('Location: index.php?page=penghuni&status=tidak_ditemukan');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM penghuni WHERE id_penghuni = :id_penghuni');
    $stmt->execute([':id_penghuni' => $id_penghuni]);

    if ($stmt->rowCount() === 0) {
        header('Location: index.php?page=penghuni&status=tidak_ditemukan');
        exit;
    }

    header('Location: index.php?page=penghuni&status=hapus_sukses');
    exit;
} catch (PDOException $e) {
    error_log('Gagal menghapus data penghuni: ' . $e->getMessage());

    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        header('Location: index.php?page=penghuni&status=gagal_hapus_relasi');
        exit;
    }

    header('Location: index.php?page=penghuni&status=gagal_hapus');
    exit;
}