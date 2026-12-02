<?php

$service_cards_pretitle = $service_cards_pretitle ?? 'SACRED OFFERINGS &amp; MODALITIES';
$service_cards_title    = $service_cards_title ?? 'Comprehensive <em>Holistic Services</em>';
$service_cards_subtitle = $service_cards_subtitle ?? 'Explore our tailored energy therapies, trauma recovery, and personal healing sessions held in a compassionate, non-judgmental sanctuary.';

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

$full_services_list = $full_services_list ?? [
    [
        'title' => 'Reiki Healing',
        'image' => resolve_service_img('assets/images/services/Reiki Healing.jpg'),
        'desc'  => "A Japanese energy-healing practice working with universal life force energy. Reiki Grandmasters Sreeparvathy and Sravanti offer personalised sessions that balance the aura and chakras, supporting relaxation, harmony and overall well-being.",
        'url'   => 'contact.php?service=Reiki+Healing'
    ],
    [
        'title' => 'Crystal Healing & Crystal Spa',
        'image' => resolve_service_img('assets/images/services/Crystal Healing.jpg'),
        'desc'  => "Crystal healing, chakra-focused sessions and crystal spa experiences, with crystals chosen for your needs. Available in person or online with couriered crystals and guidance, plus personalised crystal sets and charged grids.",
        'url'   => 'contact.php?service=Crystal+Healing+and+Crystal+Spa'
    ],
    [
        'title' => 'Angel Healing',
        'image' => resolve_service_img('assets/images/services/Angel-Healing.jpg'),
        'desc'  => "A spiritual practice of prayer, intention and guided connection with angels, archangels and guardian angels. Personalised sessions may include reflective card-based guidance to help you gain perspective, not guaranteed predictions.",
        'url'   => 'contact.php?service=Angel+Healing'
    ],
    [
        'title' => 'Energy Healing',
        'image' => resolve_service_img('assets/images/services/Energy healing.jpg'),
        'desc'  => "Sessions drawing on traditional energy-work concepts, including the body's meridian and chakra systems. Techniques are selected according to your individual needs and the purpose of each session.",
        'url'   => 'contact.php?service=Energy+Healing'
    ],
    [
        'title' => 'EFT – Emotional Freedom Techniques',
        'image' => resolve_service_img('assets/images/services/EFT.jpg'),
        'desc'  => "Focused conversation combined with gentle tapping on acupressure points while attending to thoughts and feelings. Guided tapping statements and steps support emotional awareness, release and healthier coping.",
        'url'   => 'contact.php?service=EFT'
    ],
    [
        'title' => 'Counselling & Personal Guidance',
        'image' => resolve_service_img('assets/images/services/Counselling.jpg'),
        'desc'  => "A supportive one-to-one space to talk through concerns, gain perspective and explore practical next steps. Certified counsellors use attentive listening and self-reflection tools in a respectful, non-judgmental way.",
        'url'   => 'contact.php?service=Counselling+and+Personal+Guidance'
    ],
    [
        'title' => 'Trauma-Informed Support',
        'image' => resolve_service_img('assets/images/services/Trauma Healing.jpg'),
        'desc'  => "A gently paced, personalised process for those affected by difficult experiences, drawing on EFT, grounding, relaxation and energy-based practices. Complementary to, not a replacement for, trauma-focused mental-health care.",
        'url'   => 'contact.php?service=Trauma-Informed+Support'
    ],
    [
        'title' => 'Personal Transformation Healing',
        'image' => resolve_service_img('assets/images/services/Personal Transformation.jpg'),
        'desc'  => "A tailored series of sessions for recurring challenges or meaningful personal goals. After a clarity conversation, we combine suitable modalities to build self-awareness, resilience and a constructive mindset, with continued guidance.",
        'url'   => 'contact.php?service=Personal+Transformation+Healing'
    ],
    [
        'title' => 'Guided Meditation & Alpha Meditation',
        'image' => resolve_service_img('assets/images/services/Guided Meditation.jpg'),
        'desc'  => "One-to-one meditation for relaxation, focus and inner reflection, drawing on the five elements, nature, visualisation and alpha meditation. Each practice is chosen and adapted to your needs, comfort and experience.",
        'url'   => 'contact.php?service=Guided+Meditation+and+Alpha+Meditation'
    ],
    [
        'title' => 'Tarot Reading',
        'image' => resolve_service_img('assets/images/services/Tarot Card Reading.jpg'),
        'desc'  => "A reflective guidance session using selected card decks to explore a question, consider new perspectives and build awareness. Not a guaranteed prediction or a substitute for professional health, legal or financial advice.",
        'url'   => 'contact.php?service=Tarot+Reading'
    ],
    [
        'title' => 'Therapeutic Yoga & Yoga-Based Healing',
        'image' => resolve_service_img('assets/images/services/Therapeutic Yoga.jpg'),
        'desc'  => "Personalised sessions with therapeutic asanas, breathwork, mudras, relaxation and meditation. No experience needed: we start where you are, with seated or chair-based practices, and gently progress to the mat at your pace.",
        'url'   => 'contact.php?service=Therapeutic+Yoga'
    ],
];
?>

