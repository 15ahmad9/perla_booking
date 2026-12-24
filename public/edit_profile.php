<?php require_once __DIR__ . '/../includes/functions.php';
require_role('customer', 'provider', 'admin');
$u = q('SELECT * FROM users WHERE id=?', [uid()])->fetch();
$error = '';
if (post()) {
    $f = trim($_POST['first_name']);
    $l = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $birth = $_POST['birth_date'] ?: null;
    $pw = $_POST['password'] ?? '';
    if (!$f || !$l || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($pw && strlen($pw) < 8)) $error = 'Invalid details or password.';
    else {
        try {
            q('UPDATE users SET name=?,first_name=?,last_name=?,email=?,phone=?,birth_date=?,city=? WHERE id=?', [$f . ' ' . $l, $f, $l, $email, $_POST['phone'], $birth, $_POST['city'], uid()]);
            if ($pw) q('UPDATE users SET password=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), uid()]);
            $_SESSION['name'] = $f . ' ' . $l;
            go('public/view_profile.php');
        } catch (PDOException $ex) {
            $error = 'Update failed. Check your email and details.';
        }
    }
}
include __DIR__ . '/../includes/header.php'; ?>
<section class="container profile-layout">
    <div class="section-heading">
        <div><a class="text-link" href="view_profile.php">← My profile</a>
            <h1>Edit Profile</h1>
            <p>Update your personal details.</p>
        </div>
    </div>
    <div class="form-panel"><?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form method="post" class="field-grid"><?= token() ?><?php foreach (['first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone', 'birth_date' => 'Date of birth', 'city' => 'City', 'password' => 'New password (optional)'] as $k => $label): ?><label class="<?= in_array($k, ['email', 'password']) ? 'field-wide' : '' ?>"><?= $label ?><input name="<?= $k ?>" type="<?= ['email' => 'email', 'birth_date' => 'date', 'password' => 'password', 'phone' => 'tel'][$k] ?? 'text' ?>" value="<?= $k === 'password' ? '' : e($u[$k]) ?>" <?= in_array($k, ['first_name', 'last_name', 'email']) ? 'required' : '' ?>></label><?php endforeach; ?><div class="field-wide form-actions"><button class="btn-custom">Save Changes</button><a class="text-link" href="view_profile.php">Cancel</a></div>
        </form>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>