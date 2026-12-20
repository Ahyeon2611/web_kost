<?php

$menuAktif = 'tagihan';
$pageTitle = 'Data Tagihan';
$pageSubtitle = 'Kelola data tagihan';
$breadcrumb = 'Data Tagihan';

$sql = "SELECT id_tagihan,
               id_penghuni,
               periode,
               jumlah_tagihan,
               tanggal_jatuh_tempo 
        FROM tagihan
        ORDER BY id_tagihan DESC";

$stmt = $pdo->query($sql);
$data_tagihan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Data Tagihan</h2>
            <p>Kelola data tagihan.</p>
        </div>

        <a href="index.php?page=tambah_tagihan" class="btn btn-primary">
            + Tambah Tagihan
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Tagihan</th>
                    <th>ID Penghuni</th>
                    <th>Periode</th>
                    <th>Jumlah Tagihan</th>
                    <th>Tanggal Jatuh Tempo</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data_tagihan) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_tagihan as $row): ?>
                        <?php $id_tagihan = (string) $row['id_tagihan']; ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_tagihan']) ?></td>
                            <td><?= htmlspecialchars($row['id_penghuni']) ?></td>
                            <td><?= htmlspecialchars($row['periode']) ?></td>
                            <td><?= htmlspecialchars($row['jumlah_tagihan']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal_jatuh_tempo']) ?></td>

                            <td>
                                <div class="action-buttons">
                                    <a href="index.php?page=edit_tagihan&amp;id_tagihan=<?= urlencode($id_tagihan) ?>"
                                        class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="index.php?page=hapus_tagihan"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data tagihan ini?')">
                                        <input type="hidden" name="id_tagihan" value="<?= htmlspecialchars($id_tagihan, ENT_QUOTES, 'UTF-8') ?>">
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
                            Belum ada data tagihan.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>