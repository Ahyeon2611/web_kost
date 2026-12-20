<?php
$id_pembayaran = filter_input(INPUT_GET, 'id_pembayaran', FILTER_VALIDATE_INT);

if ($id_pembayaran === false || $id_pembayaran === null || $id_pembayaran < 1) {
    header('Location: index.php?page=pembayaran&status=tidak_ditemukan');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id_pembayaran, id_tagihan, tanggal_bayar, jumlah_bayar, metode, keterangan
     FROM pembayaran
     WHERE id_pembayaran = :id_pembayaran'
);
$stmt->execute([':id_pembayaran' => $id_pembayaran]);
$pembayaran = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pembayaran) {
    header('Location: index.php?page=pembayaran&status=tidak_ditemukan');
    exit;
}

$stmt_tagihan = $pdo->query(
    'SELECT id_tagihan, periode, jumlah_tagihan, tanggal_jatuh_tempo
     FROM tagihan
     ORDER BY id_tagihan DESC'
);
$data_tagihan = $stmt_tagihan->fetchAll(PDO::FETCH_ASSOC);

$errors = $_SESSION['edit_pembayaran_errors'] ?? [];
$form = $_SESSION['edit_pembayaran_form'] ?? [
    'id_pembayaran' => (string) $pembayaran['id_pembayaran'],
    'id_tagihan' => (string) $pembayaran['id_tagihan'],
    'tanggal_bayar' => str_replace(' ', 'T', (string) $pembayaran['tanggal_bayar']),
    'jumlah_bayar' => (string) $pembayaran['jumlah_bayar'],
    'metode' => (string) $pembayaran['metode'],
    'keterangan' => (string) $pembayaran['keterangan'],
];
unset($_SESSION['edit_pembayaran_errors'], $_SESSION['edit_pembayaran_form']);
?>

<div class="page-container">
    <div class="page-heading">
        <div>
            <h2>Edit Pembayaran</h2>
            <p>Ubah informasi data pembayaran.</p>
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

        <form action="index.php?page=update_pembayaran" method="POST">
            <input
                type="hidden"
                name="id_pembayaran_lama"
                value="<?= htmlspecialchars((string) $pembayaran['id_pembayaran'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="form-group">
                <label for="id_pembayaran">ID Pembayaran</label>
                <input
                    type="number"
                    id="id_pembayaran"
                    name="id_pembayaran"
                    value="<?= htmlspecialchars((string) ($form['id_pembayaran'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    min="1"
                    step="1"
                    required
                >
            </div>

            <div class="form-group">
                <label for="id_tagihan">Tagihan</label>
                <select id="id_tagihan" name="id_tagihan" required>
                    <option value="">-- Pilih Tagihan --</option>
                    <?php foreach ($data_tagihan as $tagihan): ?>
                        <?php $selected = (string) ($form['id_tagihan'] ?? '') === (string) $tagihan['id_tagihan'] ? 'selected' : ''; ?>
                        <option
                            value="<?= htmlspecialchars((string) $tagihan['id_tagihan'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $selected ?>
                        >
                            <?= htmlspecialchars(
                                'Tagihan #' . $tagihan['id_tagihan']
                                . ' - Periode ' . $tagihan['periode']
                                . ' - Rp ' . number_format((float) $tagihan['jumlah_tagihan'], 0, ',', '.')
                                . ' - Jatuh tempo ' . $tagihan['tanggal_jatuh_tempo'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_bayar">Tanggal Bayar</label>
                <input
                    type="datetime-local"
                    id="tanggal_bayar"
                    name="tanggal_bayar"
                    value="<?= htmlspecialchars((string) ($form['tanggal_bayar'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    step="1"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jumlah_bayar">Jumlah Bayar</label>
                <input
                    type="number"
                    id="jumlah_bayar"
                    name="jumlah_bayar"
                    value="<?= htmlspecialchars((string) ($form['jumlah_bayar'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    step="0.01"
                    min="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label for="metode">Metode Pembayaran</label>
                <select id="metode" name="metode" required>
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="Tunai" <?= ($form['metode'] ?? '') === 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                    <option value="Transfer" <?= ($form['metode'] ?? '') === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input
                    type="text"
                    id="keterangan"
                    name="keterangan"
                    value="<?= htmlspecialchars((string) ($form['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php?page=pembayaran" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
