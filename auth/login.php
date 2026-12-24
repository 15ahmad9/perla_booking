<?php
require_once __DIR__ . '/../includes/functions.php';
$error = '';
$redirect = $_GET['redirect'] ?? '';
if (post()) {
    $u = q('SELECT * FROM users WHERE email=?', [trim($_POST['email'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION = ['user_id' => (int)$u['id'], 'name' => $u['name'], 'role' => $u['role']];
        if ($u['role'] === 'customer' && str_starts_with($redirect, BASE_URL . '/public/') && !preg_match('/[\r\n\\\\]/', $redirect)) {
            header('Location: ' . $redirect);
            exit;
        }
        go(match ($u['role']) {
            'admin' => 'admin/admin_dashboard.php',
            'provider' => 'provider/provider_dashboard.php',
            default => 'public/account.php'
        });
    }
    $error = 'Invalid email or password.';
}
include __DIR__ . '/../includes/header.php'; ?>
<section class="container auth-layout">
    <div class="auth-photo login-photo">
        <div>
            <h2>Make time for you.</h2>
            <p>Discover and manage your beauty appointments.</p>
        </div>
    </div>
    <div class="form-panel auth-panel">
        <h1>Welcome back</h1>
        <p class="muted">Sign in to your Perla account.</p>
        <?php if (isset($_GET['registered'])): ?><p class="success" role="status">Account created. You can now sign in.</p><?php endif; ?>
        <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form method="post"><?= token() ?><label>Email<input type="email" name="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>"></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="btn-custom form-submit">Sign in →</button></form>
        <p class="form-footnote">New to Perla? <a href="register.php">Create an account</a></p>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>