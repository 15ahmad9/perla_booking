<?php $title = 'About Perla';
include __DIR__ . '/../includes/header.php'; ?>
<section class="page-banner about-banner">
    <img src="<?= e(url('assets/images/perla-salon-hero.webp')) ?>" alt="">
    <div class="page-banner-inner">
        <h1>Beauty, made effortless.</h1>
        <p>Perla connects customers with women's salons and beauty clinics in one convenient appointment platform.</p><a class="btn-primary" href="<?= e(url('public/services.php')) ?>">Explore services →</a>
    </div>
</section>
<section class="container discovery-section">
    <div class="section-heading">
        <div>
            <h2>How Perla works</h2>
            <p>Your next appointment in three simple steps.</p>
        </div>
    </div>
    <div class="card-container about-steps">
        <article class="card">
            <h3>Find a salon or clinic</h3>
            <p>Browse available locations, services, prices and opening hours.</p>
        </article>
        <article class="card">
            <h3>Choose your appointment</h3>
            <p>Sign in, select a service and choose a date and time.</p>
        </article>
        <article class="card">
            <h3>Manage your bookings</h3>
            <p>View your appointments and their status in your account.</p>
        </article>
    </div>
    <div class="about-contact">
        <h2>Need assistance?</h2><a class="btn-custom" href="<?= e(url('public/contact.php')) ?>">Contact Us →</a>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>