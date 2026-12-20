<?php

$id_tagihan = filter_input(INPUT_GET, 'id_tagihan', FILTER_VALIDATE_INT);

if ($id_tagihan === false || $id_tagihan === null || $id_tagihan < 1) {
    header('Location: index.php?page=tagihan&status=tidak_ditemukan');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id_tagihan, id_penghuni, periode, jumlah_tagihan, tanggal_jatuh_tempo
     FROM tagihan
     WHERE id_tagihan = :id_tagihan'
);
$stmt->execute([':id_tagihan' => $id_tagihan]);
$tagihan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tagihan) {
    header('Location: index.php?page=tagihan&status=tidak_ditemukan');
    exit;
}

$stmt = $pdo->query(
    'SELECT id_penghuni, nama
     FROM penghuni
     ORDER BY id_penghuni ASC'
);
$data_penghuni = $stmt->fetchAll(PDO::FETCH_ASSOC);

$errors = $_SESSION['edit_tagihan_errors'] ?? [];
$form = $_SESSION['edit_tagihan_form'] ?? [
    'id_tagihan' => (string) $tagihan['id_tagihan'],
    'id_penghuni' => (string) $tagihan['id_penghuni'],
    'periode' => (string) $tagihan['periode'],
    'jumlah_tagihan' => (string) $tagihan['jumlah_tagihan'],
    'tanggal_jatuh_tempo' => (string) $tagihan['tanggal_jatuh_tempo'],
];
unset($_SESSION['edit_tagihan_errors'], $_SESSION['edit_tagihan_form']);
?>

<div class="page-container">
    <div class="page-heading">
        <div>
            <h2>Edit Tagihan</h2>
            <p>Ubah informasi data tagihan.</p>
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

        <form action="index.php?page=update_tagihan" method="POST">
            <input type="hidden"
                   name="id_tagihan_lama"
                   value="<?= htmlspecialchars((string) $tagihan['id_tagihan'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="id_tagihan">ID Tagihan</label>
                <input type="number"
                       id="id_tagihan"
                       name="id_tagihan"
                       value="<?= htmlspecialchars((string) ($form['id_tagihan'] ?? $id_tagihan), ENT_QUOTES, 'UTF-8') ?>"
                       required
                       >
            </div>

            <div class="form-group">
                <label for="id_penghuni">Penghuni</label>
                <select id="id_penghuni" name="id_penghuni" required>
                    <option value="">-- Pilih Penghuni --</option>
                    <?php foreach ($data_penghuni as $penghuni): ?>
                        <?php $selected = (string) ($form['id_penghuni'] ?? '') === (string) $penghuni['id_penghuni'] ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars((string) $penghuni['id_penghuni'], ENT_QUOTES, 'UTF-8') ?>" <?= $selected ?>>
                            <?= htmlspecialchars($penghuni['id_penghuni'] . ' - ' . $penghuni['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="periode">Periode</label>
                <input type="text"
                       id="periode"
                       name="periode"
                       value="<?= htmlspecialchars((string) ($form['periode'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Contoh: Desember 2026"
                       maxlength="20"
                       required>
            </div>

            <div class="form-group">
                <label for="jumlah_tagihan">Jumlah Tagihan</label>
                <input type="number"
                       id="jumlah_tagihan"
                       name="jumlah_tagihan"
                       value="<?= htmlspecialchars((string) ($form['jumlah_tagihan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       step="0.01"
                       min="0.01"
                       required>
            </div>

            <div class="form-group">
                <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                <input type="date"
                       id="tanggal_jatuh_tempo"
                       name="tanggal_jatuh_tempo"
                       value="<?= htmlspecialchars((string) ($form['tanggal_jatuh_tempo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php?page=tagihan" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>