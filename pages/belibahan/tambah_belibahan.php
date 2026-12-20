
<?php

$errors = [];
$tgl_transaksi = "";
$id_bahan = "";
$qty = "";
$id_satuan = "";
$harga_beli = "";

try {
    $stmt_satuan = $pdo->query(
        "SELECT id_satuan, nama_satuan
         FROM satuan
         ORDER BY nama_satuan ASC"
    );
    $data_satuan = $stmt_satuan->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $data_satuan = [];
    $errors[] = "Data satuan gagal dimuat.";
}

try {
    $stmt_bahan = $pdo->query(
        "SELECT id_bahan, nama_bahan
         FROM bahan
         ORDER BY nama_bahan ASC"
    );
    $data_bahan = $stmt_bahan->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $data_bahan = [];
    $errors[] = "Data bahan gagal dimuat.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tgl_transaksi = trim($_POST["tgl_transaksi"] ?? "");
    $id_bahan = trim($_POST["id_bahan"] ?? "");
    $qty = trim($_POST["qty"] ?? "");
    $id_satuan = trim($_POST["id_satuan"] ?? "");
    $harga_beli = trim($_POST["harga_beli"] ?? "");

    if ($tgl_transaksi === "") {
        $errors[] = "Tanggal Transaksi wajib diisi.";
    }

    if ($id_bahan === "") {
        $errors[] = "ID Bahan wajib diisi.";
    }

    if ($qty === "" || filter_var($qty, FILTER_VALIDATE_INT) === false || (int)$qty < 1) {
        $errors[] = "Qty harus berupa angka bulat minimal 1.";
    }

    if ($id_satuan === "") {
        $errors[] = "ID Satuan wajib diisi.";
    }

    if ($harga_beli === "" || !is_numeric($harga_beli) || (float)$harga_beli < 0) {
        $errors[] = "Harga Beli harus berupa angka positif atau 0.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO belibahan
                (tgl_transaksi, id_bahan, qty, id_satuan, harga_beli)
                VALUES (:tgl_transaksi, :id_bahan, :qty, :id_satuan, :harga_beli)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'tgl_transaksi' => $tgl_transaksi,
                'id_bahan' => $id_bahan,
                'qty' => (int)$qty,
                'id_satuan' => $id_satuan,
                'harga_beli' => (float)$harga_beli,
            ]);

            header("Location: index.php?page=belibahan&status=sukses");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = "Data beli bahan dengan kombinasi Tanggal Transaksi dan ID Bahan tersebut sudah ada.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal disimpan.";
            }
        }
    }
}
?>


<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Tambah Beli Bahan</h2>
            <p>Tambahkan data beli bahan baru.</p>
        </div>
    </div>

    <div class="form-container">

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=tambah_belibahan" method="POST">

            <div class="form-group">
                <label for="tgl_transaksi">Tanggal Transaksi</label>
                <input
                    type="date"
                    id="tgl_transaksi"
                    name="tgl_transaksi"
                    value="<?= htmlspecialchars($tgl_transaksi) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="id_bahan">ID Bahan</label>
                <select
                    id="id_bahan"
                    name="id_bahan"
                    required
                >
                    <option value="">-- Pilih Bahan --</option>
                    <?php foreach ($data_bahan as $bahan): ?>
                        <?php $selected = $id_bahan === $bahan['id_bahan'] ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars($bahan['id_bahan']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($bahan['id_bahan'] . ' - ' . $bahan['nama_bahan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="qty">Qty</label>
                <input
                    type="number"
                    id="qty"
                    name="qty"
                    value="<?= htmlspecialchars($qty) ?>"
                    min="1"
                    step="1"
                    required
                >
            </div>

            <div class="form-group">
                <label for="id_satuan">ID Satuan</label>
                <select
                    id="id_satuan"
                    name="id_satuan"
                    required
                >
                    <option value="">-- Pilih Satuan --</option>
                    <?php foreach ($data_satuan as $satuan): ?>
                        <?php $selected = $id_satuan === $satuan['id_satuan'] ? 'selected' : ''; ?>
                        <option value="<?= htmlspecialchars($satuan['id_satuan']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($satuan['id_satuan'] . ' - ' . $satuan['nama_satuan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="harga_beli">Harga Beli</label>
                <input
                    type="number"
                    id="harga_beli"
                    name="harga_beli"
                    value="<?= htmlspecialchars($harga_beli) ?>"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?page=belibahan"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>
