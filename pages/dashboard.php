
<?php
// Konten halaman Dashboard
?>

<!-- SUMMARY CARDS -->
<div class="summary-grid">

    <div class="summary-card">
        <div class="card-icon green">🚪</div>
        <div>
            <p>Total Kamar</p>
            <h2>0</h2>
            <small>Kelola kamar &amp; harga sewa</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon blue">👥</div>
        <div>
            <p>Penghuni Aktif</p>
            <h2>0</h2>
            <small>Menempati kamar</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon orange">💰</div>
        <div>
            <p>Pemasukan Bulan Ini</p>
            <h2>0</h2>
            <small>Transaksi pembayaran</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon purple">🧾</div>
        <div>
            <p>Tagihan Belum Lunas</p>
            <h2>0</h2>
            <small>Sisa tagihan</small>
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

        <div class="empty-state">
            <div class="empty-icon">▤</div>
            <p>Belum ada aktivitas pembayaran.</p>
        </div>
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
