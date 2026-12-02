<?php

$page_title        = 'Customer Stories – Voices of Transformation | SS Healing Rays';
$page_description  = 'Watch client video testimonials, read genuine WhatsApp message feedback, and explore 33 authentic healing stories across Âme Crystals, Reiki, EFT, and SHAMAA Yoga at SS Healing Rays.';
$current_page      = 'customer-stories';
$cta_text          = 'Chat with us';
$cta_url           = 'https://wa.me/919000606792';

// 1. Common Global Header
include __DIR__ . '/common/header.php';

// 2. Load 33 Written Testimonials from dataset/testimonials.json
$testimonials_file = __DIR__ . '/dataset/testimonials.json';
$raw_testimonials = [];
if (file_exists($testimonials_file)) {
    $parsed_t = json_decode(file_get_contents($testimonials_file), true);
    if (!empty($parsed_t['testimonials'])) {
        $raw_testimonials = $parsed_t['testimonials'];
    }
}

// 3. Load Videos and Screenshots from dataset/testimonialAssets.json
$assets_file = __DIR__ . '/dataset/testimonialAssets.json';
$raw_assets = [];
if (file_exists($assets_file)) {
    $raw_assets = json_decode(file_get_contents($assets_file), true) ?? [];
}

// Helper to categorize written testimonials into filter groups & badges
function resolve_written_meta(array $t): array {
    $cat = $t['category'] ?? '';
    if (stripos($cat, 'Crystal') !== false) {
        return [
            'group' => 'crystals',
            'badge' => !empty($t['crystal']) ? $t['crystal'] : 'Âme Crystals',
            'icon'  => 'bi-gem',
        ];
    }
    if (stripos($cat, 'Reiki') !== false) {
        return [
            'group' => 'reiki',
            'badge' => 'Reiki Practice',
            'icon'  => 'bi-stars',
        ];
    }
    if (stripos($cat, 'Shamaa') !== false || stripos($cat, 'Yoga') !== false) {
        return [
            'group' => 'yoga',
            'badge' => 'Therapeutic Yoga',
            'icon'  => 'bi-person-arms-up',
        ];
    }
    if (stripos($cat, 'EFT') !== false) {
        return [
            'group' => 'eft',
            'badge' => 'EFT & Clarity',
            'icon'  => 'bi-heart-pulse',
        ];
    }
    return [
        'group' => 'programmes',
        'badge' => 'Holistic Programme',
        'icon'  => 'bi-sun',
    ];
}

// Separate and normalize assets
$videos_list = [];
$screenshots_list = [];
foreach ($raw_assets as $asset) {
    if (!empty($asset['isDuplicate'])) {
        continue;
    }
    if (($asset['mediaType'] ?? '') === 'video') {
        $formatted_date = !empty($asset['date']) ? date('M Y', strtotime($asset['date'])) : '';
        $clean_title = !empty($asset['clientName']) 
            ? $asset['clientName'] . ' Video Testimony' 
            : (!empty($asset['title']) ? $asset['title'] : 'Client Video Experience');
        
        $videos_list[] = [
            'kind'    => 'video',
            'id'      => 'vid-' . ($asset['id'] ?? uniqid()),
            'type'    => 'video',
            'group'   => 'video',
            'badge'   => 'Video Experience',
            'icon'    => 'bi-play-circle-fill',
            'title'   => $clean_title,
            'src'     => $asset['relativePath'],
            'client'  => !empty($asset['clientName']) ? $asset['clientName'] : 'SS Healing Rays Seeker',
            'date'    => $formatted_date,
            'size'    => $asset['sizeFormatted'] ?? '',
        ];
    } elseif (($asset['mediaType'] ?? '') === 'image') {
        $src_source = $asset['source'] ?? 'WhatsApp';
        $badge_label = $src_source . ' Feedback';
        $formatted_date = !empty($asset['date']) ? date('M Y', strtotime($asset['date'])) : '';
        $caption = !empty($asset['date']) ? 'Client feedback note (' . date('F Y', strtotime($asset['date'])) . ')' : 'Authentic client message feedback';
        
        $screenshots_list[] = [
            'kind'    => 'screenshot',
            'id'      => 'shot-' . ($asset['id'] ?? uniqid()),
            'type'    => 'screenshot',
            'group'   => 'screenshot',
            'badge'   => $badge_label,
            'icon'    => ($src_source === 'Instagram') ? 'bi-instagram' : 'bi-whatsapp',
            'title'   => !empty($asset['title']) ? $asset['title'] : $badge_label,
            'src'     => $asset['relativePath'],
            'caption' => $caption,
            'date'    => $formatted_date,
        ];
    }
}

