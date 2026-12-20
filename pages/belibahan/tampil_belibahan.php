<?php

$nama_user = $_SESSION['nama_user'] ?? 'Administrator';
$base = '../';
$menuAktif = 'belibahan';
$pageTitle = 'Data Beli Bahan';
$pageSubtitle = 'Kelola data beli bahan';
$breadcrumb = 'Data Beli Bahan';
//---------

$error_message = '';
$data_belibahan = [];

try {
    $sql = "SELECT bb.tgl_transaksi,
                   bb.id_bahan,
                   bb.qty,
                   bb.id_satuan,
                   bb.harga_beli,
                   b.nama_bahan,
                   s.nama_satuan
            FROM belibahan AS bb
            LEFT JOIN bahan AS b ON b.id_bahan = bb.id_bahan
            LEFT JOIN satuan AS s ON s.id_satuan = bb.id_satuan
            ORDER BY bb.tgl_transaksi DESC, bb.id_bahan ASC";

    $stmt = $pdo->query($sql);
    $data_belibahan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Gagal memuat data beli bahan: ' . $e->getMessage());
    $error_message = 'Data beli bahan gagal dimuat.';
}

$status_messages = [
    'sukses' => 'Data beli bahan berhasil disimpan.',
    'gagal' => 'Data beli bahan gagal disimpan.',
    'hapus_sukses' => 'Data beli bahan berhasil dihapus.',
    'tidak_ditemukan' => 'Data beli bahan tidak ditemukan.',
    'gagal_hapus' => 'Data beli bahan gagal dihapus.',
];
$status = $_GET['status'] ?? '';
$status_message = $status_messages[$status] ?? '';
?>
 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> - SIPESMA</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <!-- CSS khusus satuan tetap gunakan seperti sebelumnya -->
</head>
<body>

		<!-- KONTEN SATUAN -->
    

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Data Beli Bahan</h2>
            <p>Kelola data beli bahan.</p>
        </div>

        <a href="index.php?page=tambah_belibahan"
           class="btn btn-primary">
            + Tambah Beli Bahan
        </a>
    </div>

    <div class="table-container">

        <?php if ($error_message !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php if ($status_message !== ''): ?>
            <div class="alert <?= $status === 'gagal' || $status === 'gagal_hapus' ? 'alert-danger' : 'alert-success' ?>">
                <?= htmlspecialchars($status_message) ?>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tgl Transaksi</th>
                    <th>ID Bahan</th>
                    <th>Qty</th>
                    <th>ID Satuan</th>
                    <th>Harga Beli</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data_belibahan) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_belibahan as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['tgl_transaksi']) ?></td>
                        <td><?= htmlspecialchars($row['id_bahan'] . ' - ' . ($row['nama_bahan'] ?? '')) ?></td>
                        <td><?= htmlspecialchars($row['qty']) ?></td>
                        <td><?= htmlspecialchars($row['id_satuan'] . ' - ' . ($row['nama_satuan'] ?? '')) ?></td>
                        <td>Rp <?= number_format((float) $row['harga_beli'], 2, ',', '.') ?></td>

                        <td>
                            <div class="action-buttons">

                                <a href="index.php?page=edit_belibahan&tgl_transaksi=<?= urlencode($row['tgl_transaksi']) ?>&id_bahan=<?= urlencode($row['id_bahan']) ?>"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="index.php?page=hapus_belibahan"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                <input type="hidden" name="tgl_transaksi" value="<?= htmlspecialchars($row['tgl_transaksi']) ?>">
                                <input type="hidden" name="id_bahan" value="<?= htmlspecialchars($row['id_bahan']) ?>">

                                    <button type="submit"
                                            class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty-data">
                            Belum ada data beli bahan.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>