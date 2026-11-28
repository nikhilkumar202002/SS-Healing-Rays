<?php

$testimonials_pretitle        = $testimonials_pretitle ?? 'VOICES OF TRANSFORMATION';
$testimonials_title_1         = $testimonials_title_1 ?? 'Words of Healing,';
$testimonials_title_2         = $testimonials_title_2 ?? 'Felt from the';
$testimonials_title_highlight = $testimonials_title_highlight ?? 'Heart';
$testimonials_grid_items = $testimonials_grid_items ?? [

    // --- ROW 1: SHAMAA WELLNESS & HEALING ---
    // 01 · THERAPEUTIC YOGA · MEERA · AUSTRALIA
    [
        'type'        => 'testimonial',
        'stars'       => 5,
        'highlight'   => 'Therapeutic Yoga · From Yoga Hesitation to Confidence',
        'category'    => 'SHAMAA · Therapeutic Yoga',
        'description' => "I was struggling with stress and anxiety and was initially hesitant to even step onto a yoga mat. With Sravanti's patient guidance, we started with simple breathwork and mudras. Today, I confidently practise Surya Namaskara and feel proud of how far I have come.",
        'name'        => 'Meera · Australia',
    ],

    // 02 · PERSONALIZED YOGA · SOUJANYA · USA
    [
        'type'        => 'testimonial',
        'stars'       => 5,
        'highlight'   => 'Personalized Yoga · A Journey Towards a Healthier Lifestyle',
        'category'    => 'SHAMAA · Personalized Yoga',
        'description' => "I wanted to improve my fitness and build a healthier lifestyle but struggled with consistency. The personalized yoga sessions helped me progress at my own pace, understand my body and develop a regular wellness routine. I truly appreciate the individual attention and encouragement.",
        'name'        => 'Soujanya · USA',
    ],

    // 03 · EFT · ANJALI · BENGALURU, INDIA
    [
        'type'        => 'testimonial',
        'stars'       => 5,
        'highlight'   => 'EFT · Overcoming Fear, Embracing Confidence',
        'category'    => 'SHAMAA · EFT',
        'description' => "I had a deep fear of interviews despite being confident in my professional abilities. After an EFT session with Sravanti, I felt better prepared and approached an important interview with confidence. I went on to receive a wonderful salary hike!",
        'name'        => 'Anjali · Bengaluru, India',
    ],

    // --- ROW 2: ÂME CRYSTALS ---
    // 01 · TIGER'S EYE · APARNA AKELLA
    [
        'type'        => 'testimonial',
        'stars'       => 5,
        'highlight'   => 'Tiger’s Eye · Finding Confidence & Career Clarity',
        'category'    => 'Âme Crystals',
        'description' => "During a difficult career phase, I struggled with low confidence and clarity. With Parvathy's crystal guidance and my self-healing practice, I gradually rebuilt my confidence and continued pursuing opportunities. Eventually, I found a role that felt tailor-made for me!",
        'name'        => 'Aparna Akella',
    ],

    // 02 · LAPIS LAZULI · RADHIKA P.
    [
        'type'        => 'testimonial',
        'stars'       => 5,
        'highlight'   => 'Lapis Lazuli · Unlocking Creativity & Focus',
        'category'    => 'Âme Crystals',
        'description' => "Lapis Lazuli works beautifully for me when I choreograph my dances. Whenever I get stuck with steps or movements, wearing the bracelet helps me settle into the process. Give it a little time, and creativity begins to flow!",
        'name'        => 'Radhika P.',
    ],

    // 03 · PINK RHODONITE · DIVYA
    [
        'type'        => 'testimonial',
        'stars'       => 5,
        'highlight'   => 'Pink Rhodonite · Emotional Balance & Inner Resilience',
        'category'    => 'Âme Crystals',
        'description' => "I started wearing Pink Rhodonite with the intention of letting go of the past and protecting my happiness. I now find myself responding more practically, facing difficult emotions with greater balance and learning not to judge myself or others.",
        'name'        => 'Divya',
    ],
];
?>

<section class="testimonials-section position-relative" id="testimonials" aria-label="Client Testimonials and Experiences">
    <div class="container">
        
        <!-- 1. Section Header -->
        <div class="testimonials-header text-center mx-auto">
            <p class="testimonials-pretitle"><?= htmlspecialchars($testimonials_pretitle) ?></p>
            <h2 class="testimonials-heading">
                <span class="d-block"><?= htmlspecialchars($testimonials_title_1) ?></span>
                <span class="d-block">
                    <?= htmlspecialchars($testimonials_title_2) ?>
                    <span class="title-highlight"><?= htmlspecialchars($testimonials_title_highlight) ?></span>
                </span>
            </h2>
        </div>

        <!-- 2. Clean 2 Rows x 3 Columns Bento Grid of Testimonials -->
        <div class="testimonials-bento-grid">
            <?php foreach ($testimonials_grid_items as $item): ?>
                <?php if ($item['type'] === 'image'): ?>
                    <!-- Image-Only Card -->
                    <article class="bento-card bento-card-image-only">
                        <img src="<?= htmlspecialchars($item['image']) ?>" 
                             alt="<?= htmlspecialchars($item['alt'] ?? 'Healing Experience') ?>" 
                             class="bento-image-fill" 
                             loading="lazy">
                    </article>
                <?php else: ?>
                    <!-- Testimonial Card (Stars -> Description -> Name -> Highlight) -->
                    <article class="bento-card">
                        
                        <!-- 1. Stars (Centered, Gold) -->
                        <div class="bento-stars" aria-label="<?= (int)$item['stars'] ?> out of 5 stars">
                            <?php for ($i = 0; $i < (int)$item['stars']; $i++): ?>
                                <i class="bi bi-star-fill"></i>
                            <?php endfor; ?>
                        </div>

                        <!-- 2. Description in Lato with Inverted Commas (Centered) -->
                        <p class="bento-description">
                            &ldquo;<?= htmlspecialchars($item['description']) ?>&rdquo;
                        </p>

                        <!-- 3. Name in Marcellus Font (Centered) -->
                        <h3 class="bento-name">
                            <?= htmlspecialchars($item['name']) ?>
                        </h3>

                        <!-- 4. Modality / Highlight Tag -->
                        <?php if (!empty($item['highlight'])): ?>
                            <span class="bento-highlight">
                                <?= htmlspecialchars($item['highlight']) ?>
                            </span>
                        <?php endif; ?>

                    </article>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

    </div>
</section>
