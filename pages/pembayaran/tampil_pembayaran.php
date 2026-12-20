<?php

$menuAktif = 'pembayaran';
$pageTitle = 'Data Pembayaran';
$pageSubtitle = 'Kelola data pembayaran';
$breadcrumb = 'Data Pembayaran';

$sql = "SELECT id_pembayaran,
               id_tagihan,
               tanggal_bayar,
               jumlah_bayar,
               metode,
               keterangan 
        FROM pembayaran
        ORDER BY id_pembayaran DESC";

$stmt = $pdo->query($sql);
$data_pembayaran = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Data Pembayaran</h2>
            <p>Kelola data pembayaran.</p>
        </div>

        <a href="index.php?page=tambah_pembayaran" class="btn btn-primary">
            + Tambah Pembayaran
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Pembayaran</th>
                    <th>ID Tagihan</th>
                    <th>Tanggal Bayar</th>
                    <th>Jumlah Bayar</th>
                    <th>Metode</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data_pembayaran) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_pembayaran as $row): ?>
                        <?php
                        $id_pembayaran = (string) ($row['id_pembayaran'] ?? '');
                        $keterangan    = trim((string) ($row['keterangan'] ?? ''));
                        $keterangan    = $keterangan !== '' ? $keterangan : 'Lunas';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($id_pembayaran, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['id_tagihan'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['tanggal_bayar'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['jumlah_bayar'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['metode'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="index.php?page=edit_pembayaran&amp;id_pembayaran=<?= urlencode($row['id_pembayaran']) ?>"
                                        class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="index.php?page=hapus_pembayaran"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                        <input type="hidden" name="id_pembayaran" value="<?= htmlspecialchars($row['id_pembayaran'], ENT_QUOTES, 'UTF-8') ?>">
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
                            Belum ada data pembayaran.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>