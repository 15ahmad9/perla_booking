<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Perla | Beauty appointments') ?></title>
    <link rel="stylesheet" href="<?= e(url('css/style.css')) ?>?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>"><?php $pageStylesheet = $pageStylesheet ?? 'css/home_hero.css';
                                                                                                                    if (isset($pageStylesheet)): ?>
        <link rel="stylesheet" href="<?= e(url($pageStylesheet)) ?>?v=<?= (int) filemtime(__DIR__ . '/../' . $pageStylesheet) ?>"><?php endif; ?><?php if (empty($homeFooter)): ?>
        <link rel="stylesheet" href="<?= e(url('css/inner_pages.css')) ?>?v=<?= filemtime(__DIR__ . '/../css/inner_pages.css') ?>"><?php endif; ?>
</head>

<body class="<?= empty($homeFooter) ? 'site-inner' : 'site-home' ?>">
    <nav class="navbar"><a class="logo" href="<?= url('public/index.php') ?>">PERLA<span>.</span></a><button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">☰</button>
        <div class="nav-links">
            <?php foreach (['Home' => 'public/index.php', 'Services' => 'public/services.php', 'Contact Us' => 'public/contact.php', 'About' => 'public/about.php'] as $label => $path): ?><a href="<?= e(url($path)) ?>" <?= ($_SERVER['SCRIPT_NAME'] ?? '') === url($path) ? 'aria-current="page"' : '' ?>><?= $label ?></a><?php endforeach; ?>
            <?php if (uid()): ?><a href="<?= url('public/account.php') ?>">Account</a><?php if (role() === 'admin'): ?><a href="<?= url('admin/admin_dashboard.php') ?>">Admin Dashboard</a><?php elseif (role() === 'provider'): ?><a href="<?= url('provider/provider_dashboard.php') ?>">Provider Dashboard</a><?php endif; ?><form method="post" action="<?= url('auth/logout.php') ?>"><?= token() ?><button class="nav-button">Logout</button></form><?php else: ?><a href="<?= url('auth/login.php') ?>">Login</a><a href="<?= url('auth/register.php') ?>">Register</a><?php endif; ?></div>
    </nav>
    <main>