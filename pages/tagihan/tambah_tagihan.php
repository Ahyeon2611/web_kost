<?php
$errors = [];
$id_penghuni = '';
$periode = '';
$jumlah_tagihan = '';
$tanggal_jatuh_tempo = '';
$data_penghuni = [];

try {
    $stmt_penghuni = $pdo->query(
        'SELECT id_penghuni, nama
         FROM penghuni
         ORDER BY nama ASC, id_penghuni ASC'
    );
    $data_penghuni = $stmt_penghuni->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Gagal memuat data penghuni untuk tagihan: ' . $e->getMessage());
    $errors[] = 'Data penghuni gagal dimuat.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tagihan = trim((string) ($_POST['id_tagihan'] ?? ''));
    $id_penghuni = trim((string) ($_POST['id_penghuni'] ?? ''));
    $periode = trim((string) ($_POST['periode'] ?? ''));
    $jumlah_tagihan = trim((string) ($_POST['jumlah_tagihan'] ?? ''));
    $tanggal_jatuh_tempo = trim((string) ($_POST['tanggal_jatuh_tempo'] ?? ''));

    $id_penghuni_int = filter_var($id_penghuni, FILTER_VALIDATE_INT);
    if ($id_penghuni === '' || $id_penghuni_int === false || $id_penghuni_int < 1) {
        $errors[] = 'Penghuni wajib dipilih.';
    } else {
        $penghuni_ids = array_map(
            'strval',
            array_column($data_penghuni, 'id_penghuni')
        );
        if (!in_array((string) $id_penghuni_int, $penghuni_ids, true)) {
            $errors[] = 'Penghuni yang dipilih tidak ditemukan.';
        }
    }

    if ($periode === '') {
        $errors[] = 'Periode tagihan wajib diisi.';
    } elseif (mb_strlen($periode) > 20) {
        $errors[] = 'Periode tagihan maksimal 20 karakter.';
    }

    if ($jumlah_tagihan === '' || !is_numeric($jumlah_tagihan) || (float) $jumlah_tagihan <= 0) {
        $errors[] = 'Jumlah tagihan harus berupa angka lebih dari 0.';
    }

    $tanggal_jatuh_tempo_date = DateTime::createFromFormat('!Y-m-d', $tanggal_jatuh_tempo);
    if (
        !$tanggal_jatuh_tempo_date
        || $tanggal_jatuh_tempo_date->format('Y-m-d') !== $tanggal_jatuh_tempo
    ) {
        $errors[] = 'Tanggal jatuh tempo tidak valid.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO tagihan
                    (id_penghuni, periode, jumlah_tagihan, tanggal_jatuh_tempo)
                 VALUES
                    (:id_penghuni, :periode, :jumlah_tagihan, :tanggal_jatuh_tempo)'
            );
            $stmt->execute([
                ':id_penghuni' => $id_penghuni_int,
                ':periode' => $periode,
                ':jumlah_tagihan' => $jumlah_tagihan,
                ':tanggal_jatuh_tempo' => $tanggal_jatuh_tempo,
            ]);

            header('Location: index.php?page=tagihan&status=sukses');
            exit;
        } catch (PDOException $e) {
            error_log('Gagal menambah tagihan: ' . $e->getMessage());
            $errors[] = 'Data tagihan gagal disimpan.';
        }
    }
}
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Tambah Tagihan</h2>
            <p>Tambahkan data tagihan penghuni kost.</p>
        </div>
    </div>

    <div class="form-container">

        <?php if (!empty($errors)): ?>
            <div style="padding:12px 15px;border-radius:8px;margin-bottom:16px;background:#ffe8e8;color:#d64545;">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=tambah_tagihan" method="POST">

        <div class="form-group">
                <label for="id_tagihan">ID Tagihan</label>
                <input
                    type="number"
                    id="id_tagihan"
                    name="id_tagihan"
                    value="<?= htmlspecialchars($id_tagihan, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Contoh: 1"
                    maxlength="20"
                    required
                >
            </div>

            <div class="form-group">
                <label for="id_penghuni">ID Penghuni</label>
                <select id="id_penghuni" name="id_penghuni" required>
                    <option value="">-- Pilih Penghuni --</option>
                    <?php foreach ($data_penghuni as $penghuni): ?>
                        <?php $selected = ((string) $id_penghuni === (string) $penghuni['id_penghuni']) ? 'selected' : ''; ?>
                        <option
                            value="<?= htmlspecialchars((string) $penghuni['id_penghuni'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $selected ?>
                        >
                            <?= htmlspecialchars($penghuni['id_penghuni'] . ' - ' . $penghuni['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="periode">Periode</label>
                <input
                    type="date"
                    id="periode"
                    name="periode"
                    value="<?= htmlspecialchars($periode, ENT_QUOTES, 'UTF-8') ?>"
                    maxlength="20"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jumlah_tagihan">Jumlah Tagihan</label>
                <input
                    type="number"
                    id="jumlah_tagihan"
                    name="jumlah_tagihan"
                    value="<?= htmlspecialchars($jumlah_tagihan, ENT_QUOTES, 'UTF-8') ?>"
                    min="0.01"
                    placeholder="contoh: 100000"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                <input
                    type="date"
                    id="tanggal_jatuh_tempo"
                    name="tanggal_jatuh_tempo"
                    value="<?= htmlspecialchars($tanggal_jatuh_tempo, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?page=tagihan" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>
