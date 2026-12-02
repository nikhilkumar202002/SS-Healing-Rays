<?php

// Robust live-server image resolution for service images
if (!function_exists('resolve_service_img')) {
    function resolve_service_img($path) {
        $root = dirname(__DIR__);
        if (file_exists($root . '/' . $path)) {
            return $path;
        }
        $dir = dirname($path);
        $base = basename($path);
        $candidates = [
            $dir . '/' . str_replace(' ', '-', $base),
            $dir . '/' . str_replace('-', ' ', $base),
            $dir . '/' . strtolower($base),
            $dir . '/' . strtoupper($base),
            $dir . '/' . str_replace('.jpg', '.jpeg', $base),
            $dir . '/' . str_replace('.jpeg', '.jpg', $base),
            $dir . '/' . strtolower(str_replace(' ', '-', $base)),
        ];
        foreach ($candidates as $cand) {
            if (file_exists($root . '/' . $cand)) {
                return $cand;
            }
        }
        return $path;
    }
}

$training_programs = [
    [
        'id'          => 'reiki',
        'number'      => '01',
        'badge'       => 'Pillar I • Energy Healing Mastery',
        'title'       => 'Usui Reiki &amp; Karuna Reiki Training',
        'desc'        => 'Progressive training from foundational to advanced Usui Reiki and Karuna Reiki, combining Reiki principles with practical techniques for self-healing, energy balancing and professional healing practice.',
        'highlights_title' => 'What You Will Learn',
        'highlights'  => [
            'Reiki Principles, Techniques & Daily Practice',
            'Self-Healing, Chakra Balancing & Aura Protection',
            'Healing Others & Advanced Reiki Healing Techniques',
            'Understanding, Connecting with & Using Sacred Reiki Symbols',
            'Inner Child Healing, Past Healing & Emotional Release',
            'Healing Limiting Patterns & Programming Your Future',
            'Distant Healing, Energy Balancing & Karuna Reiki Practices'
        ],
        'closing_title' => 'Beyond Learning – Build Your Own Practice',
        'closing_desc'  => 'Gain the knowledge, practical skills and mentorship to develop as a Professional Reiki Therapist, Independent Reiki Practitioner, Reiki Consultant or Reiki Trainer. Progress through successive Reiki levels up to Grandmaster training, build confidence through guided practice and explore opportunities to establish your own professional Reiki healing practice.',
        'image'       => resolve_service_img('assets/images/services/Reiki Healing.jpg'),
        'alt'         => 'Usui Reiki and Karuna Reiki Training at SS Healing Rays',
        'url'         => 'contact.php?training=Usui+Reiki+and+Karuna+Reiki+Training',
        'tag'         => 'Usui Reiki &amp; Karuna Reiki'
    ],
    [
        'id'          => 'crystal',
        'number'      => '02',
        'badge'       => 'Pillar II • Earth Resonance &amp; Grids',
        'title'       => 'Crystal Therapy Training',
        'desc'        => 'Progressive training from foundational to advanced crystal therapy, combining crystal knowledge with practical applications for personal and professional use.',
        'highlights_title' => 'What You Will Learn',
        'highlights'  => [
            'Crystal Properties, Selection & Care',
            'Chakra Balancing & Energy Applications',
            'Crystal Cleansing, Charging & Intention Setting',
            'Personal & Family Applications',
            'Crystal Grid Design & Creation'
        ],
        'closing_title' => 'Beyond Learning – Build Your Own Practice',
        'closing_desc'  => 'Gain the skills to explore opportunities as an **Independent Crystal Practitioner, Crystal Consultant, Crystal Grid Creator or Trainer**, and develop your own crystal-based wellness practice and income stream.',
        'image'       => resolve_service_img('assets/images/services/Crystal Healing.jpg'),
        'alt'         => 'Crystal Therapy Training at SS Healing Rays',
        'url'         => 'contact.php?training=Crystal+Therapy+Training',
        'tag'         => 'Progressive Training Levels'
    ],
    [
        'id'          => 'angel',
        'number'      => '03',
        'badge'       => 'Pillar III • Higher Dimensional Wisdom',
        'title'       => 'Angel Therapy Training',
        'desc'        => 'Progressive training from foundational to advanced angel therapy, combining spiritual understanding with practical techniques for personal and professional application.',
        'highlights_title' => 'What You Will Learn',
        'highlights'  => [
            'Connecting with ArchAngels & Guardian Angels',
            'Angel Communication & Spiritual Guidance',
            'Intention Setting & Reflective Practices',
            'Introduction to Tarot Reading & Interpretation',
            'Practical Techniques for Everyday Application'
        ],
        'closing_title' => 'Beyond Learning – Build Your Own Practice',
        'closing_desc'  => 'Develop the skills to explore opportunities as an **Independent Angel Therapy Practitioner or Tarot Reader**, offering personalised guidance sessions and building your own spiritual wellness practice.',
        'image'       => resolve_service_img('assets/images/services/Angel-Healing.jpg'),
        'alt'         => 'Angel Therapy Training at SS Healing Rays',
        'url'         => 'contact.php?training=Angel+Therapy+Training',
        'tag'         => 'Includes Tarot-Reading Skills'
    ],
    [
        'id'          => 'eft',
        'number'      => '04',
        'badge'       => 'Pillar IV • Somatic Acupressure &amp; Mindset',
        'title'       => 'EFT Training',
        'desc'        => 'Progressive training in Emotional Freedom Techniques (EFT), combining powerful tapping techniques with emotional awareness and an understanding of underlying patterns to release emotional blocks, overcome limiting beliefs and support personal transformation.',
        'highlights_title' => 'What You Will Learn',
        'highlights'  => [
            'EFT Fundamentals, Tapping Techniques & Self-Healing',
            'Releasing Fears, Phobias, Stress & Emotional Blocks',
            'Working with Past Experiences, Trauma & Limiting Beliefs',
            'Addressing Physical, Emotional & Mental Challenges',
            'Clearing Relationship, Financial, Career & Abundance Blocks',
            'Personal Peace Process & Emotional Freedom',
            'Advanced EFT Techniques & Understanding Emotional Patterns',
            'Identifying Individual Challenges and Guiding Others Through Tapping'
        ],
        'closing_title' => 'Beyond Learning – Build Your Own Practice',
        'closing_desc'  => 'Begin with basic level training focused on personal peace and clearing blockages across different areas of life. Progress to advanced level, developing the skills to identify underlying emotional patterns, understand individual challenges and guide others through structured tapping sessions. Gain the knowledge, practical experience and mentorship to become a Professional EFT Practitioner, Emotional Wellness Facilitator or EFT Trainer, and establish your own EFT practice.',
        'image'       => resolve_service_img('assets/images/services/EFT.jpg'),
        'alt'         => 'EFT Emotional Freedom Techniques Training at SS Healing Rays',
        'url'         => 'contact.php?training=EFT+Training',
        'tag'         => 'Personal &amp; Professional Scope'
    ],
];
?>

