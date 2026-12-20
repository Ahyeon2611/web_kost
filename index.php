<?php

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/app.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/controllers/pageController.php';

$page = $_GET['page'] ?? 'dashboard';

$controller = new PageController($pdo);
$controller->show($page);