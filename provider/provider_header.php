<header class="provider-header"><a class="panel-website" href="<?= e(url('public/index.php')) ?>">← Visit Website</a>
    <div class="panel-user"><span class="panel-avatar" aria-hidden="true"><?= e(strtoupper(substr($_SESSION['name'] ?? 'Provider', 0, 1))) ?></span><span><?= e($_SESSION['name'] ?? '') ?></span></div>
</header>