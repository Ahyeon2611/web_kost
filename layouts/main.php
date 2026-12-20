
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> - SIPESMA</title>

    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

<div class="app-container">

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h2>Web Kost</h2>
                <small>Management System</small>
            </div>
        </div>

        <?php require __DIR__ . '/../includes/sidebar.php'; ?>

    </aside>

    <main class="main-content">

        <?php require __DIR__ . '/../includes/header.php'; ?>

        <!-- Konten halaman berubah sesuai menu -->
        <?php require $contentFile; ?>

        <?php require __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
