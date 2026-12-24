<?php require_once __DIR__ . '/../includes/functions.php';
require_role('customer', 'provider', 'admin');
$u = q('SELECT * FROM users WHERE id=?', [uid()])->fetch();
include __DIR__ . '/../includes/header.php'; ?>
<section class="container profile-layout">
    <div class="section-heading">
        <div><a class="text-link" href="account.php">← My account</a>
            <h1>My Profile</h1>
        </div><a class="btn-custom" href="edit_profile.php">Edit Profile →</a>
    </div>
    <div class="profile-identity"><span class="profile-avatar" aria-hidden="true"><?= e(strtoupper(substr($u['name'], 0, 1))) ?></span>
        <div>
            <h2><?= e($u['name']) ?></h2>
            <p><?= e($u['email']) ?></p>
        </div>
    </div>
    <dl class="profile profile-grid"><?php foreach (['name' => 'Full name', 'email' => 'Email', 'phone' => 'Phone', 'birth_date' => 'Date of birth', 'city' => 'City'] as $k => $label): ?><div>
                <dt><?= $label ?></dt>
                <dd><?= e(($u[$k] ?? '') ?: 'Not provided') ?></dd>
            </div><?php endforeach; ?></dl>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>