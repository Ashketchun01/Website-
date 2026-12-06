<?php
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = BRAND_NAME . ' — Buy Analog, Digital & Chronograph Watches Online India';
$metaDesc  = 'Buy analog watches online India, waterproof digital watches, chronograph watches online & hybrid smartwatches from ₹1,499 to ₹12,999. 2-year warranty, free shipping & COD.';
$activeNav = 'home';

$products = getProducts();
$posts    = getBlogPosts();

require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Affordable Luxury Watches India &bull; ₹1,499 – ₹12,999</span>
      <h1>Master Every Second With <span>Analog Precision</span> &amp; Modern Utility.</h1>
      <p class="hero-lead">
        From boardroom-ready unisex minimalist watches and precision chronographs to 10 ATM waterproof digital watches—crafted for Indian students, young professionals, and thoughtful gift buyers.
      </p>
      <div class="hero-actions">
        <a href="collections.php" class="btn btn-gold">Explore Collections</a>
        <a href="landing.php" class="btn btn-outline">Claim 20% Off + Free Engraving</a>
      </div>
      <div class="hero-metrics">
        <div><strong>10,000+</strong><span>Wrists Across India</span></div>
        <div><strong>316L Steel</strong><span>Japanese Movements</span></div>
        <div><strong>4.9 / 5 ★</strong><span>Verified Buyer Rating</span></div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-showcase glass-card">
        <img
          src="assets/images/watch-analog.jpg"
          alt="Buy analog watches online India — KronoCraft Timepieces Aurelia Obsidian & Gold"
          loading="eager"
        >
        <div class="hero-float-badge">
          <div>
            <strong>Aurelia Minimalist 38mm &amp; PulseX Digital</strong>
            <span>Analog Classics &amp; Digital Sport — Starting ₹1,499</span>
          </div>
          <a href="landing.php" class="btn btn-gold btn-sm">Pre-Book</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trust Badges Strip -->
<section class="trust-strip" aria-label="Brand Guarantees">
  <div class="container trust-grid">
    <div class="trust-item">
      <div class="trust-icon" aria-hidden="true">&#9733;</div>
      <div><strong>2-Year Movement Warranty</strong><span>Pan-India service coverage</span></div>
    </div>
    <div class="trust-item">
      <div class="trust-icon" aria-hidden="true">&#9992;</div>
      <div><strong>Free Pan-India Shipping</strong><span>Express metro delivery in 2–4 days</span></div>
    </div>
    <div class="trust-item">
      <div class="trust-icon" aria-hidden="true">&#8634;</div>
      <div><strong>7-Day Easy Returns</strong><span>Hassle-free exchange or refund</span></div>
    </div>
    <div class="trust-item">
      <div class="trust-icon" aria-hidden="true">&#8377;</div>
      <div><strong>COD &amp; UPI on Delivery</strong><span>Inspect before you pay</span></div>
    </div>
  </div>
</section>

<!-- Featured Watch Categories -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Curated Horology</span>
      <h2>Featured Watch Categories</h2>
      <p>Whether you need daily wear office watches, a rugged monsoon companion, or one of the best gift watches in India, start with your signature category.</p>
    </div>

    <div class="category-grid">
      <a href="collections.php?category=Analog" class="category-card glass-card">
        <div>
          <span class="eyebrow">From ₹2,999</span>
          <h3>Analog Classics</h3>
          <p>Slim 316L steel dress &amp; unisex minimalist watches with Japanese quartz precision.</p>
        </div>
        <span class="cat-link">Shop Analog &rarr;</span>
      </a>

      <a href="collections.php?category=Digital" class="category-card glass-card">
        <div>
          <span class="eyebrow">From ₹1,499</span>
          <h3>Digital Sport</h3>
          <p>Shock-resistant 10 ATM waterproof digital watch models built for campus, gym &amp; travel.</p>
        </div>
        <span class="cat-link">Shop Digital &rarr;</span>
      </a>

      <a href="collections.php?category=Chronograph" class="category-card glass-card">
        <div>
          <span class="eyebrow">From ₹4,899</span>
          <h3>Precision Chronographs</h3>
          <p>Mecha-quartz stopwatch sub-dials and tachymeter bezels for crisp mechanical feel.</p>
        </div>
        <span class="cat-link">Shop Chronographs &rarr;</span>
      </a>

      <a href="collections.php?category=Smart%2FHybrid" class="category-card glass-card">
        <div>
          <span class="eyebrow">From ₹4,499</span>
          <h3>Hybrid Smartwatches</h3>
          <p>Classic analog hands paired with 14-day fitness tracking and discreet call alerts.</p>
        </div>
        <span class="cat-link">Shop Hybrid &rarr;</span>
      </a>
    </div>
  </div>
</section>