// Normalize written testimonials
$written_list = [];
foreach ($raw_testimonials as $item) {
    $meta = resolve_written_meta($item);
    $written_list[] = [
        'kind'     => 'written',
        'id'       => 'story-' . ($item['id'] ?? uniqid()),
        'type'     => 'written',
        'group'    => $meta['group'],
        'badge'    => $meta['badge'],
        'icon'     => $meta['icon'],
        'title'    => !empty($item['title']) ? $item['title'] : ($item['category'] ?? 'Healing Reflection'),
        'stars'    => !empty($item['rating']) ? (int)$item['rating'] : 5,
        'quote'    => $item['quote'] ?? '',
        'author'   => !empty($item['author']) ? $item['author'] : 'Valued Seeker',
        'guide'    => $item['practitioner'] ?? '',
        'crystal'  => $item['crystal'] ?? '',
    ];
}

// Interleave all 138 items for a rich multimedia Masonry presentation on "All" view
$all_cards = [];
$v_idx = 0; $v_count = count($videos_list);
$w_idx = 0; $w_count = count($written_list);
$s_idx = 0; $s_count = count($screenshots_list);

while ($v_idx < $v_count || $w_idx < $w_count || $s_idx < $s_count) {
    // 1 video
    if ($v_idx < $v_count) {
        $all_cards[] = $videos_list[$v_idx++];
    }
    // 2-3 written stories
    for ($k = 0; $k < 3 && $w_idx < $w_count; $k++) {
        $all_cards[] = $written_list[$w_idx++];
    }
    // 5-7 screenshots
    for ($k = 0; $k < 7 && $s_idx < $s_count; $k++) {
        $all_cards[] = $screenshots_list[$s_idx++];
    }
}

// Calculate precise counts for filter navigation pills
$counts = [
    'all'        => count($all_cards),
    'video'      => count($videos_list),
    'written'    => count($written_list),
    'screenshot' => count($screenshots_list),
    'crystals'   => 0,
    'reiki'      => 0,
    'yoga'       => 0,
    'eft'        => 0,
    'programmes' => 0,
];

foreach ($written_list as $w) {
    $g = $w['group'];
    if (isset($counts[$g])) {
        $counts[$g]++;
    }
}
?>

