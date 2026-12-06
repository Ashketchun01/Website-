<?php
require_once __DIR__ . '/includes/helpers.php';

$slug  = trim((string)($_GET['slug'] ?? ''));
$posts = getBlogPosts();
$post  = $slug !== '' ? getBlogPostBySlug($slug) : ($posts[0] ?? null);

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Article Not Found | ' . BRAND_NAME;
    $metaDesc  = 'The requested horology article could not be found.';
} else {
    $pageTitle = $post['meta_title'] ?: ($post['title'] . ' | ' . BRAND_NAME);
    $metaDesc  = $post['meta_description'] ?: $post['excerpt'];
}
$activeNav = 'blog';

require __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top:46px;">
  <div class="container">
    <div class="article-wrap">
      <a href="blog.php" class="cat-link" style="display:inline-block; margin-bottom:18px;">&larr; Back to Horology Journal</a>

      <?php if (!$post): ?>
        <div class="glass-card" style="padding:36px; text-align:center;">
          <h1>Article Not Found</h1>
          <p style="color:var(--text-muted);">We couldn't locate that article. Explore our latest watch buying guides below.</p>
          <a href="blog.php" class="btn btn-gold">Browse All Articles</a>
        </div>
      <?php else: ?>
        <article>
          <div class="blog-meta">
            <?= e($post['category']) ?> &bull; <?= e($post['read_time']) ?> &bull; Published <?= e(date('F j, Y', strtotime($post['published_at']))) ?>
          </div>
          <h1 style="font-size:clamp(1.9rem, 3.6vw, 2.75rem); margin-bottom:12px;"><?= e($post['title']) ?></h1>
          <p style="color:var(--text-muted); font-size:0.92rem; margin:0;">By <strong><?= e($post['author']) ?></strong></p>

          <img
            src="<?= e($post['cover_image']) ?>"
            alt="<?= e($post['cover_alt']) ?>"
            class="article-hero-img"
            loading="eager"
          >

          <div class="article-content">
            <?= $post['content_html'] ?>
          </div>
        </article>

        <!-- Related Articles -->
        <div style="margin-top:44px; padding-top:28px; border-top:1px solid var(--border-subtle);">
          <h3 style="margin-bottom:16px;">Continue Reading</h3>
          <div style="display:grid; gap:12px;">
            <?php foreach ($posts as $other): if ($other['slug'] === $post['slug']) continue; ?>
              <a href="blog-post.php?slug=<?= urlencode($other['slug']) ?>" class="glass-card" style="padding:18px 22px; display:flex; justify-content:space-between; align-items:center; gap:16px;">
                <div>
                  <span class="eyebrow" style="margin-bottom:4px;"><?= e($other['category']) ?></span>
                  <div style="font-weight:600; font-family:var(--font-serif); font-size:1.12rem;"><?= e($other['title']) ?></div>
                </div>
                <span class="cat-link" style="white-space:nowrap;">Read &rarr;</span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
$leadSource = 'blog-post';
require __DIR__ . '/includes/lead_form.php';
require __DIR__ . '/includes/footer.php';
?>
