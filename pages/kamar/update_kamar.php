<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=kamar');
    exit;
}

$id_kamar_lama = filter_var($_POST['id_kamar_lama'] ?? null, FILTER_VALIDATE_INT);

if ($id_kamar_lama === false || $id_kamar_lama === null || $id_kamar_lama < 1) {
    header('Location: index.php?page=kamar&status=tidak_ditemukan');
    exit;
}

$read_post = static function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};

$form = [
    'id_kamar' => $read_post('id_kamar'),
    'nomor_kamar' => $read_post('nomor_kamar'),
    'harga_sewa' => $read_post('harga_sewa'),
    'keterangan' => $read_post('keterangan'),
    'created_at' => $read_post('created_at'),
];
$errors = [];

$id_kamar_baru = filter_var($form['id_kamar'], FILTER_VALIDATE_INT);
if ($id_kamar_baru === false || $id_kamar_baru < 1) {
    $errors[] = 'ID kamar harus berupa angka bulat positif.';
}

if ($form['nomor_kamar'] === '') {
    $errors[] = 'Nomor kamar wajib diisi.';
} elseif (mb_strlen($form['nomor_kamar']) > 10) {
    $errors[] = 'Nomor kamar maksimal 10 karakter.';
}

if (!is_numeric($form['harga_sewa']) || (float) $form['harga_sewa'] <= 0) {
    $errors[] = 'Harga sewa harus berupa angka lebih dari 0.';
} elseif ((float) $form['harga_sewa'] > 9999999999.99) {
    $errors[] = 'Harga sewa melebihi batas maksimum.';
}

if (mb_strlen($form['keterangan']) > 100) {
    $errors[] = 'Keterangan maksimal 100 karakter.';
}

$created_at_mysql = str_replace('T', ' ', $form['created_at']);
if (strlen($created_at_mysql) === 16) {
    $created_at_mysql .= ':00';
}

$created_at = DateTime::createFromFormat('Y-m-d H:i:s', $created_at_mysql);
if (!$created_at || $created_at->format('Y-m-d H:i:s') !== $created_at_mysql) {
    $errors[] = 'Format tanggal dan waktu tidak valid.';
}

if ($errors !== []) {
    $_SESSION['edit_kamar_errors'] = $errors;
    $_SESSION['edit_kamar_form'] = $form;
    header('Location: index.php?page=edit_kamar&id_kamar=' . urlencode((string) $id_kamar_lama));
    exit;
}

$stmt = $pdo->prepare('SELECT 1 FROM kamar WHERE id_kamar = :id_kamar');
$stmt->execute([':id_kamar' => $id_kamar_lama]);
if (!$stmt->fetchColumn()) {
    header('Location: index.php?page=kamar&status=tidak_ditemukan');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'UPDATE kamar
         SET id_kamar = :id_kamar_baru,
             nomor_kamar = :nomor_kamar,
             harga_sewa = :harga_sewa,
             keterangan = :keterangan,
             created_at = :created_at
         WHERE id_kamar = :id_kamar_lama'
    );
    $stmt->execute([
        ':id_kamar_baru' => $id_kamar_baru,
        ':nomor_kamar' => $form['nomor_kamar'],
        ':harga_sewa' => $form['harga_sewa'],
        ':keterangan' => $form['keterangan'] !== '' ? $form['keterangan'] : null,
        ':created_at' => $created_at_mysql,
        ':id_kamar_lama' => $id_kamar_lama,
    ]);

    header('Location: index.php?page=kamar&status=sukses');
    exit;
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        $errors[] = stripos($e->getMessage(), 'nomor_kamar') !== false
            ? 'Nomor kamar sudah digunakan.'
            : 'ID kamar sudah digunakan oleh kamar lain.';
    } else {
        error_log('Gagal memperbarui data kamar: ' . $e->getMessage());
        $errors[] = 'Data kamar gagal disimpan.';
    }

    $_SESSION['edit_kamar_errors'] = $errors;
    $_SESSION['edit_kamar_form'] = $form;
    header('Location: index.php?page=edit_kamar&id_kamar=' . urlencode((string) $id_kamar_lama));
    exit;
}
