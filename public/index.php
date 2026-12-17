<?php require_once __DIR__.'/../includes/functions.php'; $pageStylesheet = 'css/home_hero.css'; include __DIR__.'/../includes/header.php'; ?>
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
    (function () {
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
<section class="categories container" id="beauty-categories"><h2>Find your next beauty experience</h2><div class="card-container"><a class="card category-card" href="categories/women.php"><span>✦</span><h3>Women's Salons</h3><p>Hair, nails and beauty care</p></a><a class="card category-card" href="categories/clinic.php"><span>✧</span><h3>Beauty Clinics</h3><p>Explore professional aesthetic services</p></a></div></section>
<?php if(role()==='customer'): ?><section class="container"><h2>Recommended for you</h2><?php require __DIR__.'/../includes/recommendations.php'; $services=recommendations(uid()); include __DIR__.'/../includes/service_cards.php'; ?></section><?php endif; ?>
<section class="container"><h2>Trending services</h2><?php $services=q("SELECT s.*,a.name AS salon_name,COUNT(b.id) AS popularity FROM services s JOIN salons a ON a.id=s.salon_id LEFT JOIN bookings b ON b.service_id=s.id AND b.status IN ('confirmed','completed') GROUP BY s.id,a.name ORDER BY popularity DESC,s.id DESC LIMIT 6")->fetchAll();include __DIR__.'/../includes/service_cards.php'; ?></section>
<?php include __DIR__.'/../includes/footer.php'; ?>
