<?php require_once __DIR__ . '/../../includes/functions.php';
require_role('provider');
require __DIR__ . '/../../includes/panel.php';
$u = q('SELECT * FROM users WHERE id=?', [uid()])->fetch();
$error = '';
if (post()) {
    try {
        $f = trim($_POST['first_name']);
        $l = trim($_POST['last_name']);
        if (!$f || !$l || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid details.');
        q('UPDATE users SET name=?,first_name=?,last_name=?,email=?,phone=?,birth_date=?,city=? WHERE id=?', [$f . ' ' . $l, $f, $l, $_POST['email'], $_POST['phone'], $_POST['birth_date'] ?: null, $_POST['city'], uid()]);
        $_SESSION['name'] = $f . ' ' . $l;
        go('provider/profile/view_profile.php');
    } catch (RuntimeException $ex) {
        $error = 'Could not update profile.';
    }
}
panel_start('Edit Profile');
echo '<p class="error">' . e($error) . '</p><form method="post">' . token();
foreach (['first_name', 'last_name', 'email', 'phone', 'birth_date', 'city'] as $k) field($k, ucwords(str_replace('_', ' ', $k)), $u[$k], ['email' => 'email', 'birth_date' => 'date'][$k] ?? 'text', in_array($k, ['first_name', 'last_name', 'email']));
echo '<button class="btn-custom">Save Changes</button></form>';
panel_end();