<section class="service-cards-section position-relative" id="servicesGrid" aria-label="Comprehensive Healing Services">
    <div class="container">
        
        <!-- Section Header -->
        <div class="service-cards-header text-center">
         
            <h2 class="service-cards-title"><?= $service_cards_title ?></h2>
           
        </div>

        <!-- 3-Column Service Cards Grid (Desktop: 3 cols, Tablet: 2 cols, Mobile: 1 col) -->
        <div class="row service-cards-row justify-content-center">
            <?php
                $service_slugs = [
                    'Reiki Healing'                           => 'reiki-healing',
                    'Crystal Healing & Crystal Spa'           => 'crystal-healing',
                    'Crystal Healing'                         => 'crystal-healing',
                    'Angel Healing'                           => 'angel-healing',
                    'Energy Healing'                          => 'energy-healing',
                    'Energy healing'                          => 'energy-healing',
                    'EFT – Emotional Freedom Techniques'      => 'eft',
                    'EFT'                                     => 'eft',
                    'Counselling & Personal Guidance'         => 'counselling',
                    'Counselling'                             => 'counselling',
                    'Trauma-Informed Support'                 => 'trauma-healing',
                    'Trauma Healing'                          => 'trauma-healing',
                    'Personal Transformation Healing'         => 'personal-transformation',
                    'Guided Meditation & Alpha Meditation'    => 'meditations',
                    'Meditations'                             => 'meditations',
                    'Tarot Reading'                           => 'tarot-card-reading',
                    'Tarot Card reading'                      => 'tarot-card-reading',
                    'Therapeutic Yoga & Yoga-Based Healing'   => 'therapeutic-yoga',
                    'Therapeutic Yoga'                        => 'therapeutic-yoga',
                ];
            ?>
            <?php foreach ($full_services_list as $index => $service): ?>
                <?php
                    $card_id = $service_slugs[$service['title']] ?? strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $service['title'])));
                ?>
                <div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch mb-4 service-card-col" id="<?= htmlspecialchars($card_id) ?>">
                    <article class="service-item-card">
                        
                        <!-- Top Image -->
                        <div class="service-item-media">
                            <img src="<?= htmlspecialchars($service['image']) ?>" 
                                 alt="<?= htmlspecialchars($service['title']) ?> at SS Healing Rays" 
                                 loading="lazy">
                        </div>

                        <!-- Card Body (Heading + Description + Enquire Button) -->
                        <div class="service-item-body">
                            <span class="service-item-number"><?= sprintf('%02d', $index + 1) ?>.</span>
                            <h3 class="service-item-title"><?= htmlspecialchars($service['title']) ?></h3>
                            <div class="service-item-desc">
                                <?php 
                                    $paragraphs = preg_split('/\n\s*\n/', trim($service['desc']));
                                    foreach ($paragraphs as $para): 
                                ?>
                                    <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Main Reusable Button Component from common/button.php -->
                            <div class="service-item-actions">
                                <?php
                                    $btn_text    = 'Enquire Now';
                                    $btn_url     = '#serviceBookingModal';
                                    $btn_class   = 'Btn-Card-Main w-100 justify-content-between';
                                    $clean_title = htmlspecialchars(html_entity_decode(strip_tags($service['title']), ENT_QUOTES, 'UTF-8'));
                                    $btn_attr    = 'data-bs-toggle="modal" data-bs-target="#serviceBookingModal" data-service-title="' . $clean_title . '" data-service-category="I. Healings" aria-label="Enquire about ' . $clean_title . '"';
                                    include dirname(__DIR__) . '/common/button.php';
                                ?>
                            </div>
                        </div>

                    </article>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>