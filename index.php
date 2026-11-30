<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect already-logged-in users straight to their portal
if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'clinic_staff':
            header("Location: /HealthConnect/staff/dashboard.php");
            exit;
        case 'patient':
            header("Location: /HealthConnect/patient/dashboard.php");
            exit;
        case 'admin':
            header("Location: /HealthConnect/admin/dashboard.php");
            exit;
    }
}

$pageTitle = "Home";
$activeNav = "";
require_once __DIR__ . '/includes/layout_header.php';
?>

<style>
    /* Full-page fixed background slideshow */
    .fullpage-slideshow {
        position: fixed;
        inset: 0;
        z-index: -2;
        background-color: #0b3b36;
        overflow: hidden;
    }

    .fullpage-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transform: scale(1.03);
        transition: opacity 1.4s ease-in-out, transform 6s ease-out;
    }

    .fullpage-slide.active {
        opacity: 1;
        transform: scale(1);
    }

    .fullpage-overlay {
        position: fixed;
        inset: 0;
        z-index: -1;
        background: linear-gradient(
            135deg,
            rgba(10, 62, 57, 0.78) 0%,
            rgba(12, 34, 42, 0.82) 100%
        );
    }

    /* Keep navbar and footer readable over the full-page background */
    body {
        background: transparent !important;
    }

    footer, .footer, .site-footer {
        position: relative;
        z-index: 2;
        background: rgba(10, 42, 46, 0.55) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: rgba(255, 255, 255, 0.9) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
    }

    footer *, .footer *, .site-footer * {
        color: rgba(255, 255, 255, 0.9) !important;
    }

    /* Frosted Glassmorphism Hero Card */
    .glass-hero {
        background: rgba(255, 255, 255, 0.13);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 16px;
        padding: 3.5rem 1.75rem 2.75rem;
        margin-top: 1.25rem;
        text-align: center;
        color: #ffffff;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.22);
    }

    .glass-hero h1 {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        color: #ffffff;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .glass-hero p {
        max-width: 660px;
        margin: 0 auto 1.85rem;
        font-size: 1.08rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.92);
    }

    .hero-dots {
        display: flex;
        justify-content: center;
        gap: 0.55rem;
        margin-top: 2rem;
    }

    .hero-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.38);
        cursor: pointer;
        padding: 0;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .hero-dot.active {
        background: #ffffff;
        transform: scale(1.25);
    }

    /* Frosted Glassmorphism Module Cards */
    .portal-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 1.75rem;
    }

    .glass-module-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-decoration: none;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 14px;
        padding: 1.65rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
        transition: transform 0.22s ease, background 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .glass-module-card:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.19);
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.26);
    }

    .glass-module-card h3 {
        margin-bottom: 0.55rem;
        color: #ffffff;
        font-size: 1.25rem;
    }

    .glass-module-card p {
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.95rem;
        line-height: 1.55;
        margin-bottom: 1.35rem;
    }

    .btn-glass {
        display: inline-block;
        padding: 0.55rem 1.1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.92rem;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.35);
        transition: background 0.2s ease;
    }

    .glass-module-card:hover .btn-glass {
        background: #ffffff;
        color: var(--primary);
    }
</style>

<!-- Full-Page Background Slideshow -->
<div class="fullpage-slideshow" id="fullpageSlideshow" aria-hidden="true">
    <div class="fullpage-slide active" style="background-image: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80');"></div>
    <div class="fullpage-slide" style="background-image: url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1600&q=80');"></div>
    <div class="fullpage-slide" style="background-image: url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80');"></div>
</div>
<div class="fullpage-overlay" aria-hidden="true"></div>

<!-- Main Glassmorphic Hero Card -->
<section class="glass-hero">
    <h1>HealthConnect</h1>
    <p>
        SMS-Enabled Clinic Appointment &amp; Scheduling System. Book verified clinic appointments,
        receive timely SMS reminders, and reduce outpatient waiting times.
    </p>

    <div style="display: flex; gap: 0.85rem; justify-content: center; flex-wrap: wrap;">
        <a href="/HealthConnect/auth/login.php" class="btn btn-primary" style="background-color: #ffffff; color: var(--primary); border-color: #ffffff; font-weight: 600;">
            Login to Your Account
        </a>
        <a href="/HealthConnect/auth/register.php" class="btn btn-secondary" style="background: rgba(255, 255, 255, 0.14); color: #ffffff; border: 1.5px solid rgba(255, 255, 255, 0.7);">
            Register as a Patient
        </a>
    </div>

    <div class="hero-dots" aria-label="Slideshow controls">
        <button type="button" class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
        <button type="button" class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
        <button type="button" class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
    </div>
</section>

<!-- Glassmorphic Portal Cards -->
<div class="portal-grid">
    <a href="/HealthConnect/patient/dashboard.php" class="glass-module-card">
        <div>
            <h3>For Patients</h3>
            <p>
                Browse verified clinics, view real-time open slots, book or reschedule appointments online, and get automated SMS confirmations.
            </p>
        </div>
        <div>
            <span class="btn-glass">Open Patient Portal &rarr;</span>
        </div>
    </a>

    <a href="/HealthConnect/staff/dashboard.php" class="glass-module-card">
        <div>
            <h3>For Clinic Staff</h3>
            <p>
                Publish available time slots, manage daily schedules, register walk-in patients into the live queue, and track attendance.
            </p>
        </div>
        <div>
            <span class="btn-glass">Open Staff Portal &rarr;</span>
        </div>
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('#fullpageSlideshow .fullpage-slide');
    const dots = document.querySelectorAll('.hero-dots .hero-dot');
    let currentIndex = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => slide.classList.toggle('active', i === index));
        dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
        currentIndex = index;
    }

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.slide));
        });
    });

    if (slides.length > 1) {
        setInterval(() => {
            showSlide((currentIndex + 1) % slides.length);
        }, 5000);
    }
});
</script>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>