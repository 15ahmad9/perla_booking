<?php if ($services): ?>
    <div class="home-service-grid">
        <?php foreach ($services as $s): ?>
            <article class="home-service-card">
                <div class="home-service-top">
                    <p class="home-service-category"><?= $s['category'] === 'beauty_clinic' ? 'Beauty Clinic' : "Women's Salon" ?></p>
                    <p class="home-service-time"><?= (int) $s['duration_minutes'] ?> min</p>
                </div>
                <h3><?= e($s['name']) ?></h3>
                <p class="home-service-provider"><?= e($s['salon_name']) ?></p>
                <?php if (!empty($s['description'])): ?>
                    <p class="home-service-description"><?= e($s['description']) ?></p>
                <?php endif; ?>
                <div class="home-service-bottom">
                    <p class="home-service-price"><small>JD</small> <?= e(number_format((float) $s['price'], 2)) ?></p>
                    <a class="home-service-book" href="<?= e(url('public/booking.php?service_id=' . (int) $s['id'])) ?>">Book Now <span aria-hidden="true">→</span></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="home-empty">
        <p>No services available yet.</p>
        <a class="home-text-link" href="<?= e(url('public/services.php')) ?>">Browse services <span aria-hidden="true">→</span></a>
    </div>
<?php endif; ?>