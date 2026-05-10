<?php
require_once 'includes/header.php';
?>

<section class="hero">
    <div class="hero-text">
        <h1>Professional Auto Care & Maintenance</h1>
        <p>Book your vehicle service seamlessly. We provide top-notch mechanical services, repairs, and diagnostics. Quality you can trust, delivered by experts.</p>
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <?php if(isset($_SESSION['customer_id'])): ?>
                <a href="book_service.php" class="btn btn-primary" style="font-size: 1.125rem; padding: 0.75rem 1.5rem;">Book a Service</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary" style="font-size: 1.125rem; padding: 0.75rem 1.5rem;">Get Started</a>
            <?php endif; ?>
            <a href="#services" class="btn btn-outline" style="font-size: 1.125rem; padding: 0.75rem 1.5rem;">Our Services</a>
        </div>
    </div>
    <div class="hero-image">
        <div class="hero-img-placeholder">
            <i class="fa-solid fa-car-side"></i>
        </div>
    </div>
</section>

<section id="services" class="features">
    <h2>Why Choose AutoCare?</h2>
    <div class="grid">
        <div class="card">
            <div class="card-icon"><i class="fa-solid fa-wrench"></i></div>
            <h3>Expert Mechanics</h3>
            <p>Our team consists of highly skilled and certified professionals with years of experience.</p>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fa-solid fa-clock"></i></div>
            <h3>Fast Turnaround</h3>
            <p>We respect your time. Most standard services are completed within the same day.</p>
        </div>
        <div class="card">
            <div class="card-icon"><i class="fa-solid fa-tags"></i></div>
            <h3>Affordable Pricing</h3>
            <p>Transparent pricing with no hidden fees. Get the best value for your money.</p>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
