<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Logistics services you can rely on';
require_once __DIR__ . '/includes/layout_public_header.php';
?>

<section class="gel-hero" aria-label="Hero">
    <div class="gel-hero-bg">
        <div class="gel-volumetric gel-v1"></div>
        <div class="gel-volumetric gel-v2"></div>
        <div class="gel-volumetric gel-v3"></div>
        <div class="gel-smoke"></div>
    </div>
    <svg class="gel-neon-trails" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <defs>
            <linearGradient id="trailOrange" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#ff6b1a" stop-opacity="0"/>
                <stop offset="50%" stop-color="#ff8c42" stop-opacity="1"/>
                <stop offset="100%" stop-color="#ff6b1a" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="trailBlue" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#00d4ff" stop-opacity="0"/>
                <stop offset="50%" stop-color="#4da6ff" stop-opacity="1"/>
                <stop offset="100%" stop-color="#00d4ff" stop-opacity="0"/>
            </linearGradient>
            <filter id="glow">
                <feGaussianBlur stdDeviation="4" result="blur"/>
                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
        </defs>
        <path class="gel-stream gel-stream-o" d="M80,420 Q400,200 720,280 T1180,180" fill="none" stroke="url(#trailOrange)" stroke-width="3" filter="url(#glow)"/>
        <path class="gel-stream gel-stream-b" d="M40,380 Q380,480 640,320 T1120,240" fill="none" stroke="url(#trailBlue)" stroke-width="2.5" filter="url(#glow)"/>
        <path class="gel-stream gel-stream-o2" d="M120,460 Q520,300 900,360 T1160,280" fill="none" stroke="url(#trailOrange)" stroke-width="2" opacity="0.7" filter="url(#glow)"/>
    </svg>
    <div class="gel-hero-stage">
        <div class="gel-truck-scene">
            <div class="gel-truck-pivot">
                <div class="gel-hero-feature-img">
                    <img src="assets/images/Stack of cardboard shipping boxes.png" alt="Shipping boxes" class="gel-hero-boxes">
                </div>
                <div class="gel-truck-3d" aria-hidden="true">
                    <?php
                    $heroTruck = __DIR__ . '/assets/images/truck-hero.jpg';
                    $heroTruckWeb = 'assets/images/truck-hero.jpg';
                    $useHeroPhoto = is_file($heroTruck);
                    ?>
                    <div class="gel-truck-body<?= $useHeroPhoto ? ' gel-truck-body--photo' : '' ?>"<?= $useHeroPhoto ? ' style="--truck-img:url(' . gel_h($heroTruckWeb) . ')"' : '' ?>>
                        <div class="gel-truck-cab"></div>
                        <div class="gel-truck-trailer"></div>
                        <div class="gel-truck-gloss"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gel-hero-copy">
            <p class="gel-hero-eyebrow glass-pill">Since 2015 · 10,000+ journeys · 95% satisfaction</p>
            <h1 class="gel-hero-title">
                <span class="gel-title-line">GLOBE</span>
                <span class="gel-title-line gel-title-accent">EXPRESS</span>
            </h1>
            <p class="gel-hero-sub">Full truck load · Canter · Container · Trailer — premium logistics with real-time precision.</p>
            <div class="gel-hero-actions">
                <a class="gel-btn gel-btn-primary glass-btn" href="tel:<?= preg_replace('/\s+/', '', CONTACT_PHONE_PRIMARY) ?>">Book now</a>
                <a class="gel-btn glass-btn" href="blog.php">Insights</a>
            </div>
        </div>
        <aside class="gel-hero-float glass-panel">
            <h3>Network pulse</h3>
            <ul class="gel-stats">
                <li><span class="gel-stat-val">PAN India</span><span class="gel-stat-lbl">Coverage</span></li>
                <li><span class="gel-stat-val">24/7</span><span class="gel-stat-lbl">Operations</span></li>
                <li><span class="gel-stat-val">Lucknow</span><span class="gel-stat-lbl">HQ Transport Nagar</span></li>
            </ul>
        </aside>
    </div>
</section>

