<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=kamar');
    exit;
}

$id_kamar = filter_var($_POST['id_kamar'] ?? null, FILTER_VALIDATE_INT);

if ($id_kamar === false || $id_kamar === null || $id_kamar < 1) {
    header('Location: index.php?page=kamar&status=tidak_ditemukan');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM kamar WHERE id_kamar = :id_kamar');
    $stmt->execute([':id_kamar' => $id_kamar]);

    if ($stmt->rowCount() === 0) {
        header('Location: index.php?page=kamar&status=tidak_ditemukan');
        exit;
    }

    header('Location: index.php?page=kamar&status=hapus_sukses');
    exit;
} catch (PDOException $e) {
    error_log('Gagal menghapus data kamar: ' . $e->getMessage());
    header('Location: index.php?page=kamar&status=gagal_hapus');
    exit;
}
