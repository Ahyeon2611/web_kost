
<?php
// 1. Total kamar & kamar terisi
$totalKamar = (int) $pdo->query("SELECT COUNT(*) FROM kamar")->fetchColumn();
$kamarTerisi = (int) $pdo->query(
    "SELECT COUNT(DISTINCT id_kamar) FROM penghuni WHERE tanggal_keluar IS NULL"
)->fetchColumn();
$kamarKosong = max(0, $totalKamar - $kamarTerisi);

// 2. Total penghuni aktif
$penghuniAktif = (int) $pdo->query(
    "SELECT COUNT(*) FROM penghuni WHERE tanggal_keluar IS NULL"
)->fetchColumn();

// 3. Pemasukan bulan ini
$pemasukan = $pdo->query(
    "SELECT COUNT(*) AS jumlah_trx, COALESCE(SUM(jumlah_bayar), 0) AS total
     FROM pembayaran
     WHERE MONTH(tanggal_bayar) = MONTH(CURDATE())
       AND YEAR(tanggal_bayar) = YEAR(CURDATE())"
)->fetch();

// 4. Tagihan belum lunas / menunggak
$tunggakan = $pdo->query(
    "SELECT COUNT(*) AS jumlah_tagihan, COALESCE(SUM(sisa_tagihan), 0) AS total_sisa
     FROM v_monitoring_pembayaran
     WHERE status IN ('MENUNGGAK', 'BELUM LUNAS')"
)->fetch();

// 5. Tabel ringkasan monitoring pembayaran (5 data teratas, prioritas menunggak)
$monitoring = $pdo->query(
    "SELECT nomor_kamar, nama, periode, sisa_tagihan, status
     FROM v_monitoring_pembayaran
     ORDER BY FIELD(status, 'MENUNGGAK', 'BELUM LUNAS', 'LUNAS'), periode DESC
     LIMIT 5"
)->fetchAll();

// Warna badge status
$badgeStyles = [
    'LUNAS'       => 'background:#e0f5ed;color:#167d62;',
    'MENUNGGAK'   => 'background:#ffe8e8;color:#d64545;',
    'BELUM LUNAS' => 'background:#fff0dc;color:#c97b12;',
];

?>

<!-- SUMMARY CARDS -->
<div class="summary-grid">

    <div class="summary-card">
        <div class="card-icon green">🚪</div>
        <div>
            <p>Total Kamar</p>
            <h2><?= $totalKamar ?></h2>
            <small><?= $kamarTerisi ?> terisi · <?= $kamarKosong ?> kosong</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon blue">👥</div>
        <div>
            <p>Penghuni Aktif</p>
            <h2><?= $penghuniAktif ?></h2>
            <small>Menempati kamar</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon orange">💰</div>
        <div>
            <p>Pemasukan Bulan Ini</p>
            <h2 style="font-size: 18px;">Rp <?= number_format((float) $pemasukan['total'], 0, ',', '.') ?></h2>
            <small><?= (int) $pemasukan['jumlah_trx'] ?> transaksi pembayaran</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon purple">🧾</div>
        <div>
            <p>Tagihan Belum Lunas</p>
            <h2><?= (int) $tunggakan['jumlah_tagihan'] ?></h2>
            <small>Sisa Rp <?= number_format((float) $tunggakan['total_sisa'], 0, ',', '.') ?></small>
        </div>
    </div>

</div>

<!-- CONTENT PANEL -->
<div class="content-grid">

    <div class="panel">
        <div class="panel-header">
            <h3>Monitoring Pembayaran</h3>
            <a href="index.php?page=tagihan">
                Lihat Semua
            </a>
        </div>
<?php if (empty($monitoring)): ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <p>Belum ada data tagihan.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kamar</th>
                            <th>Penghuni</th>
                            <th>Periode</th>
                            <th>Sisa Tagihan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($monitoring as $row): ?>
                            <?php $style = $badgeStyles[$row['status']] ?? 'background:#eee;color:#555;'; ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['nomor_kamar'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= date('M Y', strtotime($row['periode'])) ?></td>
                                <td>Rp <?= number_format((float) $row['sisa_tagihan'], 0, ',', '.') ?></td>
                                <td>
                                    <span style="display:inline-block;padding:4px 10px;border-radius:12px;font-size:11px;font-weight:bold;<?= $style ?>">
                                        <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <div class="panel">
        <div class="panel-header">
            <h3>Menu Cepat</h3>
        </div>

        <div class="quick-menu">
            <a href="index.php?page=kamar">
                <span>🚪</span>
                <div>
                    <strong>Data Kamar</strong>
                    <small>Kelola kamar &amp; harga sewa</small>
                </div>
            </a>
            <a href="index.php?page=penghuni">
                <span>👥</span>
                <div>
                    <strong>Data Penghuni</strong>
                    <small>Kelola penghuni kost</small>
                </div>
            </a>
            <a href="index.php?page=tagihan">
                <span>🧾</span>
                <div>
                    <strong>Data Tagihan</strong>
                    <small>Cek tagihan &amp; jatuh tempo</small>
                </div>
            </a>
            <a href="index.php?page=pembayaran">
                <span>💰</span>
                <div>
                    <strong>Pembayaran</strong>
                    <small>Catat &amp; riwayat pembayaran</small>
                </div>
            </a>
        </div>
    </div>
</div>