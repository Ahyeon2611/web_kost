<?php

$id_penghuni = filter_input(INPUT_GET, 'id_penghuni', FILTER_VALIDATE_INT);

if ($id_penghuni === false || $id_penghuni === null || $id_penghuni < 1) {
    header('Location: index.php?page=penghuni&status=tidak_ditemukan');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id_penghuni, id_kamar, nama, no_hp, tanggal_masuk, tanggal_keluar
     FROM penghuni
     WHERE id_penghuni = :id_penghuni'
);
$stmt->execute([':id_penghuni' => $id_penghuni]);
$penghuni = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$penghuni) {
    header('Location: index.php?page=penghuni&status=tidak_ditemukan');
    exit;
}

$stmt = $pdo->query(
    'SELECT id_kamar, nomor_kamar
     FROM kamar
     ORDER BY id_kamar ASC'
);
$data_kamar = $stmt->fetchAll(PDO::FETCH_ASSOC);

$errors = $_SESSION['edit_penghuni_errors'] ?? [];
$form = $_SESSION['edit_penghuni_form'] ?? [
    'id_penghuni' => (string) $penghuni['id_penghuni'],
    'id_kamar' => (string) $penghuni['id_kamar'],
    'nama' => (string) $penghuni['nama'],
    'no_hp' => (string) ($penghuni['no_hp'] ?? ''),
    'tanggal_masuk' => (string) $penghuni['tanggal_masuk'],
    'tanggal_keluar' => (string) ($penghuni['tanggal_keluar'] ?? ''),
];
unset($_SESSION['edit_penghuni_errors'], $_SESSION['edit_penghuni_form']);
?>

<div class="page-container">
    <div class="page-heading">
        <div>
            <h2>Edit Penghuni</h2>
            <p>Ubah informasi data penghuni.</p>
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

        <form action="index.php?page=update_penghuni" method="POST">
            <input type="hidden"
                   name="id_penghuni_lama"
                   value="<?= htmlspecialchars((string) $penghuni['id_penghuni'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="id_penghuni">ID Penghuni</label>
                <input type="number"
                       id="id_penghuni"
                       name="id_penghuni"
                       value="<?= htmlspecialchars((string) ($form['id_penghuni'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       min="1"
                       step="1"
                       required>
            </div>

            <div class="form-group">
                <label for="id_kamar">ID Kamar</label>
                <select id="id_kamar" name="id_kamar" required>
                    <option value="">-- Pilih Kamar --</option>
                    <?php foreach ($data_kamar as $kamar): ?>
                        <?php $selected = (string) ($form['id_kamar'] ?? '') === (string) $kamar['id_kamar'] ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars((string) $kamar['id_kamar'], ENT_QUOTES, 'UTF-8') ?>" <?= $selected ?>>
                            <?= htmlspecialchars($kamar['id_kamar'] . ' - ' . $kamar['nomor_kamar'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text"
                       id="nama"
                       name="nama"
                       value="<?= htmlspecialchars((string) ($form['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       maxlength="100"
                       required>
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="text"
                       id="no_hp"
                       name="no_hp"
                       value="<?= htmlspecialchars((string) ($form['no_hp'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       maxlength="20"
                       required>
            </div>

            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input type="date"
                       id="tanggal_masuk"
                       name="tanggal_masuk"
                       value="<?= htmlspecialchars((string) ($form['tanggal_masuk'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="tanggal_keluar">Tanggal Keluar (Opsional)</label>
                <input type="date"
                       id="tanggal_keluar"
                       name="tanggal_keluar"
                       value="<?= htmlspecialchars((string) ($form['tanggal_keluar'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php?page=penghuni" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
