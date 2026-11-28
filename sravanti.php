<?php

$page_title        = 'Sravanti – Energy Healing Practitioner, Inner Transformation Coach & Therapeutic Yoga Teacher | SS Healing Rays';
$page_description  = 'Awaken your inner balance with Sravanti through integrated Energy Healing, Emotional Well-being, Meditation, and Therapeutic Yoga at SS Healing Rays.';
$current_page      = 'about';

// WhatsApp Direct Connect Configuration with Initial Message
$whatsapp_phone    = '+91 99660 10981';
$whatsapp_digits   = '919966010981';
$whatsapp_message  = 'Hi Sravanti, I would like to book a one-on-one Clarity Call.';
$whatsapp_url      = 'https://wa.me/' . $whatsapp_digits . '?text=' . rawurlencode($whatsapp_message);

$phone_number      = $whatsapp_phone;
$phone_tel         = '+919966010981';
$cta_text          = 'Book Clarity Call';
$cta_url           = $whatsapp_url;

include __DIR__ . '/common/header.php';
?>

<main class="profile-page-wrapper">
    <section class="profile-section position-relative" id="sravantiProfile" aria-label="Sravanti Personal Profile Details">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-start">
       
                <!-- ==============================================================
                     1. LEFT COLUMN: Main Scrollable Content
                     ============================================================== -->
                <div class="col-12 col-lg-7 col-xl-7 profile-content-scroll-col">
                    
                    <!-- Breadcrumb Navigation -->
                    <nav class="profile-breadcrumb mb-3" aria-label="Breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="aboutus">About Us</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Sravanti</li>
                        </ol>
                    </nav>

                    <!-- Practitioner Eyebrow Badge & Title -->
                    <div class="profile-pretitle-badge">
                        <i class="bi bi-flower1" aria-hidden="true"></i>
                        <span>Sravanti</span>
                    </div>

                    <span class="profile-title-tagline d-block">
                        Energy Healing Practitioner &bull; Inner Transformation Coach &bull; Therapeutic Yoga Teacher
                    </span>

                    <!-- Main Hero Headline -->
                    <h1 class="profile-hero-title">
                        Awaken Your Inner Balance Through <em>Energy</em>, <em>Awareness</em> &amp; Yoga
                    </h1>

                    <!-- Lead Paragraphs -->
                    <div class="profile-lead-sub">
                        <p class="mb-3">
                            I help individuals, especially women, navigate their physical, emotional and mental challenges through an integrated approach combining energy healing, emotional well-being practices, meditation and therapeutic yoga.
                        </p>
                        <p class="mb-0">
                            My approach is simple: understand the individual first, identify their needs and then create a personalised path towards greater awareness, balance and well-being.
                        </p>
                    </div>

                    <!-- Profile Primary Actions -->
                    <div class="profile-hero-actions d-flex flex-wrap gap-3 mb-5">
                        <?php
                            $btn_text  = 'Book Clarity Call';
                            $btn_url   = 'tel:' . preg_replace('/[^\d+]/', '', $phone_tel);
                            $btn_class = 'Btn-Profile-Primary';
                            $btn_attr  = 'title="Call ' . htmlspecialchars($phone_number) . '"';
                            include __DIR__ . '/common/button.php';
                        ?>
                        <?php
                            $btn_text  = 'Connect on WhatsApp';
                            $btn_url   = $whatsapp_url;
                            $btn_class = 'Btn-Profile-Secondary';
                            $btn_attr  = 'target="_blank" rel="noopener noreferrer" title="Chat with Sravanti on WhatsApp"';
                            include __DIR__ . '/common/button.php';
                        ?>
                    </div>

                    <!-- ==============================================================
                         Section 1: My Journey – From Personal Healing to Guiding Others
                         ============================================================== -->
                    <div class="profile-story-block" id="my-journey">
                        <h2 class="profile-section-heading">
                            My Journey &mdash; From Personal Healing to <em>Guiding Others</em>
                        </h2>
                        
                        <p class="profile-story-text">
                            My inclination towards meditation and inner well-being began during childhood. I was naturally drawn towards meditation, self-awareness and exploring ways to connect with myself.
                        </p>

                        <p class="profile-story-text">
                            My deeper journey into healing began nearly a decade ago when I started practising Reiki along with my friend Sreeparvathy. Initially, my intention was to work through my own physical, emotional and work-life balance challenges.
                        </p>

                        <p class="profile-story-text">
                            As I continued my practice, I began noticing changes in the way I understood myself, approached difficult situations and responded to life's challenges. This personal experience inspired me to explore healing more deeply and learn different modalities.
                        </p>

                        <div class="profile-quote-callout">
                            <p>
                                &ldquo;Healing is not about becoming someone else. It is about understanding yourself more deeply, finding the support that feels right and creating space for growth&mdash;one step at a time.&rdquo;
                            </p>
                        </div>

                        <p class="profile-story-text">
                            Over the years, I have continuously upgraded my knowledge and skills in energy healing, emotional wellness, meditation and other holistic practices. I also wanted to understand well-being through the physical body, which led me to pursue formal yoga education and therapeutic yoga training.
                        </p>

                        <p class="profile-story-text">
                            Today, I bring these areas together to support individuals through a personalised mind-body-spirit approach.
                        </p>
                    </div>

                    <!-- ==============================================================
                         Section 2: My Three Pillars of Well-being
                         ============================================================== -->
                    <div class="profile-pillars-section mb-5" id="healing-pillars">
                        <div class="profile-pillars-header mb-4">
                            <div class="profile-pillars-badge">
                                <i class="bi bi-stars"></i>
                                <span>Holistic Framework</span>
                            </div>
                            <h2 class="profile-section-heading mb-0">
                                My Three Pillars of <em>Well-being</em>
                            </h2>
                        </div>
                        
                        <div class="profile-pillars-grid">
                            
                            <!-- Pillar 1: Energy Healing & Spiritual Awareness -->
                            <div class="profile-pillar-card">
                                <div class="profile-pillar-content">
                                    <div class="profile-pillar-header-row">
                                        <h4>1. Energy Healing &amp; Spiritual Awareness</h4>
                                        <span class="profile-pillar-badge-num">Pillar I</span>
                                    </div>
                                    <p>
                                        I work with energy-based practices that can offer a supportive space for relaxation, self-awareness and inner balance.
                                    </p>
                                    
                                    <div class="profile-modality-tags">
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Usui Reiki &amp; Karuna Reiki</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Chakra Healing &amp; Balancing</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Crystal Healing &amp; Therapy</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Angel Therapy</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Ho'oponopono</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Inner Child Healing</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Energy Healing</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Alpha Meditation</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Akashic Reading</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Tarot Reading</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Angels, Guides &amp; Angel Numbers</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Pillar 2: Emotional Well-being & Inner Transformation -->
                            <div class="profile-pillar-card">
                                <div class="profile-pillar-content">
                                    <div class="profile-pillar-header-row">
                                        <h4>2. Emotional Well-being &amp; Inner Transformation</h4>
                                        <span class="profile-pillar-badge-num">Pillar II</span>
                                    </div>
                                    <p>
                                        I support individuals in exploring their concerns, understanding emotional patterns and developing greater self-awareness through individual guidance and supportive practices.
                                    </p>

                                    <div class="profile-modality-tags">
                                        <span class="modality-tag"><i class="bi bi-check2"></i> EFT (Emotional Freedom Techniques)</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Emotional Awareness &amp; Self-Reflection</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Inner Child Healing</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Ho'oponopono</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Meditation &amp; Relaxation</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Personal Transformation Guidance</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> One-on-One Coaching &amp; Mentoring</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Pillar 3: Therapeutic Yoga & Physical Well-being -->
                            <div class="profile-pillar-card">
                                <div class="profile-pillar-content">
                                    <div class="profile-pillar-header-row">
                                        <h4>3. Therapeutic Yoga &amp; Physical Well-being</h4>
                                        <span class="profile-pillar-badge-num">Pillar III</span>
                                    </div>
                                    <p>
                                        My yoga journey has helped me understand that yoga extends far beyond physical postures. It is an integrated practice involving the body, breath and mind. I lead therapeutic yoga sessions and adapt practices to individual needs and abilities.
                                    </p>

                                    <div class="profile-modality-tags">
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Therapeutic Yoga</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Face Yoga</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Asana &amp; Mindful Movement</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Pranayama &amp; Breathwork</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Mudras</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Relaxation Techniques</span>
                                        <span class="modality-tag"><i class="bi bi-check2"></i> Guided Meditation</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ==============================================================
                         Section 3: My Approach – Understand First, Personalise Next
                         ============================================================== -->
                    <div class="profile-story-block" id="my-approach">
                        <h2 class="profile-section-heading">
                            My Approach &mdash; <em>Understand First</em>, Personalise Next
                        </h2>
                        
                        <p class="profile-story-text">
                            Every individual is different. I do not believe in recommending the same healing method or yoga practice to everyone. My process begins with a Clarity Call, where I listen to your concerns, understand your current situation and explore what you would like to work towards.
                        </p>

                        <p class="profile-story-text">
                            Based on our conversation, I discuss suitable options. These may include energy healing, EFT, emotional well-being practices, therapeutic yoga, meditation or a combination of modalities. You can then decide what feels appropriate and comfortable for you.
                        </p>

                        <!-- 4-Step Process Grid -->
                        <div class="profile-approach-grid">
                            
                            <div class="approach-step-card">
                                <div class="approach-step-num">01</div>
                                <h4 class="approach-step-title">Listen &amp; Understand</h4>
                                <p class="approach-step-desc">
                                    Understand your concerns, challenges and expectations in a compassionate, safe space.
                                </p>
                            </div>

                            <div class="approach-step-card">
                                <div class="approach-step-num">02</div>
                                <h4 class="approach-step-title">Identify &amp; Guide</h4>
                                <p class="approach-step-desc">
                                    Explore the areas where you need support and discuss suitable practices tailored to you.
                                </p>
                            </div>

                            <div class="approach-step-card">
                                <div class="approach-step-num">03</div>
                                <h4 class="approach-step-title">Personalise</h4>
                                <p class="approach-step-desc">
                                    Design an integrated approach based on your individual needs, comfort level and goals.
                                </p>
                            </div>

                            <div class="approach-step-card">
                                <div class="approach-step-num">04</div>
                                <h4 class="approach-step-title">Guide &amp; Support</h4>
                                <p class="approach-step-desc">
                                    Provide one-on-one sessions, mentoring and ongoing guidance throughout your agreed programme.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- ==============================================================
                         Section 4: CHETAN – Transformation Programme
                         ============================================================== -->
                    <div class="chetan-feature-box" id="chetan-programme">
                        <div class="chetan-badge">
                            <i class="bi bi-gem"></i>
                            <span>Personalised Signature Journey</span>
                        </div>
                        <h3 class="chetan-title">
                            CHETAN &mdash; An Integrated <em>Mind, Body &amp; Spirit</em> Programme
                        </h3>
                        <p class="chetan-desc">
                            CHETAN is my personalised one-on-one coaching and mentoring programme for individuals seeking a structured and integrated approach to their well-being. Rather than focusing on a single modality, I bring together my experience in energy healing, EFT, emotional well-being, meditation and therapeutic yoga to create an individualised programme based on the client's goals and requirements.
                        </p>

                        <div class="chetan-areas-row">
                            <div class="chetan-area-col">
                                <div class="chetan-area-tag">
                                    <i class="bi bi-person-walking"></i>
                                    <span>Body</span>
                                </div>
                                <p class="chetan-area-text">
                                    Therapeutic yoga, mindful movement, breathwork and restorative somatic relaxation.
                                </p>
                            </div>

                            <div class="chetan-area-col">
                                <div class="chetan-area-tag">
                                    <i class="bi bi-heart-pulse"></i>
                                    <span>Mind</span>
                                </div>
                                <p class="chetan-area-text">
                                    Emotional awareness, EFT meridian tapping, meditation and personal transformation practices.
                                </p>
                            </div>

                            <div class="chetan-area-col">
                                <div class="chetan-area-tag">
                                    <i class="bi bi-stars"></i>
                                    <span>Spirit</span>
                                </div>
                                <p class="chetan-area-text">
                                    Energy healing, Reiki, chakra practices and deep spiritual connection.
                                </p>
                            </div>
                        </div>

                        <p class="chetan-footer-note">
                            Each programme is customised according to the individual's needs, interests and comfort level. Through one-on-one mentoring, guided sessions and ongoing support, I help clients work towards their personal well-being goals. <strong>CHETAN is not a one-size-fits-all programme; it is a guided journey designed around the individual.</strong>
                        </p>
                    </div>

                    <!-- ==============================================================
                         Section 5: Qualifications & Training
                         ============================================================== -->
                    <div class="profile-story-block" id="qualifications">
                        <h2 class="profile-section-heading">
                            Qualifications &amp; <em>Certified Training</em>
                        </h2>

                        <div class="profile-qualifications-grid">
                            
                            <div class="qualification-badge-card">
                                <div class="qualification-badge-icon">
                                    <i class="bi bi-award"></i>
                                </div>
                                <span class="qualification-badge-title">Usui Reiki Grandmastership</span>
                            </div>

                            <div class="qualification-badge-card">
                                <div class="qualification-badge-icon">
                                    <i class="bi bi-award"></i>
                                </div>
                                <span class="qualification-badge-title">Karuna Reiki Grandmastership</span>
                            </div>

                            <div class="qualification-badge-card">
                                <div class="qualification-badge-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <span class="qualification-badge-title">EFT Training &ndash; Beginner &amp; Practitioner Levels</span>
                            </div>

                            <div class="qualification-badge-card">
                                <div class="qualification-badge-icon">
                                    <i class="bi bi-patch-check"></i>
                                </div>
                                <span class="qualification-badge-title">Internationally Certified Yoga Teacher</span>
                            </div>

                            <div class="qualification-badge-card">
                                <div class="qualification-badge-icon">
                                    <i class="bi bi-patch-check"></i>
                                </div>
                                <span class="qualification-badge-title">Certified Therapeutic Yoga Teacher</span>
                            </div>

                            <div class="qualification-badge-card">
                                <div class="qualification-badge-icon">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <span class="qualification-badge-title">Diploma in Yoga</span>
                            </div>

                        </div>

                        <p class="profile-story-text text-muted fst-italic">
                            &ldquo;I believe learning is a continuous journey, and I continue to deepen my understanding through practice, training and working with individuals.&rdquo;
                        </p>
                    </div>

                    <!-- ==============================================================
                         Section 6: Languages, Location & Collaborative Work
                         ============================================================== -->
                    <div class="profile-meta-dual-grid">
                        
                        <!-- Languages & Location -->
                        <div class="profile-meta-info-card">
                            <h4 class="profile-meta-card-title">
                                <i class="bi bi-geo-alt"></i>
                                <span>Languages &amp; Location</span>
                            </h4>
                            <p class="profile-meta-card-desc">
                                I am based in <strong>Hyderabad, India</strong>. I am comfortable communicating in <strong>Telugu</strong> and <strong>English</strong>, and can communicate in <strong>Hindi</strong> to some extent.
                            </p>
                            <p class="profile-meta-card-desc mt-2">
                                I conduct healing sessions, EFT sessions, coaching and yoga classes in Telugu and English. Being able to guide people in their mother tongue helps them express their concerns and participate more comfortably.
                            </p>
                        </div>

                        <!-- Collaborative Work -->
                        <div class="profile-meta-info-card">
                            <h4 class="profile-meta-card-title">
                                <i class="bi bi-people"></i>
                                <span>Collaborative Work</span>
                            </h4>
                            <p class="profile-meta-card-desc">
                                Along with <strong>Sreeparvathy</strong>, I have learned and developed experience in several healing modalities, and we conduct many healing activities collaboratively.
                            </p>
                            <p class="profile-meta-card-desc mt-2">
                                Our shared work also includes understanding clients' intentions and offering crystal product guidance through our crystal venture, <strong>&Acirc;me Crystals</strong>. I lead the yoga and therapeutic yoga sessions.
                            </p>
                        </div>

                    </div>

                    <!-- ==============================================================
                         Section 7: Your Journey Can Begin With a Conversation (Clarity Call CTA)
                         ============================================================== -->
                    <div class="profile-clarity-section mb-4" id="clarity-call">
                        <h2 class="profile-section-heading">
                            Your Journey Can Begin With a <em>Conversation</em>
                        </h2>
                        <p class="profile-clarity-desc">
                            You do not need to know which healing modality you need before reaching out. Whether you are experiencing emotional stress, seeking better work-life balance, looking for physical well-being or wanting to reconnect with yourself, we can begin with a conversation.
                        </p>
                        <p class="profile-clarity-desc">
                            Book a one-on-one <strong>Clarity Call</strong> with me. Share what you are experiencing, and together we can explore a personalised approach that aligns with your needs and goals.
                        </p>
                        <div class="profile-clarity-actions">
                            <?php
                                $btn_text  = 'BOOK YOUR CLARITY CALL';
                                $btn_url   = 'tel:' . preg_replace('/[^\d+]/', '', $phone_tel);
                                $btn_class = 'Btn-Profile-Primary';
                                $btn_attr  = 'title="Call ' . htmlspecialchars($phone_number) . '"';
                                include __DIR__ . '/common/button.php';
                            ?>
                            <?php
                                $btn_text  = 'Connect on WhatsApp';
                                $btn_url   = $whatsapp_url;
                                $btn_class = 'Btn-Profile-Secondary';
                                $btn_attr  = 'target="_blank" rel="noopener noreferrer" title="Chat with Sravanti on WhatsApp"';
                                include __DIR__ . '/common/button.php';
                            ?>
                        </div>
                    </div>

                    <!-- Compliance Disclaimer Note -->
                    <div class="profile-disclaimer-box">
                        <i class="bi bi-info-circle profile-disclaimer-icon" aria-hidden="true"></i>
                        <p class="profile-disclaimer-text">
                            <strong>Website Content Note:</strong> Healing and yoga practices are complementary well-being and personal-development services. They are not a substitute for diagnosis or treatment by qualified healthcare professionals. Exact qualification titles as printed on certificates are listed above.
                        </p>
                    </div>

                    <!-- ==============================================================
                         Section 8: Testimonial Scrolling Marquee Track
                         ============================================================== -->
                    <div class="profile-testimonials-stream">
                        <div class="profile-testimonials-header">
                            <div>
                                <h3 class="profile-section-heading mb-0">What Seekers <em>Share</em></h3>
                            </div>
                        </div>

                        <!-- Continuous Scrolling Marquee Track -->
                        <div class="profile-testimonials-track-wrapper">
                            <div class="profile-testimonials-marquee">
                                
                                <!-- Testimonial 1 -->
                                <article class="profile-testi-card">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Sravanti guided me through subconscious blockages that held my career and relationships back for years. The clarity, self-compassion, and confidence I gained are priceless.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Kavita Ramanathan</span>
                                        <span class="profile-testi-tag">Subconscious Reset</span>
                                    </div>
                                </article>

                                <!-- Testimonial 2 -->
                                <article class="profile-testi-card">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Her therapeutic yoga sessions completely changed my relationship with my body. Chronic lower back tension melted away, and I finally learned to breathe with ease.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Rajeshwari Patel</span>
                                        <span class="profile-testi-tag">Therapeutic Yoga</span>
                                    </div>
                                </article>

                                <!-- Testimonial 3 -->
                                <article class="profile-testi-card">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Working with Sravanti brought tremendous clarity when I was in a period of intense transition. Her coaching is intuitive, empowering, and deeply grounding.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Sunita Deshmukh</span>
                                        <span class="profile-testi-tag">Transformation</span>
                                    </div>
                                </article>

                                <!-- Testimonial 4 -->
                                <article class="profile-testi-card">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Every session with Sravanti is like hitting a soulful reset button. Her chakra healing dissolved heavy emotional fatigue and brought back my joyful spark.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Archana Venkat</span>
                                        <span class="profile-testi-tag">Energy Alignment</span>
                                    </div>
                                </article>

                                <!-- Testimonial 5 -->
                                <article class="profile-testi-card">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Sravanti creates an oasis of peace. Her blend of breathwork, meditation, and life coaching gave me real practical tools to stay centered under stress.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Sneha Kapoor</span>
                                        <span class="profile-testi-tag">Breath &amp; Mind</span>
                                    </div>
                                </article>

                                <!-- Testimonial 6 -->
                                <article class="profile-testi-card">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Sravanti holds space with profound warmth and wisdom. If you feel disconnected or out of balance, her guidance is an authentic blessing.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Preethi Sundaram</span>
                                        <span class="profile-testi-tag">Inner Sovereignty</span>
                                    </div>
                                </article>

                                <!-- DUPLICATE SET FOR SEAMLESS INFINITE LOOP -->
                                <article class="profile-testi-card" aria-hidden="true">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Sravanti guided me through subconscious blockages that held my career and relationships back for years. The clarity, self-compassion, and confidence I gained are priceless.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Kavita Ramanathan</span>
                                        <span class="profile-testi-tag">Subconscious Reset</span>
                                    </div>
                                </article>

                                <article class="profile-testi-card" aria-hidden="true">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Her therapeutic yoga sessions completely changed my relationship with my body. Chronic lower back tension melted away, and I finally learned to breathe with ease.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Rajeshwari Patel</span>
                                        <span class="profile-testi-tag">Therapeutic Yoga</span>
                                    </div>
                                </article>

                                <article class="profile-testi-card" aria-hidden="true">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Working with Sravanti brought tremendous clarity when I was in a period of intense transition. Her coaching is intuitive, empowering, and deeply grounding.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Sunita Deshmukh</span>
                                        <span class="profile-testi-tag">Transformation</span>
                                    </div>
                                </article>

                                <article class="profile-testi-card" aria-hidden="true">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Every session with Sravanti is like hitting a soulful reset button. Her chakra healing dissolved heavy emotional fatigue and brought back my joyful spark.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Archana Venkat</span>
                                        <span class="profile-testi-tag">Energy Alignment</span>
                                    </div>
                                </article>

                                <article class="profile-testi-card" aria-hidden="true">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Sravanti creates an oasis of peace. Her blend of breathwork, meditation, and life coaching gave me real practical tools to stay centered under stress.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Sneha Kapoor</span>
                                        <span class="profile-testi-tag">Breath &amp; Mind</span>
                                    </div>
                                </article>

                                <article class="profile-testi-card" aria-hidden="true">
                                    <div class="profile-testi-stars">★★★★★</div>
                                    <p class="profile-testi-quote">
                                        &ldquo;Sravanti holds space with profound warmth and wisdom. If you feel disconnected or out of balance, her guidance is an authentic blessing.&rdquo;
                                    </p>
                                    <div class="profile-testi-footer">
                                        <span class="profile-testi-name">Preethi Sundaram</span>
                                        <span class="profile-testi-tag">Inner Sovereignty</span>
                                    </div>
                                </article>

                            </div>
                        </div>

                    </div>

                </div>

                <!-- ==============================================================
                     2. RIGHT COLUMN: Sticky / Static Portrait Image Card & Quick Connect
                     ============================================================== -->
                <div class="col-12 col-lg-5 col-xl-5 profile-media-sticky-col">
                    <div class="profile-sticky-media-wrap">
                        
                        <!-- Portrait Card -->
                        <div class="profile-portrait-card">
                            <div class="profile-portrait-frame">
                                <img src="assets/images/profile/sravanti.jpg" 
                                     alt="Sravanti – Energy Healing Practitioner, Inner Transformation Coach & Therapeutic Yoga Teacher" 
                                     class="profile-portrait-img">
                            </div>
                        </div>

                        <!-- Sticky Quick Actions Card -->
                        <div class="profile-sticky-actions-card">
                            <h4 class="profile-sticky-contact-title mt-0">Sravanti</h4>
                            <p class="profile-sticky-contact-desc mb-2">
                                Energy Healing Practitioner &bull; Inner Transformation Coach &bull; Therapeutic Yoga Teacher
                            </p>

                            <!-- Profile Meta Details -->
                            <ul class="profile-sticky-meta-list">
                                <li class="profile-sticky-meta-item">
                                    <i class="bi bi-whatsapp"></i>
                                    <a href="<?= htmlspecialchars($whatsapp_url) ?>" target="_blank" rel="noopener noreferrer">
                                        <strong><?= htmlspecialchars($whatsapp_phone) ?></strong>
                                    </a>
                                </li>
                                <li class="profile-sticky-meta-item">
                                    <i class="bi bi-instagram"></i>
                                    <a href="https://www.instagram.com/sravantiheals/" target="_blank" rel="noopener noreferrer">
                                        @sravantiheals
                                    </a>
                                </li>
                                <li class="profile-sticky-meta-item">
                                    <i class="bi bi-globe"></i>
                                    <span>Online Sessions Worldwide</span>
                                </li>
                                <li class="profile-sticky-meta-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>In-person in Hyderabad by arrangement</span>
                                </li>
                                <li class="profile-sticky-meta-item">
                                    <i class="bi bi-translate"></i>
                                    <span>Telugu &bull; English &bull; Hindi</span>
                                </li>
                            </ul>

                            <div class="profile-sticky-btn-group profile-sticky-btn-row d-flex flex-row align-items-center gap-2 mt-3">
                                <?php
                                    $btn_text  = 'Book Clarity Call';
                                    $btn_url   = 'tel:' . preg_replace('/[^\d+]/', '', $phone_tel);
                                    $btn_class = 'Btn-Profile-Sticky-WA';
                                    $btn_attr  = 'title="Call ' . htmlspecialchars($phone_number) . '"';
                                    include __DIR__ . '/common/button.php';
                                ?>
                                <?php
                                    $btn_text  = 'Enquire Online';
                                    $btn_url   = 'contact';
                                    $btn_class = 'Btn-Profile-Sticky-Enquire';
                                    $btn_attr  = 'title="Enquire Online"';
                                    include __DIR__ . '/common/button.php';
                                ?>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php
include __DIR__ . '/common/footer.php';
?>
