<?php
/**
 * Wellness Courses Cards Component - SS Healing Rays
 * Exact same alternating row layout, 80px gap, image-content height matching,
 * and button styling as trainingcards.php.
 * Features 2 Sacred Wellness Programmes:
 * 1. SPANDAN – A Personal Transformation & Conscious Living Journey (Sreeparvathy)
 * 2. CHETAN – A Holistic Healing & Transformation Journey (Sravanti)
 */

$wellness_courses = [
    [
        'id'          => 'spandan',
        'title'       => 'SPANDAN &ndash; A Personal Transformation &amp; Conscious Living Journey',
        'badge'       => 'Awareness | Healing | Transformation | Action',
        'tagline'     => 'Awareness | Healing | Transformation | Action',
        'desc'        => "SPANDAN, inspired by the essence of movement and vibration, is a guided personal transformation journey designed to help individuals identify limiting beliefs, emotional blocks and inner patterns that hold them back. Through self-awareness, holistic healing and purposeful action, the programme supports individuals in unlocking their personal potential, shifting from limitations to possibilities and moving towards a more empowered, abundant and intentional life.\n\nIt is a journey from being shaped by circumstances to becoming the conscious creator of your own life.",
        'callouts'    => [
            [
                'title' => 'Guided by Sreeparvathy',
                'desc'  => 'Corporate Trainer | Wellness Coach | Trauma Healing Coach | Reiki Grandmaster | EFT Practitioner | Energy Healer',
            ],
            [
                'title' => 'Specialised Pathway: Healpreneur Coaching',
                'desc'  => 'An opportunity for aspiring wellness practitioners to build practitioner confidence, develop client-handling skills and learn to structure healing sessions while exploring independent practice and income opportunities.',
            ],
        ],
        'highlights'  => [],
        'closing_title' => 'Begin Your SPANDAN Journey',
        'closing_desc'  => "Available through guided group programmes and personalised coaching.\nTo know more about upcoming batches and enrolment, contact us.",
        'image'       => 'assets/Course/spadan.jpeg',
        'alt'         => 'SPANDAN – A Personal Transformation and Conscious Living Journey with Sreeparvathy',
        'url'         => 'contact',
    ],
    [
        'id'          => 'chetan',
        'title'       => 'CHETAN &ndash; A Holistic Healing &amp; Transformation Journey',
        'badge'       => 'Awareness | Healing | Transformation',
        'tagline'     => 'Awareness | Healing | Transformation',
        'desc'        => 'CHETAN brings together holistic healing practices, yogic practices and energy healing techniques in an integrated approach to release emotional and energetic blockages, restore balance and nurture overall well-being. Through guided practices and personalised wellness approaches, the programme supports greater self-awareness, inner harmony, positive life changes and the ability to embrace a happier, healthier and more abundant life.',
        'callouts'    => [
            [
                'title' => 'Guided by Sravanti',
                'desc'  => 'Reiki Grandmaster | Crystal Healer | Angelic Healing Practitioner | EFT Practitioner | Tarot Reader | Energy Exercises Practitioner | Alpha Meditation Facilitator | Yoga & Wellness Coach | Therapeutic Yoga Trainer',
            ],
        ],
        'highlights'  => [],
        'closing_title' => 'Begin Your CHETAN Journey',
        'closing_desc'  => "Available through guided group batches and personalised sessions.\nTo know more about upcoming batches and personalised sessions, contact us.",
        'image'       => 'assets/Course/chetan.jpeg',
        'alt'         => 'CHETAN – A Holistic Healing and Transformation Journey with Sravanti',
        'url'         => 'contact',
    ],
];
?>

