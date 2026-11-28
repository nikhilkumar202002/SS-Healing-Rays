<?php
/**
 * ==============================================================================
 * Our Journey Section Component - SS Healing Rays (About Us Page)
 * Matching the exact redesigned UI:
 *   - Left floating image: assets/images/about/our-journey-1.jpg
 *   - Center narrative & accordion:
 *       - Centered Eyebrow badge: OUR JOURNEY (with Sacred Lotus Flower SVG)
 *       - Centered 2-Line headline: From Personal Transformation to Shared Purpose
 *       - Centered Subtitle lead narrative
 *       - 4-item interactive accordion (Our Beginning, From Learning to Teaching,
 *         From Teaching to Personalised Coaching, Our Work Continued to Grow)
 *   - Right floating image: assets/images/about/our-journey-2.jpg
 *   - Bottom card: "Our Shared Vision" with Âme Crystals & Shamaa brand cards
 * ==============================================================================
 */

$journey_badge           = $journey_badge ?? 'OUR JOURNEY';
$journey_title_1         = $journey_title_1 ?? 'From Personal Transformation';
$journey_title_highlight = $journey_title_highlight ?? 'to Shared Purpose';
$journey_lead_desc       = $journey_lead_desc ?? 'A personal journey of seeking balance and well-being that evolved into a shared purpose: helping others discover their own path to growth.';

// Accordion Milestones Data
$journey_milestones = [
    [
        'id'      => 'beginning',
        'title'   => 'Our Beginning',
        'content' => 'Almost a decade ago, we were working professionals seeking balance between careers, family and personal well-being. Our search led us to practices that transformed how we experienced life.',
        'icon'    => 'lotus',
        'active'  => true,
    ],
    [
        'id'      => 'learning',
        'title'   => 'From Learning to Teaching',
        'content' => 'What began as personal growth became a passion for learning and teaching. We explored different healing modalities and began sharing these practices through courses and training programmes.',
        'icon'    => 'learning',
        'active'  => false,
    ],
    [
        'id'      => 'coaching',
        'title'   => 'From Teaching to Personalised Coaching',
        'content' => 'We realised that everyone has different needs. This inspired us to offer individual coaching, personalised healing and structured 21-day and three-month programmes.',
        'icon'    => 'coaching',
        'active'  => false,
    ],
    [
        'id'      => 'growth',
        'title'   => 'Our Work Continued to Grow',
        'content' => 'Our vision expanded to include Âme Crystals and Shamaa, bringing together personalised crystal guidance, yoga and holistic wellness under SS Healing Rays.',
        'icon'    => 'growth',
        'active'  => false,
    ],
];

// Images from assets/images/about/
$journey_img_1 = file_exists(dirname(__DIR__) . '/assets/images/about/our-journey-1.jpg') 
    ? 'assets/images/about/our-journey-1.jpg' 
    : 'assets/images/about/who-we-are.jpg';

$journey_img_2 = file_exists(dirname(__DIR__) . '/assets/images/about/our-journey-2.jpg') 
    ? 'assets/images/about/our-journey-2.jpg' 
    : $journey_img_1;

// Brand logos from assets
$ame_logo_path = 'assets/product/product-logo-2.png';
$shamaa_logo_path = 'assets/product/product-logo-1.png';
?>

