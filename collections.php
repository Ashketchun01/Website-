<?php
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Watch Collections — Analog, Digital, Chronograph & Hybrid | ' . BRAND_NAME;
$metaDesc  = 'Browse all KronoCraft watches from ₹1,499 to ₹12,999. Buy analog watches online India, chronograph watches online, waterproof digital watches & automatic timepieces.';
$activeNav = 'collections';

$products = getProducts();

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">Complete 2026 Catalog</span>
    <h1>KronoCraft Watch Collections</h1>
    <p>Every timepiece is crafted with 316L stainless steel, verified water resistance, and Japanese or precision digital movements—backed by a 2-year warranty and COD across India.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-tabs" role="group" aria-label="Filter watch collections">
      <button type="button" class="filter-tab js-filter-tab active" data-filter="All">All (<?= count($products) ?>)</button>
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
            <span class="product-cat"><?= e($p['category']) ?> &bull; <?= e($p['case_diameter']) ?></span>
            <h3><?= e($p['name']) ?></h3>
            <p class="product-desc"><?= e($p['short_desc']) ?></p>
            <ul class="product-specs">
              <li><strong>Water Resistance:</strong> <?= e($p['water_resistance']) ?></li>
              <li><strong>Strap Type:</strong> <?= e($p['strap_type']) ?></li>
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
    <p id="filterEmptyState" style="text-align:center; color:var(--text-muted); margin-top:24px;" hidden>No watches match this category.</p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