<section class="training-programs-section position-relative" id="wellnessCourses" aria-label="Sacred Courses on Wellness">
    <div class="container">
        
        <!-- Section Header -->
        <div class="training-section-header text-center">
            <h2 class="training-section-title">Courses on <em>Wellness</em></h2>
            <p class="training-section-subtitle">
                Personalised mentoring and transformational wellness programmes curated by experienced wellness coaches and practitioners to guide your physical, emotional and mental well-being.
            </p>
        </div>

        <!-- Alternating Rows Grid (Exact Same Structure as Training Page) -->
        <div class="training-programs-list">
            <?php foreach ($wellness_courses as $index => $course): ?>
                <?php 
                    // Even rows (0): Image Left, Content Right
                    // Odd rows (1): Content Left, Image Right (opposite)
                    $is_reversed = ($index % 2 === 1);
                ?>
                <article class="row align-items-stretch training-program-row <?= $is_reversed ? 'flex-lg-row-reverse' : '' ?>" id="course-<?= htmlspecialchars($course['id']) ?>">
                    
                    <!-- Image Column -->
                    <div class="col-12 col-lg-6 mb-4 mb-lg-0 d-flex flex-column">
                        <div class="training-image-card">
                            <div class="training-image-wrap">
                                <img src="<?= htmlspecialchars($course['image']) ?>" 
                                     alt="<?= htmlspecialchars($course['alt']) ?>" 
                                     class="training-program-img"
                                     loading="lazy">
                            </div>
                        </div>
                    </div>

                    <!-- Content Column -->
                    <div class="col-12 col-lg-6 d-flex flex-column justify-content-center">
                        <div class="training-content-card">
                            
                            <!-- Title -->
                            <h3 class="training-card-title"><?= $course['title'] ?></h3>

                            <?php if (!empty($course['tagline'])): ?>
                                <p class="course-card-tagline"><?= htmlspecialchars($course['tagline']) ?></p>
                            <?php endif; ?>

                            <!-- Description -->
                            <div class="training-card-desc">
                                <?php 
                                    $paragraphs = preg_split('/\n\s*\n/', trim($course['desc']));
                                    foreach ($paragraphs as $para): 
                                ?>
                                    <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                                <?php endforeach; ?>
                            </div>

                            <!-- Callouts (Guide credentials, Specialised Pathway) -->
                            <?php foreach (($course['callouts'] ?? []) as $callout): ?>
                                <div class="course-specialised-pathway">
                                    <span class="course-specialised-pathway-title"><?= htmlspecialchars($callout['title']) ?></span>
                                    <p class="course-specialised-pathway-text"><?= htmlspecialchars($callout['desc']) ?></p>
                                </div>
                            <?php endforeach; ?>

                            <!-- Key Highlights / Feature List -->
                            <?php if (!empty($course['highlights'])): ?>
                            <ul class="training-highlights-list list-unstyled">
                                <?php foreach ($course['highlights'] as $highlight): ?>
                                    <li class="training-highlight-item">
                                        <span class="training-check-icon-wrap" aria-hidden="true">
                                            <svg class="training-check-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </span>
                                        <span><?= htmlspecialchars($highlight) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>

                            <?php if (!empty($course['closing_title'])): ?>
                                <div class="course-card-closing">
                                    <h4 class="course-card-closing-title"><?= htmlspecialchars($course['closing_title']) ?></h4>
                                    <p class="course-card-closing-text"><?= nl2br(htmlspecialchars($course['closing_desc'] ?? '')) ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Main Reusable Button Component from common/button.php -->
                            <div class="training-card-action">
                                <?php
                                    $btn_text    = 'Enquire for Programme';
                                    $btn_url     = '#serviceBookingModal';
                                    $btn_class   = 'Btn-Training-Card';
                                    $clean_title = htmlspecialchars(html_entity_decode(strip_tags($course['title']), ENT_QUOTES, 'UTF-8'));
                                    $btn_attr    = 'data-bs-toggle="modal" data-bs-target="#serviceBookingModal" data-service-title="' . $clean_title . '" data-service-category="III. Courses on Wellness"';
                                    include dirname(__DIR__) . '/common/button.php';
                                ?>
                            </div>

                        </div>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>