<section class="journey-section position-relative" id="ourPurpose" aria-label="Our Journey - From Personal Transformation to Shared Purpose">
    <div id="ourJourney" class="position-absolute" style="top: -90px;"></div>
    
    <div class="container journey-container">
        
        <!-- Flanked 3-Part Hero: Left Float Image | Center Content & Accordion | Right Float Image -->
        <div class="journey-layout-grid">
            
            <!-- Left Floating Image (Desktop) -->
            <div class="journey-float-wrapper journey-float-left-wrap d-none d-lg-flex">
                <div class="journey-float-card journey-float-left" title="SS Healing Rays Founders - Our Beginning">
                    <div class="journey-float-inner">
                        <img src="<?= htmlspecialchars($journey_img_1) ?>" 
                             alt="SS Healing Rays Founders - Our Journey" 
                             class="journey-float-img" 
                             loading="eager">
                    </div>
                </div>
            </div>

            <!-- Center Column: Eyebrow, Heading, Lead & 4-Item Accordion -->
            <div class="journey-content-center">
                <div class="journey-content-wrap text-center">
                    
                    <!-- Eyebrow Badge (Centered) -->
                    <div class="journey-badge mb-3 mx-auto">
                        <span class="badge-icon" aria-hidden="true">
                            <svg class="identity-badge-icon" width="20" height="20" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M242.37,123.65a11.54,11.54,0,0,0-7.08-5.46A71.5,71.5,0,0,0,209,116.52c5.48-21.46,2.38-38.36-.75-48a12.16,12.16,0,0,0-14.16-8.19,82.85,82.85,0,0,0-31,14.17,91.06,91.06,0,0,0-27.9-36,11.91,11.91,0,0,0-14.44,0,91.06,91.06,0,0,0-27.9,36,82.92,82.92,0,0,0-31-14.17,12.16,12.16,0,0,0-14.16,8.19c-3.13,9.68-6.23,26.58-.75,48a71.5,71.5,0,0,0-26.26,1.67,11.54,11.54,0,0,0-7.08,5.46,12,12,0,0,0-1.2,9.22c3.24,12,13.2,34.81,43.52,52.92S113.45,204,128,204s41.61,0,72.07-18.21,40.28-40.93,43.52-52.92A12,12,0,0,0,242.37,123.65ZM195.8,68.11A4.2,4.2,0,0,1,200.67,71c4,12.5,8,38.35-10.77,71-10.45,18.19-25.11,32.2-38.11,41.44C162,170,172,149.24,172,119.19a113.35,113.35,0,0,0-5.88-37A75.28,75.28,0,0,1,195.8,68.11ZM55.33,71a4.19,4.19,0,0,1,4.87-2.84A75.28,75.28,0,0,1,89.88,82.19a113.35,113.35,0,0,0-5.88,37c0,30.05,10,50.82,20.21,64.23-13-9.24-27.66-23.25-38.11-41.44C47.32,109.3,51.29,83.45,55.33,71Zm4.72,108c-27.9-16.67-37-37.32-39.9-48.15a4,4,0,0,1,.41-3.13,3.59,3.59,0,0,1,2.21-1.73,64.62,64.62,0,0,1,26.73-1,123.48,123.48,0,0,0,9.66,21c13.28,23.1,32.66,39.67,48.27,49.11A116.34,116.34,0,0,1,60.05,178.93Zm68,16.34a75.75,75.75,0,0,1-17.08-16.4C98.37,162.58,92,142.5,92,119.19c0-44.25,23.49-66.75,33.59-74.36a4,4,0,0,1,4.82,0C140.51,52.44,164,74.94,164,119.19c0,23.31-6.37,43.39-18.92,59.68A75.75,75.75,0,0,1,128,195.27Zm107.85-64.49c-2.92,10.83-12,31.48-39.9,48.15a116.34,116.34,0,0,1-47.38,16.15c15.61-9.44,35-26,48.27-49.11a123.48,123.48,0,0,0,9.66-21,64.45,64.45,0,0,1,26.73,1,3.59,3.59,0,0,1,2.21,1.73A4,4,0,0,1,235.85,130.78Z"/>
                            </svg>
                        </span>
                        <span class="badge-text"><?= htmlspecialchars($journey_badge) ?></span>
                    </div>

                    <!-- Main Heading: Strict 2 Lines Layout (Centered) -->
                    <h2 class="journey-heading text-center mb-3">
                        <span class="heading-line-1"><?= htmlspecialchars($journey_title_1) ?></span>
                        <span class="heading-line-2 title-highlight fst-italic"><?= htmlspecialchars($journey_title_highlight) ?></span>
                    </h2>

                    <!-- Lead Paragraph (Centered) -->
                    <p class="journey-lead-desc text-center mx-auto mb-4">
                        <?= htmlspecialchars($journey_lead_desc) ?>
                    </p>

                    <!-- Mobile Floating Images Row (visible < lg) -->
                    <div class="journey-floats-mobile d-flex d-lg-none justify-content-center gap-3 mb-4">
                        <div class="journey-float-card journey-float-card-sm" title="SS Healing Rays Founders">
                            <div class="journey-float-inner">
                                <img src="<?= htmlspecialchars($journey_img_1) ?>" 
                                     alt="SS Healing Rays Founders - Our Journey" 
                                     class="journey-float-img" 
                                     loading="lazy">
                            </div>
                        </div>
                        <div class="journey-float-card journey-float-card-sm" title="SS Healing Rays Founders">
                            <div class="journey-float-inner">
                                <img src="<?= htmlspecialchars($journey_img_2) ?>" 
                                     alt="SS Healing Rays Founders - Shared Purpose" 
                                     class="journey-float-img" 
                                     loading="lazy">
                            </div>
                        </div>
                    </div>

                    <!-- Interactive Accordion (Centered Container, Items text-start) -->
                    <div class="journey-accordion text-start mx-auto" id="journeyAccordion">
                        <?php foreach ($journey_milestones as $index => $item): ?>
                            <?php $isActive = !empty($item['active']); ?>
                            <div class="journey-acc-item <?= $isActive ? 'is-active' : '' ?>" id="acc-item-<?= $item['id'] ?>">
                                
                                <button type="button" 
                                        class="journey-acc-header" 
                                        data-target="#acc-collapse-<?= $item['id'] ?>"
                                        aria-expanded="<?= $isActive ? 'true' : 'false' ?>"
                                        aria-controls="acc-collapse-<?= $item['id'] ?>">
                                    
                                    <div class="journey-acc-left">
                                        <span class="journey-acc-icon" aria-hidden="true">
                                            <?php if ($item['icon'] === 'lotus'): ?>
                                                <svg width="20" height="20" viewBox="0 0 256 256" fill="currentColor">
                                                    <path d="M242.37,123.65a11.54,11.54,0,0,0-7.08-5.46A71.5,71.5,0,0,0,209,116.52c5.48-21.46,2.38-38.36-.75-48a12.16,12.16,0,0,0-14.16-8.19,82.85,82.85,0,0,0-31,14.17,91.06,91.06,0,0,0-27.9-36,11.91,11.91,0,0,0-14.44,0,91.06,91.06,0,0,0-27.9,36,82.92,82.92,0,0,0-31-14.17,12.16,12.16,0,0,0-14.16,8.19c-3.13,9.68-6.23,26.58-.75,48a71.5,71.5,0,0,0-26.26,1.67,11.54,11.54,0,0,0-7.08,5.46,12,12,0,0,0-1.2,9.22c3.24,12,13.2,34.81,43.52,52.92S113.45,204,128,204s41.61,0,72.07-18.21,40.28-40.93,43.52-52.92A12,12,0,0,0,242.37,123.65ZM195.8,68.11A4.2,4.2,0,0,1,200.67,71c4,12.5,8,38.35-10.77,71-10.45,18.19-25.11,32.2-38.11,41.44C162,170,172,149.24,172,119.19a113.35,113.35,0,0,0-5.88-37A75.28,75.28,0,0,1,195.8,68.11ZM55.33,71a4.19,4.19,0,0,1,4.87-2.84A75.28,75.28,0,0,1,89.88,82.19a113.35,113.35,0,0,0-5.88,37c0,30.05,10,50.82,20.21,64.23-13-9.24-27.66-23.25-38.11-41.44C47.32,109.3,51.29,83.45,55.33,71Zm4.72,108c-27.9-16.67-37-37.32-39.9-48.15a4,4,0,0,1,.41-3.13,3.59,3.59,0,0,1,2.21-1.73,64.62,64.62,0,0,1,26.73-1,123.48,123.48,0,0,0,9.66,21c13.28,23.1,32.66,39.67,48.27,49.11A116.34,116.34,0,0,1,60.05,178.93Zm68,16.34a75.75,75.75,0,0,1-17.08-16.4C98.37,162.58,92,142.5,92,119.19c0-44.25,23.49-66.75,33.59-74.36a4,4,0,0,1,4.82,0C140.51,52.44,164,74.94,164,119.19c0,23.31-6.37,43.39-18.92,59.68A75.75,75.75,0,0,1,128,195.27Zm107.85-64.49c-2.92,10.83-12,31.48-39.9,48.15a116.34,116.34,0,0,1-47.38,16.15c15.61-9.44,35-26,48.27-49.11a123.48,123.48,0,0,0,9.66-21,64.45,64.45,0,0,1,26.73,1,3.59,3.59,0,0,1,2.21,1.73A4,4,0,0,1,235.85,130.78Z"/>
                                                </svg>
                                            <?php elseif ($item['icon'] === 'learning'): ?>
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                                </svg>
                                            <?php elseif ($item['icon'] === 'coaching'): ?>
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                                    <circle cx="9" cy="7" r="4"/>
                                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                                </svg>
                                            <?php else: ?>
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="3"/>
                                                    <path d="M12 2v3m0 14v3M2 12h3m14 0h3m-3.05-6.95-2.12 2.12M7.17 16.83l-2.12 2.12m13.9 0-2.12-2.12M7.17 7.17 5.05 5.05"/>
                                                </svg>
                                            <?php endif; ?>
                                        </span>
                                        <h3 class="journey-acc-title"><?= htmlspecialchars($item['title']) ?></h3>
                                    </div>

                                    <span class="journey-acc-toggle" aria-hidden="true"><?= $isActive ? '&minus;' : '&#43;' ?></span>
                                </button>

                                <div class="journey-acc-body-wrap" id="acc-collapse-<?= $item['id'] ?>" style="<?= $isActive ? 'display: block;' : 'display: none;' ?>">
                                    <div class="journey-acc-body">
                                        <p><?= htmlspecialchars($item['content']) ?></p>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>

            <!-- Right Floating Image (Desktop) -->
            <div class="journey-float-wrapper journey-float-right-wrap d-none d-lg-flex">
                <div class="journey-float-card journey-float-right" title="SS Healing Rays Founders - Our Shared Purpose">
                    <div class="journey-float-inner">
                        <img src="<?= htmlspecialchars($journey_img_2) ?>" 
                             alt="SS Healing Rays Founders - Shared Purpose" 
                             class="journey-float-img" 
                             loading="eager">
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Card: Our Shared Vision -->
        <div class="journey-vision-card">
            <div class="row align-items-center g-4">
                
                <!-- Left Sub-Column: Shared Vision Heading & Text -->
                <div class="col-12 col-lg-6 vision-left-col">
                    <div class="vision-left-content">
                        <div class="vision-header d-flex align-items-center gap-3 mb-3">
                            <span class="vision-icon-circle" aria-hidden="true">
                                <svg class="identity-badge-icon" width="22" height="22" viewBox="0 0 256 256" fill="currentColor">
                                    <path d="M242.37,123.65a11.54,11.54,0,0,0-7.08-5.46A71.5,71.5,0,0,0,209,116.52c5.48-21.46,2.38-38.36-.75-48a12.16,12.16,0,0,0-14.16-8.19,82.85,82.85,0,0,0-31,14.17,91.06,91.06,0,0,0-27.9-36,11.91,11.91,0,0,0-14.44,0,91.06,91.06,0,0,0-27.9,36,82.92,82.92,0,0,0-31-14.17,12.16,12.16,0,0,0-14.16,8.19c-3.13,9.68-6.23,26.58-.75,48a71.5,71.5,0,0,0-26.26,1.67,11.54,11.54,0,0,0-7.08,5.46,12,12,0,0,0-1.2,9.22c3.24,12,13.2,34.81,43.52,52.92S113.45,204,128,204s41.61,0,72.07-18.21,40.28-40.93,43.52-52.92A12,12,0,0,0,242.37,123.65ZM195.8,68.11A4.2,4.2,0,0,1,200.67,71c4,12.5,8,38.35-10.77,71-10.45,18.19-25.11,32.2-38.11,41.44C162,170,172,149.24,172,119.19a113.35,113.35,0,0,0-5.88-37A75.28,75.28,0,0,1,195.8,68.11ZM55.33,71a4.19,4.19,0,0,1,4.87-2.84A75.28,75.28,0,0,1,89.88,82.19a113.35,113.35,0,0,0-5.88,37c0,30.05,10,50.82,20.21,64.23-13-9.24-27.66-23.25-38.11-41.44C47.32,109.3,51.29,83.45,55.33,71Zm4.72,108c-27.9-16.67-37-37.32-39.9-48.15a4,4,0,0,1,.41-3.13,3.59,3.59,0,0,1,2.21-1.73,64.62,64.62,0,0,1,26.73-1,123.48,123.48,0,0,0,9.66,21c13.28,23.1,32.66,39.67,48.27,49.11A116.34,116.34,0,0,1,60.05,178.93Zm68,16.34a75.75,75.75,0,0,1-17.08-16.4C98.37,162.58,92,142.5,92,119.19c0-44.25,23.49-66.75,33.59-74.36a4,4,0,0,1,4.82,0C140.51,52.44,164,74.94,164,119.19c0,23.31-6.37,43.39-18.92,59.68A75.75,75.75,0,0,1,128,195.27Zm107.85-64.49c-2.92,10.83-12,31.48-39.9,48.15a116.34,116.34,0,0,1-47.38,16.15c15.61-9.44,35-26,48.27-49.11a123.48,123.48,0,0,0,9.66-21,64.45,64.45,0,0,1,26.73,1,3.59,3.59,0,0,1,2.21,1.73A4,4,0,0,1,235.85,130.78Z"/>
                                </svg>
                            </span>
                            <h3 class="vision-title">Our Shared Vision</h3>
                        </div>
                        <p class="vision-description">
                            To bring together Shamaa for yoga and holistic wellness, and Âme Crystals for personalised crystal guidance and healing.
                        </p>
                    </div>
                </div>

                <!-- Right Sub-Column: Âme Crystals & Shamaa Cards -->
                <div class="col-12 col-lg-6 vision-right-col">
                    <div class="vision-cards-stack">
                        
                        <!-- Card 1: Âme Crystals -->
                        <a href="ame-crystals" class="vision-brand-link" title="Explore Âme Crystals">
                            <span class="vision-brand-logo-circle" aria-hidden="true">
                                <img src="<?= htmlspecialchars($ame_logo_path) ?>" alt="Âme Crystals Logo" class="vision-brand-logo-img">
                            </span>
                            <div class="vision-brand-text">
                                <h4 class="vision-brand-name">&Acirc;me Crystals</h4>
                                <p class="vision-brand-tagline">Personalised crystal guidance &amp; healing</p>
                            </div>
                        </a>

                        <!-- Card 2: Shamaa -->
                        <a href="shamaa" class="vision-brand-link" title="Explore Shamaa">
                            <span class="vision-brand-logo-circle" aria-hidden="true">
                                <img src="<?= htmlspecialchars($shamaa_logo_path) ?>" alt="Shamaa Logo" class="vision-brand-logo-img">
                            </span>
                            <div class="vision-brand-text">
                                <h4 class="vision-brand-name">Shamaa</h4>
                                <p class="vision-brand-tagline">Yoga, movement &amp; holistic wellness</p>
                            </div>
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- Lightweight Interactive Accordion Script -->
<script>
(function() {
    function initJourneySection() {
        var accHeaders = document.querySelectorAll('.journey-acc-header');
        accHeaders.forEach(function(header) {
            header.addEventListener('click', function() {
                var item = this.closest('.journey-acc-item');
                var bodyWrap = item.querySelector('.journey-acc-body-wrap');
                var toggle = item.querySelector('.journey-acc-toggle');
                var isExpanded = this.getAttribute('aria-expanded') === 'true';

                // Close all other items (accordion behavior)
                document.querySelectorAll('.journey-acc-item').forEach(function(other) {
                    if (other !== item) {
                        other.classList.remove('is-active');
                        var otherHeader = other.querySelector('.journey-acc-header');
                        var otherWrap = other.querySelector('.journey-acc-body-wrap');
                        var otherToggle = other.querySelector('.journey-acc-toggle');
                        if (otherHeader) otherHeader.setAttribute('aria-expanded', 'false');
                        if (otherWrap) otherWrap.style.display = 'none';
                        if (otherToggle) otherToggle.innerHTML = '&#43;';
                    }
                });

                // Toggle current item
                if (isExpanded) {
                    item.classList.remove('is-active');
                    this.setAttribute('aria-expanded', 'false');
                    bodyWrap.style.display = 'none';
                    toggle.innerHTML = '&#43;';
                } else {
                    item.classList.add('is-active');
                    this.setAttribute('aria-expanded', 'true');
                    bodyWrap.style.display = 'block';
                    toggle.innerHTML = '&minus;';
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initJourneySection);
    } else {
        initJourneySection();
    }
})();
</script>
