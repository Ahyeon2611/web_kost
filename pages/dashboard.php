
<?php
// Konten halaman Dashboard
?>

<!-- SUMMARY CARDS -->
<div class="summary-grid">

    <div class="summary-card">
        <div class="card-icon green">▣</div>
        <div>
            <p>Total Produk</p>
            <h2>0</h2>
            <small>Produk terdaftar</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon blue">☷</div>
        <div>
            <p>Total Menu</p>
            <h2>0</h2>
            <small>Menu tersedia</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon orange">🛒</div>
        <div>
            <p>Pembelian Hari Ini</p>
            <h2>0</h2>
            <small>Transaksi pembelian</small>
        </div>
    </div>

    <div class="summary-card">
        <div class="card-icon purple">▤</div>
        <div>
            <p>Penjualan Hari Ini</p>
            <h2>0</h2>
            <small>Transaksi penjualan</small>
        </div>
    </div>

</div>

<!-- CONTENT PANEL -->
<div class="content-grid">

    <div class="panel">
        <div class="panel-header">
            <h3>Aktivitas Terbaru</h3>
            <a href="index.php?page=penjualan">
                Lihat Semua
            </a>
        </div>

        <div class="empty-state">
            <div class="empty-icon">▤</div>
            <p>Belum ada aktivitas transaksi.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h3>Menu Cepat</h3>
        </div>

        <div class="quick-menu">

            <a href="index.php?page=produk">
                <span>▣</span>
                <div>
                    <strong>Data Produk</strong>
                    <small>Kelola produk</small>
                </div>
            </a>

            <a href="index.php?page=pembelian">
                <span>🛒</span>
                <div>
                    <strong>Pembelian</strong>
                    <small>Catat pembelian</small>
                </div>
            </a>

            <a href="index.php?page=penjualan">
                <span>▤</span>
                <div>
                    <strong>Penjualan</strong>
                    <small>Catat penjualan</small>
                </div>
            </a>

        </div>
    </div>

</div>
