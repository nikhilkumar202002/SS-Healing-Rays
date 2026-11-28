<?php

$about_healing_badge      = $about_healing_badge ?? 'Who We Are';
$about_healing_title_1    = $about_healing_title_1 ?? 'More Than a Healing Centre';
$about_healing_title_2    = $about_healing_title_2 ?? 'A journey of learning, transformation and shared purpose.';

$about_healing_img        = $about_healing_img ?? (
    file_exists(dirname(__DIR__) . '/assets/images/about/who-we-are.jpg') 
        ? 'assets/images/about/who-we-are.jpg' 
        : (file_exists(dirname(__DIR__) . '/assets/images/profile/who-we-are.jpg') 
            ? 'assets/images/profile/who-we-are.jpg' 
            : (file_exists(dirname(__DIR__) . '/assets/images/about/center-reiki-session.jpg') 
                ? 'assets/images/about/center-reiki-session.jpg' 
                : 'assets/images/services/Reiki Healing.jpg'))
);

$about_healing_paragraphs = $about_healing_paragraphs ?? [
    'Founded by <strong>Sreeparvathy CM</strong> and <strong>Sravanti Chitturi</strong>, SS Healing Rays is a wellness, healing, coaching and learning platform shaped by our own experiences and years of practice.',
    'We bring together different modalities and practical approaches through personal sessions, courses, workshops and wellness initiatives—guided by each person\'s needs.',
];

$about_healing_stats = $about_healing_stats ?? [
    [
        'number' => '10',
        'suffix' => '+',
        'unit'   => 'years',
        'icon'   => 'bi-clock-history',
    ],
    [
        'number' => '500',
        'suffix' => '+',
        'unit'   => 'people reached',
        'icon'   => 'bi-people',
    ],
];
?>

<section class="about-healing-section position-relative" id="aboutCenter" aria-label="About SS Healing Rays Center - Who We Are">
    <div class="container">
        <div class="row align-items-stretch justify-content-center about-healing-row">
            
            <!-- Left Column: Single Visual Showcase Image -->
            <div class="col-12 col-lg-6 d-flex justify-content-center justify-content-lg-end align-items-stretch">
                <div class="about-healing-image-wrapper">
                    <div class="about-healing-image-card">
                        <img src="<?= htmlspecialchars($about_healing_img) ?>" 
                             alt="Who We Are - SS Healing Rays Sanctuary & Healers" 
                             loading="lazy">
                    </div>
                </div>
            </div>

            <!-- Right Column: Heading & Content Box -->
            <div class="col-12 col-lg-6 d-flex flex-column justify-content-center justify-content-lg-start">
                <div class="about-healing-content w-100">
                    
                    <!-- Eyebrow Badge -->
                    <div class="about-healing-badge mb-3">
                        <span class="badge-icon" aria-hidden="true">
                            <svg class="identity-badge-icon" width="22" height="22" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M242.37,123.65a11.54,11.54,0,0,0-7.08-5.46A71.5,71.5,0,0,0,209,116.52c5.48-21.46,2.38-38.36-.75-48a12.16,12.16,0,0,0-14.16-8.19,82.85,82.85,0,0,0-31,14.17,91.06,91.06,0,0,0-27.9-36,11.91,11.91,0,0,0-14.44,0,91.06,91.06,0,0,0-27.9,36,82.92,82.92,0,0,0-31-14.17,12.16,12.16,0,0,0-14.16,8.19c-3.13,9.68-6.23,26.58-.75,48a71.5,71.5,0,0,0-26.26,1.67,11.54,11.54,0,0,0-7.08,5.46,12,12,0,0,0-1.2,9.22c3.24,12,13.2,34.81,43.52,52.92S113.45,204,128,204s41.61,0,72.07-18.21,40.28-40.93,43.52-52.92A12,12,0,0,0,242.37,123.65ZM195.8,68.11A4.2,4.2,0,0,1,200.67,71c4,12.5,8,38.35-10.77,71-10.45,18.19-25.11,32.2-38.11,41.44C162,170,172,149.24,172,119.19a113.35,113.35,0,0,0-5.88-37A75.28,75.28,0,0,1,195.8,68.11ZM55.33,71a4.19,4.19,0,0,1,4.87-2.84A75.28,75.28,0,0,1,89.88,82.19a113.35,113.35,0,0,0-5.88,37c0,30.05,10,50.82,20.21,64.23-13-9.24-27.66-23.25-38.11-41.44C47.32,109.3,51.29,83.45,55.33,71Zm4.72,108c-27.9-16.67-37-37.32-39.9-48.15a4,4,0,0,1,.41-3.13,3.59,3.59,0,0,1,2.21-1.73,64.62,64.62,0,0,1,26.73-1,123.48,123.48,0,0,0,9.66,21c13.28,23.1,32.66,39.67,48.27,49.11A116.34,116.34,0,0,1,60.05,178.93Zm68,16.34a75.75,75.75,0,0,1-17.08-16.4C98.37,162.58,92,142.5,92,119.19c0-44.25,23.49-66.75,33.59-74.36a4,4,0,0,1,4.82,0C140.51,52.44,164,74.94,164,119.19c0,23.31-6.37,43.39-18.92,59.68A75.75,75.75,0,0,1,128,195.27Zm107.85-64.49c-2.92,10.83-12,31.48-39.9,48.15a116.34,116.34,0,0,1-47.38,16.15c15.61-9.44,35-26,48.27-49.11a123.48,123.48,0,0,0,9.66-21,64.45,64.45,0,0,1,26.73,1,3.59,3.59,0,0,1,2.21,1.73A4,4,0,0,1,235.85,130.78Z"/>
                            </svg>
                        </span>
                        <span class="badge-text"><?= htmlspecialchars($about_healing_badge) ?></span>
                    </div>

                    <!-- Main Heading (2-Line Balanced Layout) -->
                    <h2 class="about-healing-heading">
                        <span class="about-healing-title-line"><?= htmlspecialchars($about_healing_title_1) ?></span>
                        <span class="about-healing-title-line">
                            <span class="title-highlight"><?= htmlspecialchars($about_healing_title_2) ?></span>
                        </span>
                    </h2>
                    
                    <!-- Description Paragraphs -->
                    <div class="about-healing-description w-100">
                        <?php foreach ($about_healing_paragraphs as $para): ?>
                            <p><?= $para ?></p>
                        <?php endforeach; ?>
                    </div>

                    <!-- Trust & Impact Stats Counter (1 Row x 2 Columns) -->
                    <div class="about-healing-stats" id="aboutHealingStats">
                        <div class="row g-3 g-sm-4 healing-stats-row">
                            <?php foreach ($about_healing_stats as $stat): ?>
                                <div class="col-6">
                                    <div class="healing-stat-card">
                                        <div class="stat-icon-wrap" aria-hidden="true">
                                            <i class="bi <?= htmlspecialchars($stat['icon']) ?>"></i>
                                        </div>
                                        <div class="stat-info">
                                            <div class="stat-number-wrap">
                                                <span class="stat-number counter-count" data-target="<?= htmlspecialchars($stat['number']) ?>"><?= htmlspecialchars($stat['number']) ?></span><span class="stat-suffix"><?= htmlspecialchars($stat['suffix']) ?></span>
                                            </div>
                                            <?php if (!empty($stat['unit'])): ?>
                                                <span class="stat-unit"><?= htmlspecialchars($stat['unit']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