<main class="stories-page-wrapper">

    <section class="testimonials-section cs-stories-section position-relative" id="customerStoriesGrid" aria-label="Client Testimonials and Experiences">
        <div class="container">

            <!-- Section Header -->
            <div class="testimonials-header text-center mx-auto">
                <p class="testimonials-pretitle">VOICES OF TRANSFORMATION</p>
                <h2 class="testimonials-heading">
                    <span class="d-block">Words of Healing,</span>
                    <span class="d-block">
                        Felt from the
                        <span class="title-highlight">Heart</span>
                    </span>
                </h2>
                <p class="stories-section-lead">
                    Real reflections from our clients &mdash; <?= $counts['written'] ?> written journeys, <?= $counts['screenshot'] ?> heartfelt messages and <?= $counts['video'] ?> video stories.
                </p>
            </div>

            <!-- ================= 1. WRITTEN STORIES (4-line clamp) ================= -->
            <?php if (!empty($written_list)): ?>
            <div class="cs-block" id="writtenStories">
                <div class="cs-block-head">
                    <p class="cs-block-pretitle"><i class="bi bi-card-text"></i> Written Stories</p>
                    <h3 class="cs-block-title">Journeys of <em>Healing</em></h3>
                </div>

                <nav class="stories-filter-nav" aria-label="Filter written stories by modality">
                    <button type="button" class="stories-filter-btn active" data-filter="all">
                        All Stories <span class="stories-filter-count"><?= $counts['written'] ?></span>
                    </button>
                    <?php
                        $cs_filters = [
                            'crystals'   => ['bi-gem', 'Âme Crystals'],
                            'reiki'      => ['bi-stars', 'Reiki'],
                            'yoga'       => ['bi-person-arms-up', 'SHAMAA Yoga'],
                            'eft'        => ['bi-heart-pulse', 'EFT'],
                            'programmes' => ['bi-sun', 'Holistic Programmes'],
                        ];
                        foreach ($cs_filters as $key => [$icon, $label]):
                            if (empty($counts[$key])) continue;
                    ?>
                        <button type="button" class="stories-filter-btn" data-filter="<?= $key ?>">
                            <i class="bi <?= $icon ?>"></i> <?= htmlspecialchars($label) ?> <span class="stories-filter-count"><?= $counts[$key] ?></span>
                        </button>
                    <?php endforeach; ?>
                </nav>

                <div class="cs-written-grid">
                    <?php foreach ($written_list as $card): ?>
                        <article class="cs-written-card" data-group="<?= htmlspecialchars($card['group']) ?>">
                            <div class="cs-written-top">
                                <div class="masonry-stars" aria-label="<?= $card['stars'] ?> out of 5 stars">
                                    <?php for ($s = 0; $s < $card['stars']; $s++): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="masonry-badge">
                                    <i class="bi <?= htmlspecialchars($card['icon']) ?>"></i>
                                    <?= htmlspecialchars($card['badge']) ?>
                                </span>
                            </div>

                            <h4 class="cs-written-title"><?= htmlspecialchars($card['title']) ?></h4>

                            <p class="cs-written-quote">&ldquo;<?= htmlspecialchars($card['quote']) ?>&rdquo;</p>
                            <button type="button" class="cs-read-more" aria-expanded="false" hidden>Read more</button>

                            <div class="cs-written-footer">
                                <span class="cs-written-author"><?= htmlspecialchars($card['author']) ?></span>
                                <?php if (!empty($card['guide'])): ?>
                                    <span class="masonry-meta-item"><i class="bi bi-stars"></i> Guided by <?= htmlspecialchars($card['guide']) ?></span>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- ================= 2. CLIENT MESSAGES (Slider) ================= -->
            <?php if (!empty($screenshots_list)): ?>
            <div class="cs-block" id="messageStories">
                <div class="cs-block-head cs-block-head--split">
                    <div>
                        <p class="cs-block-pretitle"><i class="bi bi-whatsapp"></i> Client Messages</p>
                        <h3 class="cs-block-title">Notes of <em>Gratitude</em></h3>
                    </div>
                    <div class="cs-slider-nav">
                        <button type="button" class="cs-slider-btn cs-shots-prev" aria-label="Previous message"><i class="bi bi-arrow-left"></i></button>
                        <button type="button" class="cs-slider-btn cs-shots-next" aria-label="Next message"><i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <div class="swiper cs-shots-swiper" id="csShotsSwiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($screenshots_list as $card): ?>
                            <div class="swiper-slide cs-shot-slide">
                                <button type="button" class="cs-shot-card masonry-screenshot-click" data-full-src="<?= htmlspecialchars($card['src']) ?>" aria-label="View full message">
                                    <img src="<?= htmlspecialchars($card['src']) ?>" alt="Client feedback message" class="cs-shot-img" loading="lazy">
                                    <span class="masonry-zoom-pill"><i class="bi bi-arrows-fullscreen"></i> Tap to Zoom</span>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination cs-shots-pagination"></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- ================= 3. VIDEO REFLECTIONS ================= -->
            <?php if (!empty($videos_list)): ?>
            <div class="cs-block" id="videoStories">
                <div class="cs-block-head">
                    <p class="cs-block-pretitle"><i class="bi bi-play-circle-fill"></i> Video Reflections</p>
                    <h3 class="cs-block-title">In Their Own <em>Words</em></h3>
                </div>
                <div class="cs-video-grid">
                    <?php foreach ($videos_list as $card): ?>
                        <div class="cs-video-card">
                            <video controls preload="metadata" playsinline class="cs-video-player" aria-label="Client Video Testimonial">
                                <source src="<?= htmlspecialchars($card['src']) ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Bottom Call to Action Card -->
            <div class="stories-bottom-cta">
                <h3 class="stories-bottom-cta-heading">
                    Ready to Write Your Own <em>Healing Story</em>?
                </h3>
                <p class="stories-bottom-cta-desc">
                    Whether you are seeking relief from stress, releasing emotional burdens, or realigning your inner energy, our compassionate guides are here to walk with you.
                </p>
                <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                    <?php
                        $btn_text  = 'Book a Healing Session';
                        $btn_url   = 'contact';
                        $btn_class = 'Btn-Profile-Primary';
                        include __DIR__ . '/common/button.php';
                    ?>
                </div>
            </div>

        </div>
    </section>

