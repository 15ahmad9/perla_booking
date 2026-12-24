<?php require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
require __DIR__ . '/../includes/panel.php';
panel_start('Welcome back, ' . $_SESSION['name']); ?>
<p class="panel-intro">Manage your locations, services, customers and appointments.</p>
<div class="stats-cards">
    <?php foreach (['Salons & Clinics' => ['salons', 'salons/manage_salons.php'], 'Services' => ['services', 'services/manage_services.php'], 'Bookings' => ['bookings', 'bookings/manage_bookings.php'], 'Messages' => ['contact_messages', 'messages/manage_messages.php'], 'Users' => ['users', 'users/manage_users.php']] as $label => [$table, $path]): ?>
        <a class="card stat-card" href="<?= e(url('admin/' . $path)) ?>"><span><?= e($label) ?></span><strong><?= (int)q('SELECT COUNT(*) FROM ' . $table)->fetchColumn() ?></strong><span class="stat-link">Manage →</span></a>
    <?php endforeach; ?>
</div>
<?php panel_end(); ?>