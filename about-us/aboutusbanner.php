<?php

$about_banner_image       = $about_banner_image ?? (
    file_exists(dirname(__DIR__) . '/assets/banner/about-main-banner.jpg') 
        ? 'assets/banner/about-main-banner.jpg' 
        : (file_exists(dirname(__DIR__) . '/assets/banner/about-banner.jpg') 
            ? 'assets/banner/about-banner.jpg' 
            : (file_exists(dirname(__DIR__) . '/assets/banner/about-banner.jpeg') 
                ? 'assets/banner/about-banner.jpeg' 
                : 'assets/banner/banner-2.jpeg'))
);
$about_banner_title       = $about_banner_title ?? 'A Space for Growth,<br>Healing & <em>Transformation</em>';
$about_banner_description = $about_banner_description ?? 'Rooted in our own journey, SS Healing Rays brings together learning, healing and personalised support to help people move forward with greater self-awareness and confidence.';
$about_current_route       = strtok($_SERVER['REQUEST_URI'] ?? '/aboutus', '?#');
if (empty($about_current_route) || $about_current_route === '/') {
    $about_current_route = '/aboutus';
}
$about_banner_btn1_text   = $about_banner_btn1_text ?? 'Discover Our Story';
$about_banner_btn1_url    = $about_banner_btn1_url ?? ($about_current_route . '#ourJourney');
$about_banner_btn2_text   = $about_banner_btn2_text ?? '';
$about_banner_btn2_url    = $about_banner_btn2_url ?? '';
?>

<section class="static-hero-banner position-relative" id="aboutBanner" aria-label="About Us Highlights" style="background-image: url('<?= htmlspecialchars($about_banner_image) ?>');">
    <!-- Slight Black Overlay with Linear Gradient from Bottom to Top -->
    <div class="banner-overlay" aria-hidden="true"></div>

    <!-- Banner Text Content -->
    <div class="banner-content">
        <h1 class="banner-title mb-3">
            <?= $about_banner_title ?>
        </h1>

        <p class="banner-description">
            <?= htmlspecialchars($about_banner_description) ?>
        </p>

        <div class="banner-actions">
            <!-- Primary CTA Button (Explore Services ↗) -->
            <?php if (!empty($about_banner_btn1_text)): ?>
                <?php
                    $btn_text  = $about_banner_btn1_text;
                    $btn_url   = $about_banner_btn1_url;
                    $btn_class = 'Btn-Banner-Primary';
                    include dirname(__DIR__) . '/common/button.php';
                ?>
            <?php endif; ?>

            <!-- Secondary Ghost CTA Button (Meet Our Healers ↗) -->
            <?php if (!empty($about_banner_btn2_text)): ?>
                <?php
                    $btn_text  = $about_banner_btn2_text;
                    $btn_url   = $about_banner_btn2_url;
                    $btn_class = 'Btn-Banner-Ghost';
                    include dirname(__DIR__) . '/common/button.php';
                ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- In-Page Smooth Scroll for Banner Action (Preserves current path and prevents base href redirection) -->
    <script>
    (function() {
        function setupBannerScroll() {
            var bannerActions = document.querySelectorAll('#aboutBanner a[href*="ourJourney"], #aboutBanner a[href*="ourPurpose"], #aboutBanner .Btn-Banner-Primary');
            bannerActions.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    var target = document.getElementById('ourJourney') || document.getElementById('ourPurpose');
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        var fullUrl = window.location.pathname + window.location.search + '#ourJourney';
                        if (history.pushState) {
                            history.pushState(null, null, fullUrl);
                        }
                    }
                });
            });

            // If page is loaded or refreshed with #ourJourney, smoothly scroll to it and keep current state
            if (window.location.hash === '#ourJourney' || window.location.hash === '#ourPurpose') {
                setTimeout(function() {
                    var target = document.getElementById('ourJourney') || document.getElementById('ourPurpose');
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 150);
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupBannerScroll);
        } else {
            setupBannerScroll();
        }
    })();
    </script>
</section>