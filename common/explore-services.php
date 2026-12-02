<?php
/**
 * ==============================================================================
 * Explore Other Services - SS Healing Rays
 * Shown at the bottom of each service page. Lists buttons to the other
 * service pages, hiding the one currently being viewed (via $current_page).
 * ==============================================================================
 */

$explore_services_all = [
    'services' => ['label' => 'Healings',                         'url' => 'services'],
    'training' => ['label' => 'Training',                         'url' => 'training'],
    'courses'  => ['label' => 'Holistic Transformation Program',  'url' => 'course'],
    'workshop' => ['label' => 'Workshops',                        'url' => 'workshop'],
];

$explore_current = $current_page ?? '';
$explore_links   = array_filter(
    $explore_services_all,
    fn($key) => $key !== $explore_current,
    ARRAY_FILTER_USE_KEY
);
?>

<section class="explore-services-section" id="exploreServices" aria-label="Explore Our Other Services">
    <div class="container">
        <div class="explore-services-inner text-center">
            <h2 class="explore-services-title">Explore Our Other <em>Services</em></h2>
            <div class="explore-services-buttons">
                <?php foreach ($explore_links as $link): ?>
                    <?php
                        $btn_text  = $link['label'];
                        $btn_url   = $link['url'];
                        $btn_class = 'Btn-Explore-Service';
                        $btn_attr  = '';
                        include __DIR__ . '/button.php';
                    ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
