<?php
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Contact & Warranty Concierge | ' . BRAND_NAME;
$metaDesc  = 'Contact ' . BRAND_NAME . ' for watch styling advice, bulk corporate gifting, warranty claims, or COD order support across India.';
$activeNav = 'contact';

$flash = $_SESSION['kc_contact_flash'] ?? null;
unset($_SESSION['kc_contact_flash']);

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">Concierge &amp; Support</span>
    <h1>Get in Touch With <?= e(BRAND_SHORT) ?></h1>
    <p>Questions about wrist sizing, custom engraving, corporate gifting, or warranty servicing? Send us a message below—every inquiry is logged directly with our Delhi NCR concierge desk.</p>
  </div>
</section>

<section class="section" id="contact-form">
  <div class="container">
    <div class="lead-box glass-card">
      <div>
        <span class="eyebrow">Direct Concierge Details</span>
        <h2>We're Here Monday – Saturday</h2>
        <p style="color:var(--text-muted);">Whether you are comparing analog vs. hybrid models or arranging engraved gift sets for a wedding or campus batch, our horology advisors reply within 1 business day.</p>
        <ul class="lead-perks" style="margin-top:22px;">
          <li><strong>Design Studio:</strong> <?= e(BRAND_LOCATION) ?></li>
          <li><strong>Concierge Phone:</strong> <?= e(BRAND_PHONE) ?> (10:00 AM – 7:00 PM IST)</li>
          <li><strong>Support Email:</strong> <?= e(BRAND_EMAIL) ?></li>
          <li><strong>Pan-India Dispatch Hubs:</strong> Delhi NCR, Mumbai &amp; Bengaluru</li>
        </ul>
      </div>

      <div>
        <form class="kc-form js-contact-form" action="api/submit_contact.php" method="POST" novalidate>
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

          <div class="form-row-2">
            <div class="form-group">
              <label for="c_name">Full Name *</label>
              <input type="text" id="c_name" name="full_name" placeholder="Your full name" required maxlength="120">
            </div>
            <div class="form-group">
              <label for="c_phone">Phone (Optional)</label>
              <input type="tel" id="c_phone" name="phone" placeholder="10-digit mobile" maxlength="20">
            </div>
          </div>

          <div class="form-group">
            <label for="c_email">Email Address *</label>
            <input type="email" id="c_email" name="email" placeholder="you@example.in" required maxlength="160">
          </div>

          <div class="form-group">
            <label for="c_subject">Subject *</label>
            <input type="text" id="c_subject" name="subject" placeholder="Sizing help / Corporate gifting / Order inquiry" required maxlength="160">
          </div>

          <div class="form-group">
            <label for="c_message">Message *</label>
            <textarea id="c_message" name="message" rows="4" placeholder="Tell us how we can help..." required maxlength="2500"></textarea>
          </div>

          <button type="submit" class="btn btn-gold btn-block">Send Message</button>
          <div class="form-feedback" aria-live="polite">
            <?php if ($flash): ?>
              <div class="alert <?= !empty($flash['success']) ? 'alert-success' : 'alert-error' ?>">
                <?= e($flash['message'] ?? '') ?>
              </div>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