<section class="training-programs-section position-relative" id="trainingPrograms" aria-label="Certified Holistic Training Programs">
    <div class="container">
        
        <!-- Section Header -->
        <div class="training-section-header text-center">
        
            <h2 class="training-section-title">Certified <em>Training Programs</em></h2>
            <p class="training-section-subtitle">
                Deepen your calling with authentic, certified curriculum led by experienced master mentors. Each program blends sacred initiations, practical hands-on hours, comprehensive study materials, and recognized practitioner credentials.
            </p>
        </div>

        <!-- Alternating 4-Row Programs Grid -->
        <div class="training-programs-list">
            <?php foreach ($training_programs as $index => $program): ?>
                <?php 
                    // Even rows (0, 2): Image Left, Content Right
                    // Odd rows (1, 3): Content Left, Image Right (opposite)
                    $is_reversed = ($index % 2 === 1);
                ?>
                <article class="row align-items-stretch training-program-row <?= $is_reversed ? 'flex-lg-row-reverse' : '' ?>" id="program-<?= htmlspecialchars($program['id']) ?>">
                    
                    <!-- Image Column -->
                    <div class="col-12 col-lg-6 mb-4 mb-lg-0 d-flex flex-column">
                        <div class="training-image-card">
                            <div class="training-image-wrap">
                                <img src="<?= htmlspecialchars($program['image']) ?>" 
                                     alt="<?= htmlspecialchars($program['alt']) ?>" 
                                     class="training-program-img"
                                     loading="lazy">
                            </div>
                        </div>
                    </div>

                    <!-- Content Column -->
                    <div class="col-12 col-lg-6 d-flex flex-column justify-content-center">
                        <div class="training-content-card">
                            
                            <!-- Title -->
                            <h3 class="training-card-title"><?= $program['title'] ?></h3>

                            <!-- Description -->
                            <div class="training-card-desc">
                                <?php 
                                    $paragraphs = preg_split('/\n\s*\n/', trim($program['desc']));
                                    foreach ($paragraphs as $para): 
                                ?>
                                    <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                                <?php endforeach; ?>
                            </div>

                            <!-- Key Highlights / Feature List -->
                            <?php if (!empty($program['highlights_title'])): ?>
                                <h4 class="training-highlights-title"><?= htmlspecialchars($program['highlights_title']) ?></h4>
                            <?php endif; ?>
                            <ul class="training-highlights-list list-unstyled">
                                <?php foreach ($program['highlights'] as $highlight): ?>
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

                            <?php if (!empty($program['closing_title'])): ?>
                                <div class="course-card-closing">
                                    <h4 class="course-card-closing-title"><?= htmlspecialchars($program['closing_title']) ?></h4>
                                    <p class="course-card-closing-text"><?= preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', nl2br(htmlspecialchars($program['closing_desc'] ?? ''))) ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Main Reusable Button Component from common/button.php -->
                            <div class="training-card-action">
                                <?php
                                    $btn_text    = 'Enquire for Batches';
                                    $btn_url     = '#serviceBookingModal';
                                    $btn_class   = 'Btn-Training-Card';
                                    $clean_title = htmlspecialchars(html_entity_decode(strip_tags($program['title']), ENT_QUOTES, 'UTF-8'));
                                    $btn_attr    = 'data-bs-toggle="modal" data-bs-target="#serviceBookingModal" data-service-title="' . $clean_title . '" data-service-category="II. Training"';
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