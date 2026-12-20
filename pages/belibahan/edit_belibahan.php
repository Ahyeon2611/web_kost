
<?php

$tgl_transaksi = $_GET['tgl_transaksi'] ?? '';
$id_bahan = $_GET['id_bahan'] ?? '';

if ($tgl_transaksi === '' || $id_bahan === '') {
    header('Location: index.php?page=belibahan');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT *
         FROM belibahan
         WHERE tgl_transaksi = :tgl_transaksi
           AND id_bahan = :id_bahan"
    );
    $stmt->execute([
        'tgl_transaksi' => $tgl_transaksi,
        'id_bahan' => $id_bahan,
    ]);
    $belibahan = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "<p>Data beli bahan gagal dimuat.</p>";
    return;
}

if (!$belibahan) {
    echo "<p>Data beli bahan tidak ditemukan.</p>";
    return;
}

$stmt_satuan = $pdo->query(
    "SELECT id_satuan, nama_satuan
     FROM satuan
     ORDER BY nama_satuan ASC"
);
$data_satuan = $stmt_satuan->fetchAll(PDO::FETCH_ASSOC);

$stmt_bahan = $pdo->query(
    "SELECT id_bahan, nama_bahan
     FROM bahan
     ORDER BY nama_bahan ASC"
);
$data_bahan = $stmt_bahan->fetchAll(PDO::FETCH_ASSOC);

$tgl_transaksi = $belibahan['tgl_transaksi'];
$id_bahan = $belibahan['id_bahan'];
$qty = $belibahan['qty'];
$id_satuan = $belibahan['id_satuan'];
$harga_beli = $belibahan['harga_beli'];
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Edit Beli Bahan</h2>
            <p>Ubah informasi data beli bahan.</p>
        </div>
    </div>

    <div class="table-container">

        <form action="index.php?page=update_belibahan" method="POST">
            <input type="hidden" name="old_tgl_transaksi"
                   value="<?= htmlspecialchars($tgl_transaksi) ?>">
            <input type="hidden" name="old_id_bahan"
                   value="<?= htmlspecialchars($id_bahan) ?>">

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
                    type="text"
                    id="harga_beli"
                    name="harga_beli"
                    value="<?= htmlspecialchars($harga_beli) ?>"
                    min="0"
                    step="0.01"
                    required
                >
            </div>


            <div style="margin-top:20px;">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=belibahan"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>
