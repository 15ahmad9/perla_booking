<?php require_once __DIR__ . '/../../includes/functions.php';
require_role('provider');
require __DIR__ . '/../../includes/panel.php';
$u = q('SELECT * FROM users WHERE id=?', [uid()])->fetch();
panel_start('My Profile'); ?>
<div class="panel-profile">
    <div class="panel-profile-heading"><span class="panel-avatar"><?= e(strtoupper(substr($u['name'], 0, 1))) ?></span>
        <div>
            <h2><?= e($u['name']) ?></h2>
            <p><?= e($u['email']) ?></p>
        </div>
    </div>
    <dl class="panel-profile-details"><?php foreach (['name' => 'Full name', 'email' => 'Email', 'phone' => 'Phone', 'birth_date' => 'Date of birth', 'city' => 'City'] as $k => $label): ?><div>
                <dt><?= e($label) ?></dt>
                <dd><?= e(($u[$k] ?? '') ?: 'Not provided') ?></dd>
            </div><?php endforeach; ?></dl>
    <a class="btn-custom" href="edit_profile.php">Edit Profile →</a>
</div>
<?php panel_end(); ?>