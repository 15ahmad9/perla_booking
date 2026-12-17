<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('customer', 'provider', 'admin');

if (post()) {
    require_role('customer');
    $id = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    $notice = ['type' => 'error', 'text' => 'Invalid booking request.'];

    if (($_POST['action'] ?? '') === 'delete_booking' && $id) {
        try {
            // Ownership and allowed status are checked atomically in the DELETE.
            // Retain completed appointments for the customer's booking history.
            $deleted = q(
                "DELETE FROM bookings
                 WHERE id = ? AND user_id = ?
                 AND status IN ('pending', 'confirmed', 'cancelled')",
                [$id, uid()]
            )->rowCount();

            $notice = $deleted === 1
                ? ['type' => 'success', 'text' => 'Booking deleted successfully.']
                : ['type' => 'error', 'text' => 'Booking not found or it cannot be deleted.'];
        } catch (PDOException $ex) {
            $notice['text'] = 'Unable to delete the booking. Please try again.';
        }
    }

    $_SESSION['customer_booking_notice'] = $notice;
    go('public/account.php');
}

$notice = $_SESSION['customer_booking_notice'] ?? null;
unset($_SESSION['customer_booking_notice']);

$rows = q(
    'SELECT b.*, s.name AS service_name, a.name AS salon_name
     FROM bookings b
     JOIN services s ON s.id = b.service_id
     JOIN salons a ON a.id = s.salon_id
     WHERE b.user_id = ?
     ORDER BY b.booking_date DESC, b.booking_time DESC',
    [uid()]
)->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<section class="container">
    <h1>Welcome, <?= e($_SESSION['name']) ?></h1>
    <a class="btn-custom" href="view_profile.php">View Profile</a>
    <?php if (isset($_GET['booked'])): ?>
        <p class="success">Appointment requested successfully.</p>
    <?php endif; ?>
    <?php if ($notice): ?>
        <p class="<?= e($notice['type']) ?>" role="status"><?= e($notice['text']) ?></p>
    <?php endif; ?>

    <h2>My Bookings</h2>
    <div class="table-wrap">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Salon</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <?php if (role() === 'customer'): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $b): ?>
                    <tr>
                        <?php foreach (['salon_name', 'service_name', 'booking_date', 'booking_time', 'status'] as $k): ?>
                            <td><?= e($b[$k]) ?></td>
                        <?php endforeach; ?>
                        <?php if (role() === 'customer'): ?>
                            <td>
                                <?php if (in_array($b['status'], ['pending', 'confirmed', 'cancelled'], true)): ?>
                                    <form method="POST" class="customer-delete-booking"
                                          onsubmit="return confirm('Are you sure you want to permanently delete this booking?');"
                                          style="display:inline-block;margin:0;padding:0;background:transparent;border:0;box-shadow:none;">
                                        <?= token() ?>
                                        <input type="hidden" name="action" value="delete_booking">
                                        <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                        <button type="submit" class="btn-custom"
                                                style="background:#a12135;color:#fff;padding:8px 13px;border-radius:6px;font-size:13px;white-space:nowrap;">
                                            Delete Booking
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:#696572;font-size:13px;">—</span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!$rows): ?>
        <p>No bookings yet.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
