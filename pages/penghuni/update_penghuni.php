<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=penghuni');
    exit;
}

$id_penghuni_lama = filter_var($_POST['id_penghuni_lama'] ?? null, FILTER_VALIDATE_INT);

if ($id_penghuni_lama === false || $id_penghuni_lama === null || $id_penghuni_lama < 1) {
    header('Location: index.php?page=penghuni&status=tidak_ditemukan');
    exit;
}

$read_post = static function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};

$form = [
    'id_penghuni' => $read_post('id_penghuni'),
    'id_kamar' => $read_post('id_kamar'),
    'nama' => $read_post('nama'),
    'no_hp' => $read_post('no_hp'),
    'tanggal_masuk' => $read_post('tanggal_masuk'),
    'tanggal_keluar' => $read_post('tanggal_keluar'),
];
$errors = [];

$id_penghuni_baru = filter_var($form['id_penghuni'], FILTER_VALIDATE_INT);
if ($id_penghuni_baru === false || $id_penghuni_baru < 1) {
    $errors[] = 'ID penghuni harus berupa angka bulat positif.';
}

$id_kamar = filter_var($form['id_kamar'], FILTER_VALIDATE_INT);
if ($id_kamar === false || $id_kamar < 1) {
    $errors[] = 'ID kamar wajib dipilih.';
}

if ($form['nama'] === '') {
    $errors[] = 'Nama penghuni wajib diisi.';
} elseif (mb_strlen($form['nama']) > 100) {
    $errors[] = 'Nama penghuni maksimal 100 karakter.';
}

if ($form['no_hp'] === '') {
    $errors[] = 'No. HP wajib diisi.';
} elseif (mb_strlen($form['no_hp']) > 20) {
    $errors[] = 'No. HP maksimal 20 karakter.';
}

$tanggal_masuk = DateTime::createFromFormat('Y-m-d', $form['tanggal_masuk']);
if (!$tanggal_masuk || $tanggal_masuk->format('Y-m-d') !== $form['tanggal_masuk']) {
    $errors[] = 'Tanggal masuk tidak valid.';
}

$tanggal_keluar = null;
if ($form['tanggal_keluar'] !== '') {
    $tanggal_keluar = DateTime::createFromFormat('Y-m-d', $form['tanggal_keluar']);
    if (!$tanggal_keluar || $tanggal_keluar->format('Y-m-d') !== $form['tanggal_keluar']) {
        $errors[] = 'Tanggal keluar tidak valid.';
    } elseif ($tanggal_masuk && $form['tanggal_keluar'] < $form['tanggal_masuk']) {
        $errors[] = 'Tanggal keluar tidak boleh lebih awal dari tanggal masuk.';
    }
}

if ($errors !== []) {
    $_SESSION['edit_penghuni_errors'] = $errors;
    $_SESSION['edit_penghuni_form'] = $form;
    header('Location: index.php?page=edit_penghuni&id_penghuni=' . urlencode((string) $id_penghuni_lama));
    exit;
}

$stmt = $pdo->prepare('SELECT 1 FROM penghuni WHERE id_penghuni = :id_penghuni');
$stmt->execute([':id_penghuni' => $id_penghuni_lama]);
if (!$stmt->fetchColumn()) {
    header('Location: index.php?page=penghuni&status=tidak_ditemukan');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'UPDATE penghuni
         SET id_penghuni = :id_penghuni_baru,
             id_kamar = :id_kamar,
             nama = :nama,
             no_hp = :no_hp,
             tanggal_masuk = :tanggal_masuk,
             tanggal_keluar = :tanggal_keluar
         WHERE id_penghuni = :id_penghuni_lama'
    );
    $stmt->execute([
        ':id_penghuni_baru' => $id_penghuni_baru,
        ':id_kamar' => $id_kamar,
        ':nama' => $form['nama'],
        ':no_hp' => $form['no_hp'],
        ':tanggal_masuk' => $form['tanggal_masuk'],
        ':tanggal_keluar' => $form['tanggal_keluar'] !== '' ? $form['tanggal_keluar'] : null,
        ':id_penghuni_lama' => $id_penghuni_lama,
    ]);

    header('Location: index.php?page=penghuni&status=sukses');
    exit;
} catch (PDOException $e) {
    $mysql_code = (int) ($e->errorInfo[1] ?? 0);
    if ($mysql_code === 1062) {
        $errors[] = 'ID penghuni sudah digunakan.';
    } elseif ($mysql_code === 1452) {
        $errors[] = 'ID kamar yang dipilih tidak ditemukan.';
    } else {
        error_log('Gagal memperbarui penghuni: ' . $e->getMessage());
        $errors[] = 'Data penghuni gagal disimpan.';
    }

    $_SESSION['edit_penghuni_errors'] = $errors;
    $_SESSION['edit_penghuni_form'] = $form;
    header('Location: index.php?page=edit_penghuni&id_penghuni=' . urlencode((string) $id_penghuni_lama));
    exit;
}
