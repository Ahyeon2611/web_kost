<?php

$menuAktif = 'kamar';
$pageTitle = 'Data Kamar';
$pageSubtitle = 'Kelola data kamar';
$breadcrumb = 'Data Kamar';

$sql = "SELECT id_kamar,
               nomor_kamar,
               harga_sewa,
               keterangan,
               created_at
        FROM kamar
        ORDER BY id_kamar DESC";

$stmt = $pdo->query($sql);
$data_kamar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Data Kamar</h2>
            <p>Kelola data kamar dan harga sewa.</p>
        </div>

        <a href="index.php?page=tambah_kamar" class="btn btn-primary">
            + Tambah Kamar
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Kamar</th>
                    <th>Nomor Kamar</th>
                    <th>Harga Sewa</th>
                    <th>Keterangan</th>
                    <th>Created At</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data_kamar) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_kamar as $row): ?>
                        <?php $id_kamar = (string) $row['id_kamar']; ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($id_kamar, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><strong><?= htmlspecialchars((string) $row['nomor_kamar'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td>Rp <?= number_format((float) $row['harga_sewa'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars((string) ($row['keterangan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['created_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="index.php?page=edit_kamar&amp;id_kamar=<?= urlencode($id_kamar) ?>"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="index.php?page=hapus_kamar"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data kamar ini?')">
                                        <input type="hidden" name="id_kamar" value="<?= htmlspecialchars($id_kamar, ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn btn-delete">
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
                            Belum ada data kamar.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>