<?php
$nama_user = (string) ($nama_user ?? 'Administrator');
?>

<header class="topbar">

    <button class="toggle-sidebar" onclick="toggleSidebar()">
        ☰
    </button>

    <div class="topbar-title">
        <h3><?= htmlspecialchars($pageTitle) ?></h3>
        <small><?= htmlspecialchars($pageSubtitle ?? 'Selamat datang di WEB KOST') ?></small>
    </div>

    <div class="user-profile">
        <div class="avatar">
            <?= strtoupper(substr($nama_user, 0, 1)) ?>
        </div>

        <div>
            <strong><?= htmlspecialchars($nama_user) ?></strong>
            <small>Administrator</small>
        </div>
    </div>

</header>

<div class="breadcrumb">
    <span>Home</span>
    <span>/</span>
    <strong><?= htmlspecialchars($breadcrumb) ?></strong>
</div>

<section class="content">
