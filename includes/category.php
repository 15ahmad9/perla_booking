<?php
require_once __DIR__ . '/functions.php';
$salons = q('SELECT * FROM salons WHERE category=? ORDER BY name', [$category])->fetchAll();
$title = $heading . ' | Perla';
$photo = $category === 'women' ? 'perla-women-salons.webp' : 'perla-beauty-clinics.webp';
include __DIR__ . '/header.php';
?>
<section class="page-banner category-banner">
    <img src="<?= e(url('assets/images/' . $photo)) ?>" alt="">
    <div class="page-banner-inner">
        <a class="breadcrumb" href="<?= e(url('public/index.php')) ?>">Home</a>
        <h1><?= e($heading) ?></h1>
        <p><?= $category === 'women' ? 'Find your next hair, nail or beauty appointment.' : 'Explore beauty treatments and consultations at our partner clinics.' ?></p>
        <a class="btn-primary" href="#listings">Explore locations →</a>
    </div>
</section>
<section class="container discovery-section" id="listings">
    <div class="section-heading">
        <div>
            <h2>Find your next appointment</h2>
            <p><?= count($salons) ?> <?= count($salons) === 1 ? 'location' : 'locations' ?> available</p>
        </div><a class="text-link" href="<?= e(url('public/services.php')) ?>">All services →</a>
    </div>
    <div class="card-container listing-grid">
        <?php foreach ($salons as $s): ?>
            <article class="service-card listing-card">
                <img class="salon-image" loading="lazy" src="<?= e($s['image'] ? url('uploads/salons/' . rawurlencode($s['image'])) : url('assets/images/' . $photo)) ?>" alt="<?= e($s['image'] ? $s['name'] : '') ?>">
                <div class="listing-body">
                    <h3><?= e($s['name']) ?></h3>
                    <p class="muted"><?= e($s['location']) ?></p>
                    <p class="listing-hours">Opening hours · <?= e(substr($s['opening_time'], 0, 5)) ?> – <?= e(substr($s['closing_time'], 0, 5)) ?></p>
                    <div class="listing-bottom">
                        <div><small>Starting from</small><strong>JD <?= e(number_format((float)$s['price'], 2)) ?></strong></div><a class="btn-custom" href="<?= e(url('public/services.php?salon_id=' . (int)$s['id'])) ?>">View Services →</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$salons): ?><div class="empty-state">
            <h3>No locations yet</h3>
            <p>Explore other available services on Perla.</p><a class="btn-custom" href="<?= e(url('public/services.php')) ?>">Browse services</a>
        </div><?php endif; ?>
</section>
<?php include __DIR__ . '/footer.php'; ?>