</main>

<!-- Lightbox Modal for Full-Size Screenshot View -->
<div class="modal fade" id="testimonialImageModal" tabindex="-1" aria-labelledby="testimonialImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered testimonial-modal-dialog">
        <div class="modal-content border-0 bg-dark bg-opacity-75 shadow-none" style="backdrop-filter: blur(8px);">
            <div class="modal-header border-0 pb-0 justify-content-end">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-2 p-md-3">
                <img src="" id="modalTestimonialImg" class="testimonial-modal-img" alt="Client Feedback Note">
            </div>
        </div>
    </div>
</div>

<script>
// Customer Stories: written-story filter, 4-line "Read more", message slider & lightbox
document.addEventListener('DOMContentLoaded', function () {
    // --- Written stories filter ---
    const filterBtns = document.querySelectorAll('#writtenStories .stories-filter-btn');
    const writtenCards = document.querySelectorAll('.cs-written-card');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-filter');
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            if (window.innerWidth <= 991 && typeof this.scrollIntoView === 'function') {
                this.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
            writtenCards.forEach(card => {
                card.hidden = !(target === 'all' || card.getAttribute('data-group') === target);
            });
            refreshReadMore();
        });
    });

    // --- 4-line clamp: show "Read more" only when text overflows ---
    function refreshReadMore() {
        writtenCards.forEach(card => {
            if (card.hidden) return;
            const quote = card.querySelector('.cs-written-quote');
            const btn = card.querySelector('.cs-read-more');
            if (!quote || !btn || card.classList.contains('is-expanded')) return;
            btn.hidden = quote.scrollHeight <= quote.clientHeight + 2;
        });
    }
    writtenCards.forEach(card => {
        const btn = card.querySelector('.cs-read-more');
        if (!btn) return;
        btn.addEventListener('click', function () {
            const expanded = card.classList.toggle('is-expanded');
            btn.textContent = expanded ? 'Show less' : 'Read more';
            btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    });
    refreshReadMore();
    window.addEventListener('resize', refreshReadMore);
    document.fonts && document.fonts.ready.then(refreshReadMore);

    // --- Lightbox for message screenshots ---
    const modalElement = document.getElementById('testimonialImageModal');
    const modalImg = document.getElementById('modalTestimonialImg');
    let bsModal = null;
    if (modalElement && typeof bootstrap !== 'undefined') {
        bsModal = new bootstrap.Modal(modalElement);
    }
    document.querySelectorAll('.masonry-screenshot-click').forEach(trigger => {
        trigger.addEventListener('click', function () {
            if (modalImg) modalImg.src = this.getAttribute('data-full-src');
            if (bsModal) bsModal.show();
        });
    });
});

// --- Message screenshots slider (Swiper loads in footer) ---
window.addEventListener('load', function () {
    if (typeof Swiper === 'undefined' || !document.getElementById('csShotsSwiper')) return;
    new Swiper('#csShotsSwiper', {
        slidesPerView: 1.25,
        spaceBetween: 14,
        grabCursor: true,
        loop: true,
        autoplay: { delay: 3500, disableOnInteraction: false, pauseOnMouseEnter: true },
        pagination: { el: '.cs-shots-pagination', clickable: true, dynamicBullets: true },
        navigation: { nextEl: '.cs-shots-next', prevEl: '.cs-shots-prev' },
        breakpoints: {
            576:  { slidesPerView: 2.2, spaceBetween: 16 },
            768:  { slidesPerView: 3,   spaceBetween: 18 },
            1200: { slidesPerView: 4,   spaceBetween: 22 },
        },
    });
});
</script>

<?php
// 4. Common Global Footer
include __DIR__ . '/common/footer.php';
?>
