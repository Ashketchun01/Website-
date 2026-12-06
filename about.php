<?php
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Our Story & Craftsmanship | ' . BRAND_NAME;
$metaDesc  = 'Discover the craftsmanship behind ' . BRAND_NAME . ' — affordable luxury watches in India engineered with 316L steel, Japanese quartz & automatic movements.';
$activeNav = 'about';

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">Brand Story &amp; Horology</span>
    <h1>Built for Indian Ambition, Engineered Without Markup.</h1>
    <p><?= e(BRAND_NAME) ?> was founded in New Delhi with a direct mission: bring authentic 316L stainless steel cases, reliable Japanese movements, and modern horology design to students and young professionals between ₹1,499 and ₹12,999.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="hero-grid" style="align-items:center;">
      <div>
        <span class="eyebrow">Why We Exist</span>
        <h2 style="font-size:2rem; margin-bottom:14px;">Bridging Everyday Utility &amp; Personal Style</h2>
        <p style="color:var(--text-muted);">
          For years, Indian watch buyers faced an unfair choice: buy overpriced foreign designer watches with cheap alloy cases, or settle for uninspired utility models. We eliminated retail middlemen and invested directly into components that last—sapphire-coated crystals, full-grain calfskin straps, and precision-tested Miyota, Seiko, and high-contrast digital modules.
        </p>
        <p style="color:var(--text-muted);">
          Today, our watches are worn in campus auditoriums in Pune, tech parks in Bengaluru and Hyderabad, corporate boardrooms in Delhi NCR and Mumbai, and festive celebrations in Jaipur.
        </p>
        <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
          <a href="collections.php" class="btn btn-gold">View Timepieces</a>
          <a href="blog.php" class="btn btn-outline">Read Watch Buying Guide 2026</a>
        </div>
      </div>
      <div class="glass-card" style="padding:14px; border-color:var(--border-gold);">
        <img
          src="assets/images/watch-chrono.jpg"
          alt="Difference between quartz and automatic watches — KronoCraft movement craftsmanship"
          style="border-radius:10px; width:100%; height:380px; object-fit:cover;"
          loading="lazy"
        >
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Four Pillars of Craft</span>
      <h2>What Goes Into Every <?= e(BRAND_SHORT) ?> Watch</h2>
    </div>
    <div class="category-grid">
      <div class="category-card glass-card">
        <h3>316L Surgical Steel</h3>
        <p>Zero brass or zinc-alloy plating. Sweat-resistant, hypoallergenic cases built for Indian summers and monsoons.</p>
      </div>
      <div class="category-card glass-card">
        <h3>Japanese Calibres</h3>
        <p>Seiko NH38/VK63 &amp; Miyota quartz/automatic movements pressure-tested and regulated before dispatch.</p>
      </div>
      <div class="category-card glass-card">
        <h3>Quick-Release Straps</h3>
        <p>Switch from Italian leather to brushed steel mesh or fluoroelastomer sport straps in 10 seconds with no tools.</p>
      </div>
      <div class="category-card glass-card">
        <h3>Honest Warranty</h3>
        <p>Every order includes a 2-year movement warranty, 7-day easy returns, and COD or UPI on Delivery.</p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
