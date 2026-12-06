<?php
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Horology Journal & Watch Buying Guide 2026 | ' . BRAND_NAME;
$metaDesc  = 'Read our 2026 watch buying guide: analog vs digital watch comparison, best watches under 5000 India, leather strap care, and quartz vs automatic movements.';
$activeNav = 'blog';

$posts = getBlogPosts();

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">Horology Journal &bull; SEO Buying Guides</span>
    <h1>Watch Buying Guide 2026 &amp; Style Insights</h1>
    <p>Deep-dive comparisons, movement explainers, and practical styling guides written for Indian watch enthusiasts, students, and young professionals.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="blog-grid">
      <?php foreach ($posts as $post): ?>
        <article class="blog-card glass-card">
          <img src="<?= e($post['cover_image']) ?>" alt="<?= e($post['cover_alt']) ?>" loading="lazy">
          <div class="blog-card-body">
            <div class="blog-meta">
              <?= e($post['category']) ?> &bull; <?= e($post['read_time']) ?> &bull; <?= e(date('M j, Y', strtotime($post['published_at']))) ?>
            </div>
            <h2><a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>"><?= e($post['title']) ?></a></h2>
            <p><?= e($post['excerpt']) ?></p>
            <div style="margin-top:auto; display:flex; justify-content:space-between; align-items:center; gap:12px;">
              <span style="font-size:0.8rem; color:var(--text-muted);">By <?= e($post['author']) ?></span>
              <a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="btn btn-outline btn-sm">Read Article &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$leadSource = 'blog';
require __DIR__ . '/includes/lead_form.php';
require __DIR__ . '/includes/footer.php';
?>
