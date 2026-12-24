<?php require_once __DIR__ . '/../includes/functions.php';
require_role('provider');
require __DIR__ . '/../includes/panel.php';
panel_start('Welcome back, ' . $_SESSION['name']); ?>
<p class="panel-intro">Manage your services, appointments and profile.</p>
<div class="stats-cards">
    <?php foreach (['My Services' => ['SELECT COUNT(*) FROM services WHERE provider_id=?', 'services/manage_services.php'], 'My Bookings' => ['SELECT COUNT(*) FROM bookings b JOIN services s ON s.id=b.service_id WHERE s.provider_id=?', 'bookings/provider_bookings.php'], 'Customers' => ['SELECT COUNT(DISTINCT b.user_id) FROM bookings b JOIN services s ON s.id=b.service_id WHERE s.provider_id=?', 'bookings/provider_bookings.php']] as $label => [$sql, $path]): ?>
        <a class="card stat-card" href="<?= e(url('provider/' . $path)) ?>"><span><?= e($label) ?></span><strong><?= (int)q($sql, [uid()])->fetchColumn() ?></strong><span class="stat-link">View details →</span></a>
    <?php endforeach; ?>
</div>
<?php panel_end(); ?>