<?php

$id_kamar = filter_input(INPUT_GET, 'id_kamar', FILTER_VALIDATE_INT);

if ($id_kamar === false || $id_kamar === null || $id_kamar < 1) {
    header('Location: index.php?page=kamar&status=tidak_ditemukan');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id_kamar, nomor_kamar, harga_sewa, keterangan, created_at
     FROM kamar
     WHERE id_kamar = :id_kamar'
);
$stmt->execute([':id_kamar' => $id_kamar]);
$kamar = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kamar) {
    header('Location: index.php?page=kamar&status=tidak_ditemukan');
    exit;
}

$errors = $_SESSION['edit_kamar_errors'] ?? [];
$form = $_SESSION['edit_kamar_form'] ?? [
    'id_kamar'    => (string) $kamar['id_kamar'],
    'nomor_kamar' => (string) $kamar['nomor_kamar'],
    'harga_sewa'  => (string) $kamar['harga_sewa'],
    'keterangan'  => (string) ($kamar['keterangan'] ?? ''),
    'created_at'  => (string) ($kamar['created_at'] ?? ''),
];
unset($_SESSION['edit_kamar_errors'], $_SESSION['edit_kamar_form']);

$created_at_raw = (string) ($form['created_at'] ?? $kamar['created_at'] ?? '');
$created_at_ts  = $created_at_raw !== '' ? strtotime($created_at_raw) : false;
$form['created_at'] = $created_at_ts !== false ? date('Y-m-d\TH:i:s', $created_at_ts) : '';
?>

<div class="page-container">
    <div class="page-heading">
        <div>
            <h2>Edit Kamar</h2>
            <p>Ubah informasi data kamar.</p>
        </div>
    </div>

    <div class="form-container">
        <?php if ($errors !== []): ?>
            <div style="padding:12px 15px;border-radius:8px;margin-bottom:16px;background:#ffe8e8;color:#d64545;">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=update_kamar" method="POST">
            <input type="hidden"
                   name="id_kamar_lama"
                   value="<?= htmlspecialchars((string) $kamar['id_kamar'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="id_kamar">ID Kamar</label>
                <input type="text"
                       id="id_kamar"
                       name="id_kamar"
                       value="<?= htmlspecialchars((string) $id_kamar, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="nomor_kamar">Nomor Kamar</label>
                <input type="text"
                       id="nomor_kamar"
                       name="nomor_kamar"
                       value="<?= htmlspecialchars((string) ($form['nomor_kamar'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       maxlength="10"
                       required>
            </div>

            <div class="form-group">
                <label for="harga_sewa">Harga Sewa</label>
                <input type="number"
                       id="harga_sewa"
                       name="harga_sewa"
                       value="<?= htmlspecialchars((string) ($form['harga_sewa'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       step="0.01"
                       min="0.01"
                       required>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text"
                       id="keterangan"
                       name="keterangan"
                       value="<?= htmlspecialchars((string) ($form['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       maxlength="100">
            </div>

            <div class="form-group">
                <label for="created_at">Created At</label>
                <input type="datetime-local"
                       id="created_at"
                       name="created_at"
                       value="<?= htmlspecialchars($form['created_at'], ENT_QUOTES, 'UTF-8') ?>"
                       step="1"
                       required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php?page=kamar" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>