<section class="gel-section gel-about" id="about">
    <div class="gel-section-inner">
        <div class="gel-about-grid">
            <div class="gel-about-text">
                <h2>About <?= gel_h(SITE_NAME) ?></h2>
                <p class="gel-lead">
                    Established in <strong>2015</strong>, Globe Express Logistics has facilitated over <strong>10,000</strong> successful experiences
                    with a user satisfaction rate of <strong>95%</strong>. 
                </p>
                <p>
                    With a dedicated team managing numerous shifts and covering countless locations, we ensure seamless logistics solutions. 
                    Our expertise spans across various cities, ensuring reliability and efficiency in every move.
                </p>
                <div class="gel-about-features">
                    <div class="gel-feat-item">
                        <span class="gel-feat-icon">✓</span>
                        <span>PAN India Coverage</span>
                    </div>
                    <div class="gel-feat-item">
                        <span class="gel-feat-icon">✓</span>
                        <span>24/7 Operational Support</span>
                    </div>
                    <div class="gel-feat-item">
                        <span class="gel-feat-icon">✓</span>
                        <span>Real-time Tracking</span>
                    </div>
                    <div class="gel-feat-item">
                        <span class="gel-feat-icon">✓</span>
                        <span>Safe & Secure Handling</span>
                    </div>
                </div>
            </div>
            <div class="gel-about-visual">
                <div class="glass-panel gel-experience-badge">
                    <span class="gel-exp-years">19+</span>
                    <span class="gel-exp-text">Years of Excellence</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gel-section gel-why-us">
    <div class="gel-section-inner">
        <h2 class="gel-text-center">Why Choose Us</h2>
        <p class="gel-lead gel-text-center">Delivering excellence through precision and commitment.</p>
        
        <div class="gel-grid gel-why-grid">
            <div class="gel-why-card glass-panel">
                <div class="gel-why-icon">🚚</div>
                <h3>Expert Handling</h3>
                <p>Our team is trained to handle various cargo types with the utmost care and professionalism.</p>
            </div>
            <div class="gel-why-card glass-panel">
                <div class="gel-why-icon">⏱️</div>
                <h3>On-Time Delivery</h3>
                <p>We value your time. Our logistics network is optimized for the fastest and safest routes.</p>
            </div>
            <div class="gel-why-card glass-panel">
                <div class="gel-why-icon">🛡️</div>
                <h3>Reliability</h3>
                <p>Since 2005, thousands of businesses have trusted us for their critical logistics needs.</p>
            </div>
            <div class="gel-why-card glass-panel">
                <div class="gel-why-icon">💬</div>
                <h3>Transparent Communication</h3>
                <p>Clear milestones and real-time updates so you're always in the loop.</p>
            </div>
        </div>
    </div>
</section>

<section class="gel-section gel-showcase">
    <div class="gel-section-inner">
        <h2 class="gel-text-center">Our Fleet in Action</h2>
        <p class="gel-lead gel-text-center">Experience the future of logistics with our premium transport solutions.</p>
        
        <div class="gel-showcase-grid">
            <div class="gel-showcase-item glass-panel">
                <div class="gel-showcase-img-wrap">
                    <img src="assets/images/Sleek trailer under ambient lighting.png" alt="Sleek trailer" class="gel-showcase-img">
                </div>
                <div class="gel-showcase-content">
                    <h3>Premium Transport</h3>
                    <p>Sleek trailers equipped for high-value cargo.</p>
                </div>
            </div>
            <div class="gel-showcase-item glass-panel">
                <div class="gel-showcase-img-wrap">
                    <img src="assets/images/Futuristic delivery truck with cargo__endoftext__.png" alt="Futuristic truck" class="gel-showcase-img">
                </div>
                <div class="gel-showcase-content">
                    <h3>Modern Fleet</h3>
                    <p>Next-generation delivery vehicles for maximum efficiency.</p>
                </div>
            </div>
            <div class="gel-showcase-item glass-panel">
                <div class="gel-showcase-img-wrap">
                    <img src="assets/images/Fast and reliable adventure transport.png" alt="Adventure transport" class="gel-showcase-img">
                </div>
                <div class="gel-showcase-content">
                    <h3>Global Reach</h3>
                    <p>Reliable logistics across any terrain and distance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gel-section gel-services" id="services">
    <div class="gel-section-inner">
        <h2>What we offer</h2>
        <div class="gel-grid">
            <article class="gel-card glass-panel">
                <div class="gel-card-img-wrap">
                    <img src="assets/images/Screenshot 2026-04-11 183402.png" alt="Freight forwarding" class="gel-card-img">
                </div>
                <h3>Freight forwarding</h3>
                <p>End-to-end coordination for domestic and regional cargo with clear communication at every milestone.</p>
            </article>
            <article class="gel-card glass-panel">
                <div class="gel-card-img-wrap">
                    <img src="assets/images/Screenshot 2026-04-11 183410.png" alt="Full truck load" class="gel-card-img">
                </div>
                <h3>Full truck load</h3>
                <p>Canter, container, and trailer capacity tailored to your volume and timeline.</p>
            </article>
            <article class="gel-card glass-panel">
                <div class="gel-card-img-wrap">
                    <img src="assets/images/Screenshot 2026-04-11 183417.png" alt="Warehousing & distribution" class="gel-card-img">
                </div>
                <h3>Warehousing &amp; distribution</h3>
                <p>Structured storage and dispatch so your supply chain stays predictable.</p>
            </article>
            <article class="gel-card glass-panel">
                <div class="gel-card-img-wrap">
                    <img src="assets/images/Screenshot 2026-04-11 183426.png" alt="Customs & documentation" class="gel-card-img">
                </div>
                <h3>Customs &amp; documentation</h3>
                <p>Guidance through paperwork and compliance where your lanes require it.</p>
            </article>
        </div>
    </div>
