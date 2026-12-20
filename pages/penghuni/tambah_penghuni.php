<?php
$errors         = [];
$id_penghuni    = '';
$id_kamar       = '';
$nama           = '';
$no_hp          = '';
$tanggal_masuk  = '';
$tanggal_keluar = '';

try {
    $stmt_kamar = $pdo->query(
        'SELECT id_kamar, nomor_kamar
         FROM kamar
         ORDER BY id_kamar ASC'
    );
    $data_kamar = $stmt_kamar->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Gagal memuat data kamar: ' . $e->getMessage());
    $data_kamar = [];
    $errors[] = 'Data kamar gagal dimuat.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_penghuni    = trim((string) ($_POST['id_penghuni'] ?? ''));
    $id_kamar       = trim((string) ($_POST['id_kamar'] ?? ''));
    $nama           = trim((string) ($_POST['nama'] ?? ''));
    $no_hp          = trim((string) ($_POST['no_hp'] ?? ''));
    $tanggal_masuk  = trim((string) ($_POST['tanggal_masuk'] ?? ''));
    $tanggal_keluar = trim((string) ($_POST['tanggal_keluar'] ?? ''));
   
    // Validasi ID Penghuni (opsional; jika kosong diisi otomatis oleh MySQL)
    $id_penghuni_int = null;
    if ($id_penghuni !== '') {
        $valid_id = filter_var($id_penghuni, FILTER_VALIDATE_INT);
        if ($valid_id === false || $valid_id < 1) {
            $errors[] = 'ID Penghuni harus berupa angka bulat positif.';
        } else {
            $id_penghuni_int = $valid_id;
        }
    }

    // Validasi combo box ID Kamar
    $id_kamar_int = filter_var($id_kamar, FILTER_VALIDATE_INT);
    if ($id_kamar === '' || $id_kamar_int === false || $id_kamar_int < 1) {
        $errors[] = 'ID Kamar wajib dipilih.';
    }

    // Validasi Nama
    if ($nama === '') {
        $errors[] = 'Nama penghuni wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors[] = 'Nama penghuni maksimal 100 karakter.';
    }

    // Validasi No. HP
    if ($no_hp === '') {
        $errors[] = 'No. HP wajib diisi.';
    } elseif (mb_strlen($no_hp) > 20) {
        $errors[] = 'No. HP maksimal 20 karakter.';
    }

    // Validasi Tanggal Masuk
    $dt_masuk = null;
    if ($tanggal_masuk === '') {
        $errors[] = 'Tanggal masuk wajib diisi.';
    } else {
        $dt_masuk = DateTime::createFromFormat('Y-m-d', $tanggal_masuk);
        if (!$dt_masuk || $dt_masuk->format('Y-m-d') !== $tanggal_masuk) {
            $errors[] = 'Format tanggal masuk tidak valid.';
        }
    }

    // Validasi Tanggal Keluar (opsional / boleh NULL)
    if ($tanggal_keluar !== '') {
        $dt_keluar = DateTime::createFromFormat('Y-m-d', $tanggal_keluar);
        if (!$dt_keluar || $dt_keluar->format('Y-m-d') !== $tanggal_keluar) {
            $errors[] = 'Format tanggal keluar tidak valid.';
        } elseif ($dt_masuk && $tanggal_keluar < $tanggal_masuk) {
            $errors[] = 'Tanggal keluar tidak boleh lebih awal dari tanggal masuk.';
        }
    }

    if (empty($errors)) {
        $sql = 'INSERT INTO penghuni
                (id_kamar, nama, no_hp, tanggal_masuk, tanggal_keluar)
                VALUES (:id_kamar, :nama, :no_hp, :tanggal_masuk, :tanggal_keluar)';

        try {
    $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_kamar'       => $id_kamar_int,
                ':nama'           => $nama,
                ':no_hp'          => $no_hp,
                ':tanggal_masuk'  => $tanggal_masuk,
                ':tanggal_keluar' => $tanggal_keluar !== '' ? $tanggal_keluar : null,
            ]);

        header('Location: index.php?page=penghuni&status=sukses');
            exit;
        } catch (PDOException $e) {
            $mysql_code = (int) ($e->errorInfo[1] ?? 0);
            if ($mysql_code === 1452) {
                $errors[] = 'ID Kamar yang dipilih tidak ditemukan di tabel kamar.';
            } else {
                error_log('Gagal menambah penghuni: ' . $e->getMessage());
                $errors[] = 'Data penghuni gagal disimpan.';
            }
        }
    }
}
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Tambah Penghuni</h2>
            <p>Tambahkan data penghuni kost baru.</p>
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

        <form action="index.php?page=tambah_penghuni" method="POST">

            <div class="form-group">
                <label for="id_penghuni">ID Penghuni</label>
                <input
                    type="number"
                    id="id_penghuni"
                    name="id_penghuni"
                    value="<?= htmlspecialchars($id_penghuni, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Kosongkan agar otomatis"
                    min="1"
                    step="1"
                
                >
            </div>

            <div class="form-group">
                <label for="id_kamar">ID Kamar</label>
                <select id="id_kamar" name="id_kamar" required>
                    <option value="">-- Pilih Kamar --</option>
                    <?php foreach ($data_kamar as $kamar): ?>
                        <?php $selected = ((string) $id_kamar === (string) $kamar['id_kamar']) ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars((string) $kamar['id_kamar'], ENT_QUOTES, 'UTF-8') ?>" <?= $selected ?>>
                            <?= htmlspecialchars($kamar['id_kamar'] . ' - ' . $kamar['nomor_kamar'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Contoh: Siti"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="<?= htmlspecialchars($no_hp, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input
                    type="date"
                    id="tanggal_masuk"
                    name="tanggal_masuk"
                    value="<?= htmlspecialchars($tanggal_masuk, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_keluar">Tanggal Keluar (Opsional)</label>
                <input
                    type="date"
                    id="tanggal_keluar"
                    name="tanggal_keluar"
                    value="<?= htmlspecialchars($tanggal_keluar, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?page=penghuni" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>