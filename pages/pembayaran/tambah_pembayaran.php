<?php
/** @var PDO $pdo */

$errors        = [];
$id_pembayaran = '';
$id_tagihan    = '';
$tanggal_bayar = date('Y-m-d\TH:i:s');
$jumlah_bayar  = '';
$metode        = '';
$keterangan    = '';
$data_tagihan  = [];

try {
    $stmt_tagihan = $pdo->query(
        'SELECT id_tagihan, periode, jumlah_tagihan, tanggal_jatuh_tempo
         FROM tagihan
         ORDER BY id_tagihan DESC'
    );
    $data_tagihan = $stmt_tagihan->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Gagal memuat data tagihan untuk pembayaran: ' . $e->getMessage());
    $errors[] = 'Data tagihan gagal dimuat.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pembayaran       = trim((string) ($_POST['id_pembayaran'] ?? ''));
    $id_tagihan          = trim((string) ($_POST['id_tagihan'] ?? ''));
    $tanggal_bayar_raw   = trim((string) ($_POST['tanggal_bayar'] ?? ''));
    $tanggal_bayar       = $tanggal_bayar_raw;
    $jumlah_bayar        = trim((string) ($_POST['jumlah_bayar'] ?? ''));
    $metode              = trim((string) ($_POST['metode'] ?? ''));
    $keterangan          = trim((string) ($_POST['keterangan'] ?? ''));
    $tanggal_bayar_mysql = '';

    $id_pembayaran_int = filter_var($id_pembayaran, FILTER_VALIDATE_INT);
    if ($id_pembayaran === '' || $id_pembayaran_int === false || $id_pembayaran_int < 1) {
        $errors[] = 'ID Pembayaran harus berupa angka bulat positif.';
    }

    $id_tagihan_int = filter_var($id_tagihan, FILTER_VALIDATE_INT);
    if ($id_tagihan === '' || $id_tagihan_int === false || $id_tagihan_int < 1) {
        $errors[] = 'Tagihan wajib dipilih.';
    } else {
        $tagihan_ids = array_map(
            'strval',
            array_column($data_tagihan, 'id_tagihan')
        );
        if (!in_array((string) $id_tagihan_int, $tagihan_ids, true)) {
            $errors[] = 'Tagihan yang dipilih tidak ditemukan.';
        }
    }

    if ($tanggal_bayar_raw === '') {
        $errors[] = 'Tanggal bayar wajib diisi.';
    } else {
        $tanggal_bayar_mysql = str_replace('T', ' ', $tanggal_bayar_raw);
        if (strlen($tanggal_bayar_mysql) === 16) {
            $tanggal_bayar_mysql .= ':00';
        }

        $tanggal_bayar_date = DateTime::createFromFormat('Y-m-d H:i:s', $tanggal_bayar_mysql);
        if (
            !$tanggal_bayar_date
            || $tanggal_bayar_date->format('Y-m-d H:i:s') !== $tanggal_bayar_mysql
        ) {
            $errors[] = 'Tanggal bayar tidak valid.';
        } else {
            $tanggal_bayar = $tanggal_bayar_date->format('Y-m-d\TH:i:s');
        }
    }

    // Dipisah keluar dari blok else tanggal bayar
    if ($jumlah_bayar === '' || !is_numeric($jumlah_bayar) || (float) $jumlah_bayar <= 0) {
        $errors[] = 'Jumlah bayar harus berupa angka positif.';
    }

    if (!in_array($metode, ['Tunai', 'Transfer'], true)) {
        $errors[] = 'Metode pembayaran harus Tunai atau Transfer.';
    }

    if ($keterangan === '') {
        $errors[] = 'Keterangan wajib diisi.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO pembayaran
                    (id_pembayaran, id_tagihan, tanggal_bayar, jumlah_bayar, metode, keterangan)
                 VALUES
                    (:id_pembayaran, :id_tagihan, :tanggal_bayar, :jumlah_bayar, :metode, :keterangan)'
            );
            $stmt->execute([
                ':id_pembayaran' => $id_pembayaran_int,
                ':id_tagihan'    => $id_tagihan_int,
                ':tanggal_bayar' => $tanggal_bayar_mysql,
                ':jumlah_bayar'  => (float) $jumlah_bayar,
                ':metode'        => $metode,
                ':keterangan'    => $keterangan,
            ]);

            header('Location: index.php?page=pembayaran&status=sukses');
            exit;
        } catch (PDOException $e) {
            $mysql_code = (int) ($e->errorInfo[1] ?? 0);
            if ($mysql_code === 1062) {
                $errors[] = "ID Pembayaran '{$id_pembayaran}' sudah terdaftar.";
            } elseif ($mysql_code === 1452) {
                $errors[] = 'Tagihan yang dipilih tidak ditemukan di database.';
            } elseif ($mysql_code === 1364) {
                $errors[] = 'Ada kolom wajib di tabel pembayaran yang belum diisi.';
            } else {
                error_log('Gagal menambah pembayaran: ' . $e->getMessage());
                $errors[] = 'Data pembayaran gagal disimpan.';
            }
        }
    }
}
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Tambah Pembayaran</h2>
            <p>Tambahkan data pembayaran tagihan penghuni kost.</p>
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

        <form action="index.php?page=tambah_pembayaran" method="POST">

            <div class="form-group">
                <label for="id_pembayaran">ID Pembayaran</label>
                <input
                    type="number"
                    id="id_pembayaran"
                    name="id_pembayaran"
                    value="<?= htmlspecialchars($id_pembayaran, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Contoh: 5"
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
                        <?php $selected = ((string) $id_tagihan === (string) $tagihan['id_tagihan']) ? 'selected' : ''; ?>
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
                    value="<?= htmlspecialchars($tanggal_bayar, ENT_QUOTES, 'UTF-8') ?>"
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
                    value="<?= htmlspecialchars($jumlah_bayar, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Contoh: 900000"
                    step="0.01"
                    min="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label for="metode">Metode Pembayaran</label>
                <select id="metode" name="metode" required>
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="Tunai" <?= $metode === 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                    <option value="Transfer" <?= $metode === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input
                    type="text"
                    id="keterangan"
                    name="keterangan"
                    value="<?= htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Contoh: Lunas/Belum Lunas"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?page=pembayaran" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>