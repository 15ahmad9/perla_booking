</main>
<footer class="home-footer">
    <div class="home-footer-inner">
        <div class="home-footer-brand">
            <a class="home-footer-logo" href="<?= e(url('public/index.php')) ?>">PERLA<span>.</span></a>
            <p>Beauty, made effortless.</p>
            <p>Find your next beauty experience and book at a time that suits you.</p>
        </div>
        <div class="home-footer-links">
            <h2>Explore Perla</h2>
            <a href="<?= e(url('public/index.php')) ?>">Home</a>
            <a href="<?= e(url('public/services.php')) ?>">Services</a>
            <a href="<?= e(url('public/about.php')) ?>">About Us</a>
            <a href="<?= e(url('public/contact.php')) ?>">Contact Us</a>
        </div>
        <div class="home-footer-links">
            <h2>Categories</h2>
            <a href="<?= e(url('public/categories/women.php')) ?>">Women's Salons</a>
            <a href="<?= e(url('public/categories/clinic.php')) ?>">Beauty Clinics</a>
        </div>
        <div class="home-footer-links">
            <h2>Account</h2>
            <?php if (uid()): ?>
                <a href="<?= e(url('public/account.php')) ?>">My Account</a>
                <a href="<?= e(url('public/view_profile.php')) ?>">My Profile</a>
            <?php else: ?>
                <a href="<?= e(url('auth/login.php')) ?>">Login</a>
                <a href="<?= e(url('auth/register.php')) ?>">Register</a>
            <?php endif; ?>
            <a href="<?= e(url('public/contact.php')) ?>">Need help?</a>
        </div>
    </div>
    <div class="home-footer-bottom">© <?= date('Y') ?> Perla. All rights reserved.</div>
</footer>
<script>
    const t = document.querySelector('.menu-toggle');
    t?.addEventListener('click', () => {
        const open = document.querySelector('.nav-links').classList.toggle('active');
        t.setAttribute('aria-expanded', open);
    });
</script>
</body>

</html>