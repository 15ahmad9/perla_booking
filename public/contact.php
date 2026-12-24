<?php require_once __DIR__ . '/../includes/functions.php';
$message = '';
if (post()) {
    if (filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) && trim($_POST['name'] ?? '') && trim($_POST['subject'] ?? '') && trim($_POST['message'] ?? '')) {
        q('INSERT INTO contact_messages(name,email,subject,message) VALUES(?,?,?,?)', [$_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message']]);
        go('public/contact.php?sent=1');
    }
    $message = 'Please complete all fields.';
}
include __DIR__ . '/../includes/header.php'; ?>
<section class="container contact-layout">
    <div class="contact-intro">
        <h1>Let's get in touch.</h1>
        <p>Have a question about an appointment, your account or Perla? Send us a message.</p><a class="contact-link" href="<?= e(url('public/services.php')) ?>">Explore services →</a>
    </div>
    <div class="form-panel">
        <h2>Contact Us</h2>
        <?php if (isset($_GET['sent'])): ?><p class="success" role="status">Message sent.</p><?php endif; ?>
        <?php if ($message): ?><p class="error" role="alert"><?= e($message) ?></p><?php endif; ?>
        <form method="post"><?= token() ?><label>Name<input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label><label>Email<input name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>"></label><label>Subject<input name="subject" required value="<?= e($_POST['subject'] ?? '') ?>"></label><label>Message<textarea name="message" required><?= e($_POST['message'] ?? '') ?></textarea></label><button class="btn-custom form-submit">Send Message →</button></form>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>