</section>

<section class="gel-section gel-contact-reviews" id="contact-details">
    <div class="gel-section-inner">
        <div class="gel-grid gel-contact-grid">
            <div class="gel-contact-form-col">
                <h2>Send us a query</h2>
                <p class="gel-muted">Have a question? We're here to help. Fill out the form below.</p>
                <form action="query_submit.php" method="POST" class="gel-form glass-panel">
                    <input type="hidden" name="csrf_token" value="<?= gel_csrf_token() ?>">
                    <div class="gel-form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" required placeholder="">
                    </div>
                    <div class="gel-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="">
                    </div>
                    <div class="gel-form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="">
                    </div>
                    <div class="gel-form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Inquiry">
                    </div>
                    <div class="gel-form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tell us about your logistics needs..."></textarea>
                    </div>
                    <button type="submit" class="gel-btn gel-btn-primary">Submit Query</button>
                </form>
            </div>
            <div class="gel-reviews-col">
                <h2>Customer Reviews</h2>
                <p class="gel-muted">What people say about our services.</p>
                <div class="gel-reviews-list">
                    <?php
                    try {
                        $db = gel_db();
                        $stmt = $db->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC LIMIT 3");
                        $reviews = $stmt->fetchAll();
                        foreach ($reviews as $review):
                    ?>
                        <article class="gel-review-card glass-panel">
                            <div class="gel-review-stars">
                                <?= str_repeat('★', (int) $review['rating']) ?><?= str_repeat('☆', 5 - (int) $review['rating']) ?>
                            </div>
                            <p class="gel-review-body">"<?= gel_h($review['body']) ?>"</p>
                            <footer class="gel-review-meta">
                                <strong><?= gel_h($review['author_name']) ?></strong>
                                <time><?= date('M d, Y', strtotime($review['created_at'])) ?></time>
                            </footer>
                        </article>
                    <?php 
                        endforeach;
                    } catch (Exception $e) {
                        echo '<p class="gel-error">Could not load reviews at this time.</p>';
                    }
                    ?>
                </div>

                <div class="gel-post-review-box glass-panel">
                    <h3>Share your experience</h3>
                    <form action="review_submit.php" method="POST" class="gel-mini-form">
                        <input type="hidden" name="csrf_token" value="<?= gel_csrf_token() ?>">
                        <div class="gel-form-group">
                            <input type="text" name="author_name" required placeholder="Your Name" class="gel-input-sm">
                        </div>
                        <div class="gel-form-group">
                            <div class="gel-star-rating">
                                <input type="radio" id="star5" name="rating" value="5" checked><label for="star5">★</label>
                                <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                                <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                                <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                                <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                            </div>
                        </div>
                        <div class="gel-form-group">
                            <textarea name="body" rows="3" required placeholder="Write your review here..." class="gel-input-sm"></textarea>
                        </div>
                        <button type="submit" class="gel-btn gel-btn-primary gel-btn-sm">Post Review</button>
                    </form>
                </div>

                <div class="gel-sulekha-badge glass-pill">
                    <span>95% Satisfaction on Sulekha</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gel-section gel-cta-band">
    <div class="gel-section-inner gel-cta-inner glass-panel">
        <div>
            <h2>LOGISTICS SERVICES YOU CAN RELY ON</h2>
            <p>Your trusted partner for efficient movement—safely, on time, wherever you need.</p>
        </div>
        <a class="gel-btn gel-btn-primary" href="mailto:<?= gel_h(CONTACT_EMAIL) ?>">Get a quote</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/layout_public_footer.php'; ?>
