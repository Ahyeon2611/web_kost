<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=tagihan');
    exit;
}

$id_tagihan_lama = filter_var($_POST['id_tagihan_lama'] ?? null, FILTER_VALIDATE_INT);

if ($id_tagihan_lama === false || $id_tagihan_lama === null || $id_tagihan_lama < 1) {
    header('Location: index.php?page=tagihan&status=tidak_ditemukan');
    exit;
}

$read_post = static function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};

$form = [
    'id_tagihan' => $read_post('id_tagihan'),
    'id_penghuni' => $read_post('id_penghuni'),
    'periode' => $read_post('periode'),
    'jumlah_tagihan' => $read_post('jumlah_tagihan'),
    'tanggal_jatuh_tempo' => $read_post('tanggal_jatuh_tempo'),
];
$errors = [];

$id_tagihan_baru = filter_var($form['id_tagihan'], FILTER_VALIDATE_INT);
if ($id_tagihan_baru === false || $id_tagihan_baru < 1) {
    $errors[] = 'ID tagihan harus berupa angka bulat positif.';
}

$id_penghuni = filter_var($form['id_penghuni'], FILTER_VALIDATE_INT);
if ($id_penghuni === false || $id_penghuni < 1) {
    $errors[] = 'Penghuni wajib dipilih.';
}

if ($form['periode'] === '') {
    $errors[] = 'Periode tagihan wajib diisi.';
} elseif (mb_strlen($form['periode']) > 20) {
    $errors[] = 'Periode tagihan maksimal 20 karakter.';
}

if (
    $form['jumlah_tagihan'] === ''
    || !is_numeric($form['jumlah_tagihan'])
    || (float) $form['jumlah_tagihan'] <= 0
) {
    $errors[] = 'Jumlah tagihan harus berupa angka lebih dari 0.';
}

$tanggal_jatuh_tempo = DateTime::createFromFormat('!Y-m-d', $form['tanggal_jatuh_tempo']);
if (
    !$tanggal_jatuh_tempo
    || $tanggal_jatuh_tempo->format('Y-m-d') !== $form['tanggal_jatuh_tempo']
) {
    $errors[] = 'Tanggal jatuh tempo tidak valid.';
}

if ($errors !== []) {
    $_SESSION['edit_tagihan_errors'] = $errors;
    $_SESSION['edit_tagihan_form'] = $form;
    header('Location: index.php?page=edit_tagihan&id_tagihan=' . urlencode((string) $id_tagihan_lama));
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT 1 FROM tagihan WHERE id_tagihan = :id_tagihan');
    $stmt->execute([':id_tagihan' => $id_tagihan_lama]);
    if (!$stmt->fetchColumn()) {
        header('Location: index.php?page=tagihan&status=tidak_ditemukan');
        exit;
    }

    $stmt = $pdo->prepare('SELECT 1 FROM penghuni WHERE id_penghuni = :id_penghuni');
    $stmt->execute([':id_penghuni' => $id_penghuni]);
    if (!$stmt->fetchColumn()) {
        $_SESSION['edit_tagihan_errors'] = ['Penghuni yang dipilih tidak ditemukan.'];
        $_SESSION['edit_tagihan_form'] = $form;
        header('Location: index.php?page=edit_tagihan&id_tagihan=' . urlencode((string) $id_tagihan_lama));
        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE tagihan
         SET id_tagihan = :id_tagihan_baru,
             id_penghuni = :id_penghuni,
             periode = :periode,
             jumlah_tagihan = :jumlah_tagihan,
             tanggal_jatuh_tempo = :tanggal_jatuh_tempo
         WHERE id_tagihan = :id_tagihan_lama'
    );
    $stmt->execute([
        ':id_tagihan_baru' => $id_tagihan_baru,
        ':id_penghuni' => $id_penghuni,
        ':periode' => $form['periode'],
        ':jumlah_tagihan' => $form['jumlah_tagihan'],
        ':tanggal_jatuh_tempo' => $form['tanggal_jatuh_tempo'],
        ':id_tagihan_lama' => $id_tagihan_lama,
    ]);

    header('Location: index.php?page=tagihan&status=sukses');
    exit;
} catch (PDOException $e) {
    $mysql_code = (int) ($e->errorInfo[1] ?? 0);
    if ($mysql_code === 1062) {
        $errors[] = 'ID tagihan sudah digunakan.';
    } elseif ($mysql_code === 1452) {
        $errors[] = 'Penghuni yang dipilih tidak ditemukan.';
    } else {
        error_log('Gagal memperbarui tagihan: ' . $e->getMessage());
        $errors[] = 'Data tagihan gagal disimpan.';
    }

    $_SESSION['edit_tagihan_errors'] = $errors;
    $_SESSION['edit_tagihan_form'] = $form;
    header('Location: index.php?page=edit_tagihan&id_tagihan=' . urlencode((string) $id_tagihan_lama));
    exit;
}
