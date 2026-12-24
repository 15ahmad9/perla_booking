<?php require_once __DIR__ . '/../includes/functions.php';
$id = (int)($_GET['salon_id'] ?? 0);
$salon = $id ? q('SELECT * FROM salons WHERE id=?', [$id])->fetch() : null;
if ($id && !$salon) {
    http_response_code(404);
    exit('Salon not found');
}
$services = q('SELECT s.*,a.name AS salon_name FROM services s JOIN salons a ON a.id=s.salon_id' . ($id ? ' WHERE s.salon_id=?' : ''), $id ? [$id] : [])->fetchAll();
$title = $salon ? $salon['name'] . ' | Perla' : 'Services | Perla';
include __DIR__ . '/../includes/header.php'; ?>
<section class="page-banner services-banner">
    <img src="<?= e($salon && !empty($salon['image']) ? url('uploads/salons/' . rawurlencode($salon['image'])) : url('assets/images/' . (($salon['category'] ?? 'women') === 'clinic' ? 'perla-beauty-clinics.webp' : 'perla-women-salons.webp'))) ?>" alt="">
    <div class="page-banner-inner">
        <a class="breadcrumb" href="<?= e(url($salon ? 'public/categories/' . ($salon['category'] === 'clinic' ? 'clinic' : 'women') . '.php' : 'public/index.php')) ?>"><?= $salon ? 'Back to locations' : 'Home' ?></a>
        <h1><?= e($salon['name'] ?? 'Discover beauty services') ?></h1>
        <?php if ($salon): ?><p><?= e($salon['location']) ?> · <?= e(substr($salon['opening_time'], 0, 5)) ?> – <?= e(substr($salon['closing_time'], 0, 5)) ?></p><?php else: ?><p>Choose a service, find a convenient time and book your next visit.</p><?php endif; ?>
    </div>
</section>
<section class="container discovery-section">
    <div class="section-heading">
        <div>
            <h2>Available services</h2>
            <p><?= count($services) ?> <?= count($services) === 1 ? 'service' : 'services' ?> to explore</p>
        </div><?php if ($salon): ?><a class="text-link" href="<?= e(url('public/services.php')) ?>">View all services →</a><?php endif; ?>
    </div>
    <?php include __DIR__ . '/../includes/service_cards.php'; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>