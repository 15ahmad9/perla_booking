<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('provider');
require __DIR__ . '/../../includes/panel.php';

// Only allow status transitions that do not reopen a closed appointment.
$transitions = [
    'pending'   => ['confirmed', 'cancelled'],
    'confirmed' => ['completed', 'cancelled'],
    'completed' => [],
    'cancelled' => []
];

if (post()) {
    $id = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    $next = $_POST['status'] ?? '';
    $notice = ['type' => 'error', 'text' => 'Invalid booking or status.'];

    if ($id && is_string($next)) {
        try {
            $booking = q(
                'SELECT b.status FROM bookings b
                 JOIN services s ON s.id = b.service_id
                 WHERE b.id = ? AND s.provider_id = ?',
                [$id, uid()]
            )->fetch();

            if ($booking && in_array($next, $transitions[$booking['status']] ?? [], true)) {
                // Ownership and previous status are checked again in the UPDATE.
                // Do not change the service, appointment time or saved duration.
                $updated = q(
                    'UPDATE bookings b
                     JOIN services s ON s.id = b.service_id
                     SET b.status = ?
                     WHERE b.id = ? AND s.provider_id = ? AND b.status = ?',
                    [$next, $id, uid(), $booking['status']]
                )->rowCount();

                $notice = $updated === 1
                    ? ['type' => 'success', 'text' => 'Booking status updated successfully.']
                    : ['type' => 'error', 'text' => 'Booking changed. Please refresh and try again.'];
            } elseif ($booking) {
                $notice['text'] = 'This status change is not allowed.';
            }
        } catch (PDOException $ex) {
            $notice['text'] = 'Unable to update the booking status. Please try again.';
        }
    }

    $_SESSION['provider_booking_notice'] = $notice;
    go('provider/bookings/provider_bookings.php');
}

$notice = $_SESSION['provider_booking_notice'] ?? null;
unset($_SESSION['provider_booking_notice']);

$bookings = q(
    'SELECT b.id, b.booking_date, b.booking_time, b.status,
            u.name AS customer_name, s.name AS service_name, a.name AS salon_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     JOIN services s ON s.id = b.service_id
     JOIN salons a ON a.id = s.salon_id
     WHERE s.provider_id = ?
     ORDER BY b.id DESC',
    [uid()]
)->fetchAll();

// Include page-specific styles in the HTML head, avoiding stale browser CSS.
panel_start('My Bookings', file_get_contents(__DIR__ . '/../../css/provider_bookings.css'));
?>
<a class="btn-custom" href="add_booking.php">+ Add Booking</a>
<?php if ($notice): ?>
    <p class="<?= e($notice['type']) ?>" role="status"><?= e($notice['text']) ?></p>
<?php endif; ?>

<div class="table-wrap">
    <table class="provider-table booking-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Salon</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
                <?php
                $status = $booking['status'];
                $options = $transitions[$status] ?? [];
                $id = (int) $booking['id'];
                ?>
                <tr>
                    <td><?= $id ?></td>
                    <td><?= e($booking['customer_name']) ?></td>
                    <td><?= e($booking['service_name']) ?></td>
                    <td><?= e($booking['salon_name']) ?></td>
                    <td><?= e($booking['booking_date']) ?></td>
                    <td><?= e(substr($booking['booking_time'], 0, 5)) ?></td>
                    <td class="booking-status-cell">
                        <span class="booking-status status-<?= e($status) ?>">
                            <?= e(ucfirst($status)) ?>
                        </span>
                        <?php if ($options): ?>
                            <form method="POST" class="booking-status-form">
                                <?= token() ?>
                                <input type="hidden" name="booking_id" value="<?= $id ?>">
                                <select name="status" aria-label="New status for booking <?= $id ?>" required>
                                    <option value="">Change status...</option>
                                    <?php foreach ($options as $option): ?>
                                        <option value="<?= e($option) ?>"><?= e(ucfirst($option)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn-custom status-update">
                                    Update Status
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="booking-actions">
                        <a class="action-edit" href="edit_booking.php?id=<?= $id ?>">Edit</a>
                        <a class="action-delete" href="delete_booking.php?id=<?= $id ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$bookings): ?>
                <tr>
                    <td colspan="8">No bookings yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php panel_end(); ?>