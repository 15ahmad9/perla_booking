<?php
require_once __DIR__ . '/../includes/functions.php';
$error = '';
if (post()) {
    $f = trim($_POST['first_name'] ?? '');
    $l = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';
    $birth = $_POST['birth_date'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $birth);
    if (!$f || !$l || !$phone || !$city || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8 || !$d || $d->format('Y-m-d') !== $birth || $d > new DateTimeImmutable()) $error = 'Please enter valid details and a password of at least 8 characters.';
    else if (q('SELECT id FROM users WHERE email=?', [$email])->fetch()) $error = 'Email already registered.';
    else {
        try {
            q("INSERT INTO users(name,first_name,last_name,email,password,phone,birth_date,city,role) VALUES(?,?,?,?,?,?,?,?,'customer')", [$f . ' ' . $l, $f, $l, $email, password_hash($pw, PASSWORD_DEFAULT), $phone, $birth, $city]);
            go('auth/login.php?registered=1');
        } catch (PDOException $ex) {
            $error = 'Registration could not be completed.';
        }
    }
}
include __DIR__ . '/../includes/header.php'; ?>
<section class="container auth-layout register-layout">
    <div class="auth-photo register-photo">
        <div>
            <h2>Your beauty. Your time.</h2>
            <p>Book at a time that suits you.</p>
        </div>
    </div>
    <div class="form-panel auth-panel">
        <h1>Create your account</h1>
        <p class="muted">Enter your details to start booking.</p>
        <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form method="post" class="field-grid"><?= token() ?>
            <?php foreach (['first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'password' => 'Password', 'phone' => 'Phone number', 'birth_date' => 'Date of birth', 'city' => 'City'] as $k => $label): ?>
                <label class="<?= in_array($k, ['email', 'password', 'city']) ? 'field-wide' : '' ?>"><?= $label ?><input name="<?= $k ?>" type="<?= ['email' => 'email', 'password' => 'password', 'birth_date' => 'date', 'phone' => 'tel'][$k] ?? 'text' ?>" required <?= $k === 'password' ? 'minlength="8" autocomplete="new-password"' : '' ?> value="<?= $k === 'password' ? '' : e($_POST[$k] ?? '') ?>"><?php if ($k === 'password'): ?><small>At least 8 characters.</small><?php endif; ?></label>
            <?php endforeach; ?>
            <button class="btn-custom form-submit field-wide">Create account →</button>
        </form>
        <p class="form-footnote">Already have an account? <a href="login.php">Sign in</a></p>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>