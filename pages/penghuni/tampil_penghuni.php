<?php

$menuAktif = 'penghuni';
$pageTitle = 'Data Penghuni';
$pageSubtitle = 'Kelola data penghuni';
$breadcrumb = 'Data Penghuni';

$sql = "SELECT id_penghuni,
               id_kamar,
               nama,
               no_hp,
               tanggal_masuk,
               tanggal_keluar
        FROM penghuni
        ORDER BY id_penghuni DESC";

$stmt = $pdo->query($sql);
$data_penghuni = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Data Penghuni</h2>
            <p>Kelola data penghuni.</p>
        </div>

        <a href="index.php?page=tambah_penghuni" class="btn btn-primary">
            + Tambah Penghuni
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Penghuni</th>
                    <th>ID Kamar</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Keluar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data_penghuni) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_penghuni as $row): ?>
                        <?php $id_penghuni = (string) $row['id_penghuni']; ?>
                        <?php $tanggal_keluar = $row['tanggal_keluar'] ?? ''; ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_penghuni']) ?></td>
                            <td><?= htmlspecialchars($row['id_kamar']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['no_hp']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal_masuk']) ?></td>
                            <td><?= $tanggal_keluar !== '' ? htmlspecialchars((string) $tanggal_keluar, ENT_QUOTES, 'UTF-8') : '-' ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="index.php?page=edit_penghuni&amp;id_penghuni=<?= urlencode($id_penghuni) ?>"
                                        class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="index.php?page=hapus_penghuni"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data penghuni ini?')">
                                        <input type="hidden" name="id_penghuni" value="<?= htmlspecialchars($id_penghuni, ENT_QUOTES, 'UTF-8') ?>">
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
                            Belum ada data penghuni.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>