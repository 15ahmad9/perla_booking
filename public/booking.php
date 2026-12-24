<?php require_once __DIR__ . '/../includes/functions.php';
require_role('customer');
$id = (int)($_GET['service_id'] ?? 0);
$s = q('SELECT s.*,a.name AS salon_name FROM services s JOIN salons a ON a.id=s.salon_id WHERE s.id=?', [$id])->fetch();
if (!$s) {
    http_response_code(404);
    exit('Service not found');
}
$error = '';
if (post()) {
    try {
        booking_save(uid(), $id, $_POST['booking_date'] ?? '', $_POST['booking_time'] ?? '');
        go('public/account.php?booked=1');
    } catch (RuntimeException $ex) {
        $error = $ex instanceof PDOException ? 'Could not save appointment.' : $ex->getMessage();
    }
}
include __DIR__ . '/../includes/header.php'; ?>
<section class="container booking-layout">
    <div class="section-heading field-wide">
        <div><a class="text-link" href="<?= e(url('public/services.php?salon_id=' . (int)$s['salon_id'])) ?>">← Back to services</a>
            <h1>Book your appointment</h1>
        </div>
    </div>
    <article class="booking-summary">
        <img src="<?= e(url('assets/images/' . ($s['category'] === 'beauty_clinic' ? 'perla-beauty-clinics.webp' : 'perla-women-salons.webp'))) ?>" alt="">
        <div>
            <h2><?= e($s['name']) ?></h2>
            <p><?= e($s['salon_name']) ?></p>
            <dl>
                <dt>Duration</dt>
                <dd><?= e($s['duration_minutes']) ?> min</dd>
                <dt>Price</dt>
                <dd>JD <?= e(number_format((float)$s['price'], 2)) ?></dd>
            </dl>
        </div>
    </article>
    <div class="form-panel">
        <h2>Choose date and time</h2>
        <p class="muted">Select a future appointment within the location's opening hours.</p>
        <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form method="post"><?= token() ?><label>Date<input type="date" name="booking_date" min="<?= date('Y-m-d') ?>" value="<?= e($_POST['booking_date'] ?? '') ?>" required></label><label>Time<input type="time" name="booking_time" value="<?= e($_POST['booking_time'] ?? '') ?>" required></label><button class="btn-custom form-submit">Confirm Booking →</button></form>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>