<!-- Interactive Watch Collection Showcase -->
<section class="section section-alt" id="collection-showcase">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">2026 Collection</span>
      <h2>Explore Our Timepieces</h2>
      <p>Filter by movement or style, inspect water resistance &amp; strap specs in Quick View, or lock in 20% off via our Launch Offer.</p>
    </div>

    <div class="filter-tabs" role="group" aria-label="Filter watches by category">
      <button type="button" class="filter-tab js-filter-tab active" data-filter="All">All</button>
      <button type="button" class="filter-tab js-filter-tab" data-filter="Analog">Analog</button>
      <button type="button" class="filter-tab js-filter-tab" data-filter="Digital">Digital</button>
      <button type="button" class="filter-tab js-filter-tab" data-filter="Chronograph">Chronograph</button>
      <button type="button" class="filter-tab js-filter-tab" data-filter="Automatic">Automatic</button>
      <button type="button" class="filter-tab js-filter-tab" data-filter="Smart/Hybrid">Smart/Hybrid</button>
    </div>

    <div class="product-grid">
      <?php foreach ($products as $p): ?>
        <article class="product-card glass-card js-product-card" data-category="<?= e($p['category']) ?>">
          <div class="product-img-wrap">
            <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['alt_text']) ?>" loading="lazy">
            <?php if (!empty($p['badge'])): ?>
              <span class="badge-pill"><?= e($p['badge']) ?></span>
            <?php endif; ?>
          </div>
          <div class="product-body">
            <span class="product-cat"><?= e($p['category']) ?></span>
            <h3><?= e($p['name']) ?></h3>
            <p class="product-desc"><?= e($p['short_desc']) ?></p>
            <ul class="product-specs">
              <li><strong>Water Resistance:</strong> <?= e($p['water_resistance']) ?></li>
              <li><strong>Strap:</strong> <?= e($p['strap_type']) ?></li>
              <li><strong>Movement:</strong> <?= e($p['movement']) ?></li>
            </ul>
            <div class="product-price-row">
              <span class="price-now"><?= formatINR((int)$p['price_inr']) ?></span>
              <span class="price-mrp"><?= formatINR((int)$p['mrp_inr']) ?></span>
            </div>
            <div class="product-actions">
              <button
                type="button"
                class="btn btn-outline btn-sm js-quick-view"
                data-name="<?= e($p['name']) ?>"
                data-category="<?= e($p['category']) ?>"
                data-price="<?= formatINR((int)$p['price_inr']) ?>"
                data-mrp="<?= formatINR((int)$p['mrp_inr']) ?>"
                data-badge="<?= e($p['badge'] ?? '') ?>"
                data-image="<?= e($p['image_url']) ?>"
                data-alt="<?= e($p['alt_text']) ?>"
                data-desc="<?= e($p['full_desc']) ?>"
                data-movement="<?= e($p['movement']) ?>"
                data-water="<?= e($p['water_resistance']) ?>"
                data-strap="<?= e($p['strap_type']) ?>"
                data-size="<?= e($p['case_diameter']) ?>"
              >Quick View</button>
              <a
                href="landing.php?category=<?= urlencode($p['category']) ?>&amp;model=<?= urlencode($p['name'] . ' (' . formatINR((int)$p['price_inr']) . ')') ?>#prebook"
                class="btn btn-gold btn-sm"
              >Pre-Book -20%</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p id="filterEmptyState" style="text-align:center; color:var(--text-muted); margin-top:24px;" hidden>No watches found in this category.</p>
  </div>
</section>

<!-- Customer Testimonials -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Trusted Across Indian Metros</span>
      <h2>What Our Collectors Say</h2>
      <p>Recognized among the top watch brands for students and professionals across Delhi NCR, Mumbai, Bengaluru, Pune, Hyderabad, and Jaipur.</p>
    </div>

    <div class="testimonial-grid">
      <div class="testimonial-card glass-card">
        <div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p>"The Aurelia Minimalist 38mm looks twice its price at client presentations. Easily one of the best watches under 5000 India—and the free caseback engraving made it feel bespoke."</p>
        <div class="reviewer"><strong>Vikramaditya Rao</strong><span>Management Consultant, Bengaluru</span></div>
      </div>

      <div class="testimonial-card glass-card">
        <div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p>"Wore my PulseX Tactical through Mumbai monsoon rains and morning swims. Best digital watches for men in this budget—zero fogging and super crisp backlight."</p>
        <div class="reviewer"><strong>Pranav Kulkarni</strong><span>MBA Student, Pune</span></div>
      </div>

      <div class="testimonial-card glass-card">
        <div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p>"Gifted the Sovereign Ivory Dress to my brother on his convocation. Arrived in Hyderabad in 3 days with UPI on Delivery and luxury obsidian packaging."</p>
        <div class="reviewer"><strong>Neha Agarwal</strong><span>Product Designer, Hyderabad</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Latest From Horology Journal -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Watch Buying Guide 2026</span>
      <h2>From the Horology Journal</h2>
      <p>Research specs, analog vs digital watch comparison insights, and care guides before you choose your timepiece.</p>
    </div>

    <div class="blog-grid">
      <?php foreach (array_slice($posts, 0, 2) as $post): ?>
        <article class="blog-card glass-card">
          <img src="<?= e($post['cover_image']) ?>" alt="<?= e($post['cover_alt']) ?>" loading="lazy">
          <div class="blog-card-body">
            <div class="blog-meta"><?= e($post['category']) ?> &bull; <?= e($post['read_time']) ?></div>
            <h3><a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>"><?= e($post['title']) ?></a></h3>
            <p><?= e($post['excerpt']) ?></p>
            <a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="cat-link" style="margin-top:auto;">Read Full Article &rarr;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$leadSource = 'homepage';
require __DIR__ . '/includes/lead_form.php';
require __DIR__ . '/includes/footer.php';
?>
