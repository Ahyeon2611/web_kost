<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=pembayaran');
    exit;
}

$read_post = static function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};

$id_pembayaran_lama = filter_var($read_post('id_pembayaran_lama'), FILTER_VALIDATE_INT);
if ($id_pembayaran_lama === false || $id_pembayaran_lama < 1) {
    header('Location: index.php?page=pembayaran&status=tidak_ditemukan');
    exit;
}

$form = [
    'id_pembayaran' => $read_post('id_pembayaran'),
    'id_tagihan' => $read_post('id_tagihan'),
    'tanggal_bayar' => $read_post('tanggal_bayar'),
    'jumlah_bayar' => $read_post('jumlah_bayar'),
    'metode' => $read_post('metode'),
    'keterangan' => $read_post('keterangan'),
];
$errors = [];

$id_pembayaran = filter_var($form['id_pembayaran'], FILTER_VALIDATE_INT);
if ($id_pembayaran === false || $id_pembayaran < 1) {
    $errors[] = 'ID pembayaran harus berupa angka bulat positif.';
}

$id_tagihan = filter_var($form['id_tagihan'], FILTER_VALIDATE_INT);
if ($id_tagihan === false || $id_tagihan < 1) {
    $errors[] = 'Tagihan wajib dipilih.';
}

$tanggal_bayar_mysql = str_replace('T', ' ', $form['tanggal_bayar']);
if (strlen($tanggal_bayar_mysql) === 16) {
    $tanggal_bayar_mysql .= ':00';
}
$tanggal_bayar = DateTime::createFromFormat('Y-m-d H:i:s', $tanggal_bayar_mysql);
if (
    !$tanggal_bayar
    || $tanggal_bayar->format('Y-m-d H:i:s') !== $tanggal_bayar_mysql
) {
    $errors[] = 'Tanggal bayar tidak valid.';
}

if (
    $form['jumlah_bayar'] === ''
    || !is_numeric($form['jumlah_bayar'])
    || (float) $form['jumlah_bayar'] <= 0
) {
    $errors[] = 'Jumlah bayar harus berupa angka positif.';
}

if (!in_array($form['metode'], ['Tunai', 'Transfer'], true)) {
    $errors[] = 'Metode pembayaran harus Tunai atau Transfer.';
}

if ($form['keterangan'] === '') {
    $errors[] = 'Keterangan wajib diisi.';
}

if ($errors !== []) {
    $_SESSION['edit_pembayaran_errors'] = $errors;
    $_SESSION['edit_pembayaran_form'] = $form;
    header('Location: index.php?page=edit_pembayaran&id_pembayaran=' . urlencode((string) $id_pembayaran_lama));
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT 1 FROM pembayaran WHERE id_pembayaran = :id_pembayaran');
    $stmt->execute([':id_pembayaran' => $id_pembayaran_lama]);
    if (!$stmt->fetchColumn()) {
        header('Location: index.php?page=pembayaran&status=tidak_ditemukan');
        exit;
    }

    $stmt = $pdo->prepare('SELECT 1 FROM tagihan WHERE id_tagihan = :id_tagihan');
    $stmt->execute([':id_tagihan' => $id_tagihan]);
    if (!$stmt->fetchColumn()) {
        $_SESSION['edit_pembayaran_errors'] = ['Tagihan yang dipilih tidak ditemukan.'];
        $_SESSION['edit_pembayaran_form'] = $form;
        header('Location: index.php?page=edit_pembayaran&id_pembayaran=' . urlencode((string) $id_pembayaran_lama));
        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE pembayaran
         SET id_pembayaran = :id_pembayaran,
             id_tagihan = :id_tagihan,
             tanggal_bayar = :tanggal_bayar,
             jumlah_bayar = :jumlah_bayar,
             metode = :metode,
             keterangan = :keterangan
         WHERE id_pembayaran = :id_pembayaran_lama'
    );
    $stmt->execute([
        ':id_pembayaran' => $id_pembayaran,
        ':id_tagihan' => $id_tagihan,
        ':tanggal_bayar' => $tanggal_bayar_mysql,
        ':jumlah_bayar' => $form['jumlah_bayar'],
        ':metode' => $form['metode'],
        ':keterangan' => $form['keterangan'],
        ':id_pembayaran_lama' => $id_pembayaran_lama,
    ]);

    header('Location: index.php?page=pembayaran&status=sukses');
    exit;
} catch (PDOException $e) {
    $mysql_code = (int) ($e->errorInfo[1] ?? 0);
    if ($mysql_code === 1062) {
        $errors[] = 'ID pembayaran sudah digunakan.';
    } elseif ($mysql_code === 1452) {
        $errors[] = 'Tagihan yang dipilih tidak ditemukan.';
    } else {
        error_log('Gagal memperbarui pembayaran: ' . $e->getMessage());
        $errors[] = 'Data pembayaran gagal disimpan.';
    }

    $_SESSION['edit_pembayaran_errors'] = $errors;
    $_SESSION['edit_pembayaran_form'] = $form;
    header('Location: index.php?page=edit_pembayaran&id_pembayaran=' . urlencode((string) $id_pembayaran_lama));
    exit;
}
