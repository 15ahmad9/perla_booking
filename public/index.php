<?php require_once __DIR__ . '/../includes/functions.php';
$pageStylesheet = 'css/home_hero.css';
$homeFooter = true;
include __DIR__ . '/../includes/header.php'; ?>
<section class="home-hero" aria-labelledby="home-hero-title">
    <img class="home-hero-photo"
        src="<?= e(url('assets/images/perla-salon-hero.webp')) ?>"
        alt="" fetchpriority="high" decoding="async">
    <div class="home-hero-content">
        <p class="home-hero-eyebrow">Your beauty. Your time.</p>
        <h1 id="home-hero-title">Make time<br>for <em>you.</em></h1>
        <p class="home-hero-description">Discover women's salons and beauty clinics, explore their services and book your next appointment with ease.</p>
        <div class="home-hero-actions">
            <a class="home-hero-button" href="<?= e(url('public/services.php')) ?>">Explore services <span aria-hidden="true">→</span></a>
            <a class="home-hero-secondary" href="#beauty-categories">Browse categories</a>
        </div>
    </div>
</section>
<script>
    (function() {
        const nav = document.querySelector('.navbar');
        const hero = document.querySelector('.home-hero');
        if (!nav || !hero) return;

        function fitHero() {
            hero.style.setProperty('--hero-nav-height', nav.getBoundingClientRect().height + 'px');
        }
        fitHero();
        if ('ResizeObserver' in window) new ResizeObserver(fitHero).observe(nav);
        else window.addEventListener('resize', fitHero);
    })();
</script>
<section class="home-section home-categories" id="beauty-categories" aria-labelledby="categories-title">
    <div class="home-section-inner">
        <div class="home-section-heading">
            <div>
                <h2 id="categories-title">Find your next beauty experience</h2>
                <p>Choose a salon or beauty clinic and discover the services available to book.</p>
            </div>
        </div>
        <div class="home-category-grid">
            <a class="home-category-card home-category-women" href="<?= e(url('public/categories/women.php')) ?>">
                <img src="<?= e(url('assets/images/perla-women-salons.webp')) ?>" alt="" loading="lazy" decoding="async">
                <div class="home-category-content">
                    <div>
                        <h3>Women's Salons</h3>
                        <p>Hair, nails and beauty care</p>
                    </div>
                    <span class="home-category-arrow" aria-hidden="true">→</span>
                </div>
            </a>
            <a class="home-category-card home-category-clinic" href="<?= e(url('public/categories/clinic.php')) ?>">
                <img src="<?= e(url('assets/images/perla-beauty-clinics.webp')) ?>" alt="" loading="lazy" decoding="async">
                <div class="home-category-content">
                    <div>
                        <h3>Beauty Clinics</h3>
                        <p>Explore aesthetic services and consultations</p>
                    </div>
                    <span class="home-category-arrow" aria-hidden="true">→</span>
                </div>
            </a>
        </div>
    </div>
</section>

<?php if (role() === 'customer'): ?>
    <section class="home-section home-recommendations" aria-labelledby="recommended-title">
        <div class="home-section-inner">
            <div class="home-section-heading">
                <div>
                    <h2 id="recommended-title">Recommended for you</h2>
                    <p>Discover services selected using your booking history and popular choices.</p>
                </div>
                <a class="home-text-link" href="<?= e(url('public/services.php')) ?>">Explore all services <span aria-hidden="true">→</span></a>
            </div>
            <?php require __DIR__ . '/../includes/recommendations.php';
            $services = recommendations(uid());
            include __DIR__ . '/../includes/home_service_cards.php'; ?>
        </div>
    </section>
<?php endif; ?>

<section class="home-section home-trending" id="trending-services" aria-labelledby="trending-title">
    <div class="home-section-inner">
        <div class="home-section-heading">
            <div>
                <h2 id="trending-title">Trending services</h2>
                <p>Explore popular appointments and find something for your next visit.</p>
            </div>
            <a class="home-text-link" href="<?= e(url('public/services.php')) ?>">View all services <span aria-hidden="true">→</span></a>
        </div>
        <?php $services = q("SELECT s.*,a.name AS salon_name,COUNT(b.id) AS popularity FROM services s JOIN salons a ON a.id=s.salon_id LEFT JOIN bookings b ON b.service_id=s.id AND b.status IN ('confirmed','completed') GROUP BY s.id,a.name ORDER BY popularity DESC,s.id DESC LIMIT 6")->fetchAll();
        include __DIR__ . '/../includes/home_service_cards.php'; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>