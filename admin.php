<?php
/**
 * KronoCraft Timepieces — Backend Admin Panel
 * Features:
 *   - Session-based login (credentials in config/db.php)
 *   - KPI Dashboard counts
 *   - Lead Generation table + CSV Export
 *   - Conversion / Pre-Order table + Pending/Confirmed status toggle
 *   - Quick view of Products, Blog Posts & Contact Messages
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$isLoggedIn = !empty($_SESSION['kc_admin_logged_in']);
$authError  = '';
$actionMsg  = '';

// --- Handle Logout ---
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION['kc_admin_logged_in'] = false;
    unset($_SESSION['kc_admin_logged_in']);
    header('Location: admin.php');
    exit;
}

// --- Handle Login POST ---
if (!$isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'login') {
    $user = trim((string)($_POST['username'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if (hash_equals(ADMIN_USERNAME, $user) && hash_equals(ADMIN_PASSWORD_PLAIN, $pass)) {
        session_regenerate_id(true);
        $_SESSION['kc_admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $authError = 'Invalid username or password.';
    }
}

$pdo = getDB();

// --- Authenticated Actions (CSV Export & Status Toggle) ---
if ($isLoggedIn && $pdo) {
    // 1. Export Leads as CSV
    if (isset($_GET['export']) && $_GET['export'] === 'leads_csv') {
        $stmt = $pdo->query('SELECT id, full_name, email, preferred_style, source_page, promo_code, created_at FROM leads ORDER BY created_at DESC');
        $rows = $stmt->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="kronocraft-leads-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        // UTF-8 BOM for Microsoft Excel compatibility
        fwrite($out, "\xEF\xBB\xBF");
        // Neutralise spreadsheet formulas (=, +, -, @) so a malicious sign-up name can't run when the CSV is opened in Excel.
        $safe = function ($v): string {
            $v = (string)$v;
            return ($v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v;
        };
        fputcsv($out, ['ID', 'Full Name', 'Email', 'Preferred Style', 'Source Page', 'Promo Code', 'Submitted At']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'], $safe($r['full_name']), $safe($r['email']), $safe($r['preferred_style']), $safe($r['source_page']), $r['promo_code'], $r['created_at']]);
        }
        fclose($out);
        exit;
    }

    // 2. Toggle Conversion Status (Pending <-> Confirmed)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'toggle_status') {
        if (verifyCsrf($_POST['csrf_token'] ?? '')) {
            $convId    = (int)($_POST['conversion_id'] ?? 0);
            $newStatus = ($_POST['new_status'] ?? '') === 'Confirmed' ? 'Confirmed' : 'Pending';
            if ($convId > 0) {
                $stmt = $pdo->prepare('UPDATE conversions SET status = ? WHERE id = ?');
                $stmt->execute([$newStatus, $convId]);
                $actionMsg = 'Booking #' . $convId . ' updated to ' . $newStatus . '.';
            }
        }
    }
}

// --- Fetch Dashboard Data ---
$leads       = [];
$conversions = [];
$messages    = [];
$products    = getProducts();
$posts       = getBlogPosts();
$confirmedCount = 0;

if ($isLoggedIn && $pdo) {
    try {
        $leads       = $pdo->query('SELECT * FROM leads ORDER BY created_at DESC')->fetchAll();
        $conversions = $pdo->query('SELECT * FROM conversions ORDER BY created_at DESC')->fetchAll();
        $messages    = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
        foreach ($conversions as $c) {
            if ($c['status'] === 'Confirmed') {
                $confirmedCount++;
            }
        }
    } catch (PDOException $e) {
        $actionMsg = 'Database query error: make sure database.sql has been imported.';
    }
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel | <?= e(BRAND_NAME) ?></title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='29' fill='%230B0D12' stroke='%23D4AF37' stroke-width='4'/%3E%3Ctext x='32' y='41' font-size='26' font-family='Georgia,serif' font-weight='700' text-anchor='middle' fill='%23D4AF37'%3EKC%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="landing-topbar">
    <div class="container landing-topbar-inner">
      <a href="index.php" class="brand-logo">
        <span class="brand-mark">KC</span>
        <span class="brand-text">
          <strong><?= e(BRAND_SHORT) ?></strong>
          <small>ADMIN CONSOLE</small>
        </span>
      </a>
      <div style="display:flex; gap:12px; align-items:center;">
        <a href="index.php" class="btn btn-outline btn-sm">View Store</a>
        <?php if ($isLoggedIn): ?>
          <a href="admin.php?action=logout" class="btn btn-gold btn-sm">Log Out</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="section" style="padding:46px 0 80px;">
    <div class="container">
      <?php if (!$isLoggedIn): ?>
        <div class="glass-card" style="max-width:440px; margin:40px auto; padding:34px; border-color:var(--border-gold);">
          <span class="eyebrow">Restricted Access</span>
          <h1 style="font-size:1.85rem; margin-bottom:8px;">Admin Sign In</h1>
          <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:22px;">Manage leads, pre-bookings, and catalog data for <?= e(BRAND_NAME) ?>.</p>

          <?php if ($authError): ?>
            <div class="alert alert-error" style="margin-bottom:16px;"><?= e($authError) ?></div>
          <?php endif; ?>

          <form class="kc-form" method="POST" action="admin.php">
            <input type="hidden" name="form_action" value="login">
            <div class="form-group">
              <label for="admin_user">Username</label>
              <input type="text" id="admin_user" name="username" required autocomplete="username">
            </div>
            <div class="form-group">
              <label for="admin_pass">Password</label>
              <input type="password" id="admin_pass" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-gold btn-block">Sign In to Dashboard</button>
          </form>
        </div>

      <?php else: ?>
        <?php if (!$pdo): ?>
          <div class="alert alert-error" style="margin-bottom:24px;">
            <strong>Database Not Connected:</strong> Update <code>config/db.php</code> with your InfinityFree MySQL Hostname, Database Name, Username, and Password, then import <code>database.sql</code> in phpMyAdmin.
            <?php if (!empty($GLOBALS['KC_DB_ERROR'])): ?>
              <br><small style="opacity:0.9;"><strong>Diagnostic Detail:</strong> <?= e((string)$GLOBALS['KC_DB_ERROR']) ?></small>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if (ADMIN_PASSWORD_PLAIN === 'KronoAdmin@2026'): ?>
          <div class="alert alert-error" style="margin-bottom:24px;">
            <strong>Security warning:</strong> you are still using the default admin password. Change <code>ADMIN_PASSWORD_PLAIN</code> in <code>config/db.php</code> before sharing the site.
          </div>
        <?php endif; ?>

        <?php if ($actionMsg): ?>
          <div class="alert alert-success" style="margin-bottom:24px;"><?= e($actionMsg) ?></div>
        <?php endif; ?>

        <!-- KPI Stats -->
        <div class="admin-stats-grid">
          <div class="stat-card glass-card">
            <span>Total Leads</span>
            <strong><?= count($leads) ?></strong>
          </div>
          <div class="stat-card glass-card">
            <span>Pre-Bookings (Conversions)</span>
            <strong><?= count($conversions) ?></strong>
          </div>
          <div class="stat-card glass-card">
            <span>Confirmed Orders</span>
            <strong><?= $confirmedCount ?> / <?= count($conversions) ?></strong>
          </div>
          <div class="stat-card glass-card">
            <span>Catalog &amp; Blog</span>
            <strong><?= count($products) ?> / <?= count($posts) ?></strong>
          </div>
        </div>

        <!-- 1. Conversion / Pre-Order Submissions -->
        <section class="glass-card" style="padding:24px; margin-bottom:28px;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
            <div>
              <span class="eyebrow" style="margin-bottom:4px;">Landing Page Orders</span>
              <h2 style="font-size:1.45rem; margin:0;">Conversion &amp; Pre-Book Submissions</h2>
            </div>
          </div>
          <div class="table-wrap">
            <table class="kc-table">
              <thead>
                <tr>
                  <th>Ref ID</th>
                  <th>Customer</th>
                  <th>Phone / Email</th>
                  <th>Model &amp; Category</th>
                  <th>Strap / Engraving</th>
                  <th>City / Payment</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($conversions)): ?>
                  <tr><td colspan="8" style="text-align:center; color:var(--text-muted);">No pre-bookings recorded yet.</td></tr>
                <?php else: ?>
                  <?php foreach ($conversions as $c):
                    $nextStatus = $c['status'] === 'Confirmed' ? 'Pending' : 'Confirmed';
                  ?>
                    <tr>
                      <td><strong><?= e($c['booking_ref']) ?></strong><br><small style="color:var(--text-muted);"><?= e($c['created_at']) ?></small></td>
                      <td><?= e($c['full_name']) ?></td>
                      <td><?= e($c['phone']) ?><br><small style="color:var(--text-muted);"><?= e($c['email']) ?></small></td>
                      <td><strong><?= e($c['watch_model']) ?></strong><br><small style="color:var(--gold);"><?= e($c['watch_category']) ?></small></td>
                      <td><?= e($c['strap_engraving']) ?></td>
                      <td><?= e($c['city_pincode']) ?><br><small style="color:var(--text-muted);"><?= e($c['payment_preference']) ?></small></td>
                      <td>
                        <span class="status-pill <?= $c['status'] === 'Confirmed' ? 'status-confirmed' : 'status-pending' ?>">
                          <?= e($c['status']) ?>
                        </span>
                      </td>
                      <td>
                        <form method="POST" action="admin.php" style="margin:0;">
                          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                          <input type="hidden" name="form_action" value="toggle_status">
                          <input type="hidden" name="conversion_id" value="<?= (int)$c['id'] ?>">
                          <input type="hidden" name="new_status" value="<?= e($nextStatus) ?>">
                          <button type="submit" class="btn btn-outline btn-sm">Mark <?= e($nextStatus) ?></button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- 2. Lead Generation Submissions + CSV Export -->
        <section class="glass-card" style="padding:24px; margin-bottom:28px;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
            <div>
              <span class="eyebrow" style="margin-bottom:4px;">Guide &amp; Promo Signups</span>
              <h2 style="font-size:1.45rem; margin:0;">Lead Generation Submissions</h2>
            </div>
            <?php if ($pdo): ?>
              <a href="admin.php?export=leads_csv" class="btn btn-gold btn-sm">Export Leads CSV</a>
            <?php endif; ?>
          </div>
          <div class="table-wrap">
            <table class="kc-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Preferred Style</th>
                  <th>Source</th>
                  <th>Promo Code</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($leads)): ?>
                  <tr><td colspan="7" style="text-align:center; color:var(--text-muted);">No leads captured yet.</td></tr>
                <?php else: ?>
                  <?php foreach ($leads as $l): ?>
                    <tr>
                      <td><?= (int)$l['id'] ?></td>
                      <td><strong><?= e($l['full_name']) ?></strong></td>
                      <td><?= e($l['email']) ?></td>
                      <td><?= e($l['preferred_style']) ?></td>
                      <td><?= e($l['source_page']) ?></td>
                      <td><span style="color:var(--gold-light); font-weight:700;"><?= e($l['promo_code']) ?></span></td>
                      <td><?= e($l['created_at']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- 3. Quick View: Products & Blog Posts -->
        <div class="blog-grid" style="margin-bottom:28px;">
          <section class="glass-card" style="padding:24px;">
            <span class="eyebrow">Inventory Snapshot</span>
            <h2 style="font-size:1.35rem; margin-bottom:14px;">Products (<?= count($products) ?>)</h2>
            <div class="table-wrap">
              <table class="kc-table">
                <thead><tr><th>SKU</th><th>Watch</th><th>Category</th><th>Price</th></tr></thead>
                <tbody>
                  <?php foreach ($products as $p): ?>
                    <tr>
                      <td><?= e($p['sku']) ?></td>
                      <td><?= e($p['name']) ?></td>
                      <td><?= e($p['category']) ?></td>
                      <td><strong><?= formatINR((int)$p['price_inr']) ?></strong></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>

          <section class="glass-card" style="padding:24px;">
            <span class="eyebrow">Content &amp; Inquiries</span>
            <h2 style="font-size:1.35rem; margin-bottom:14px;">SEO Blog Posts (<?= count($posts) ?>)</h2>
            <div class="table-wrap" style="margin-bottom:24px;">
              <table class="kc-table">
                <thead><tr><th>Title</th><th>Published</th><th>Link</th></tr></thead>
                <tbody>
                  <?php foreach ($posts as $post): ?>
                    <tr>
                      <td><?= e($post['title']) ?></td>
                      <td><?= e($post['published_at']) ?></td>
                      <td><a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="cat-link" target="_blank">View &rarr;</a></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <h3 style="font-size:1.15rem; margin-bottom:10px;">Recent Contact Messages (<?= count($messages) ?>)</h3>
            <div class="table-wrap">
              <table class="kc-table">
                <thead><tr><th>Sender</th><th>Subject</th><th>Date</th></tr></thead>
                <tbody>
                  <?php if (empty($messages)): ?>
                    <tr><td colspan="3" style="color:var(--text-muted);">No contact messages yet.</td></tr>
                  <?php else: ?>
                    <?php foreach (array_slice($messages, 0, 5) as $m): ?>
                      <tr>
                        <td><?= e($m['full_name']) ?><br><small style="color:var(--text-muted);"><?= e($m['email']) ?></small></td>
                        <td><strong><?= e($m['subject']) ?></strong><br><small style="color:var(--text-muted);"><?= e((function_exists('mb_substr') ? mb_substr($m['message'], 0, 90) : substr($m['message'], 0, 90))) ?></small></td>
                        <td><?= e($m['created_at']) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
