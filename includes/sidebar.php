<div class="sidebar-menu">

    <div class="menu-label">MENU UTAMA</div>

<a href="index.php?page=dashboard"
   class="menu-item <?= $menuAktif == 'dashboard' ? 'active' : '' ?>">
    <span>▦</span> Dashboard
</a>

<a href="index.php?page=kamar"
   class="menu-item <?= $menuAktif == 'kamar' ? 'active' : '' ?>">
    <span>🚪</span> Kamar
</a>

<a href="index.php?page=penghuni"
   class="menu-item <?= $menuAktif == 'penghuni' ? 'active' : '' ?>">
    <span>👥</span> Penghuni
</a>

<a href="index.php?page=tagihan"
   class="menu-item <?= $menuAktif == 'tagihan' ? 'active' : '' ?>">
    <span>🧾</span> Tagihan
</a>

<a href="index.php?page=pembayaran"
    class="menu-item <?= $menuAktif == 'pembayaran' ? 'active' : '' ?>">
    <span>💰</span> Pembayaran
</a>

</div>
