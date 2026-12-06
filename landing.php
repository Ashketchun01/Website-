<?php
/**
 * Dedicated Marketing Landing Page (Standalone, Distraction-Free)
 * Campaign: "Launch Offer: Flat 20% Off + Free Custom Caseback Engraving on Your First Watch"
 */

require_once __DIR__ . '/includes/helpers.php';

$products = getProducts();
$preCategory = trim((string)($_GET['category'] ?? ''));
$preModel    = trim((string)($_GET['model'] ?? ''));

$flash = $_SESSION['kc_conversion_flash'] ?? null;
unset($_SESSION['kc_conversion_flash']);
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Launch Offer: Flat 20% Off + Free Caseback Engraving | <?= e(BRAND_NAME) ?></title>
  <meta name="description" content="Claim Flat 20% Off + Free Custom Caseback Engraving on your first KronoCraft Analog, Digital, Chronograph, Automatic, or Hybrid watch. COD &amp; UPI on Delivery across India.">
  <meta name="theme-color" content="#0B0D12">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='29' fill='%230B0D12' stroke='%23D4AF37' stroke-width='4'/%3E%3Ctext x='32' y='41' font-size='26' font-family='Georgia,serif' font-weight='700' text-anchor='middle' fill='%23D4AF37'%3EKC%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Minimal Distraction-Free Top Bar -->
  <header class="landing-topbar">
    <div class="container landing-topbar-inner">
      <a href="index.php" class="brand-logo">
        <span class="brand-mark">KC</span>
        <span class="brand-text">
          <strong><?= e(BRAND_SHORT) ?></strong>
          <small>LAUNCH EXCLUSIVE</small>
        </span>
      </a>
      <a href="index.php" class="nav-link" style="font-size:0.85rem;">&larr; Back to Main Store</a>
    </div>
  </header>

  <!-- Campaign Hero + Embedded Conversion Form -->
  <section class="hero" id="prebook" style="padding:58px 0 72px;">
    <div class="container hero-grid" style="align-items:start;">
      <div>
        <span class="eyebrow">Limited-Time India Launch Campaign</span>
        <h1 style="font-size:clamp(2.1rem, 4vw, 3.2rem);">
          Launch Offer: <span>Flat 20% Off</span> + Free Custom Caseback Engraving on Your First Watch
        </h1>
        <p class="hero-lead">
          Pre-book any Analog, Digital, Chronograph, Automatic, or Smart/Hybrid watch with zero upfront payment. Choose <strong>Cash on Delivery (COD)</strong> or <strong>UPI on Delivery</strong>, backed by our 2-Year Warranty and 7-Day Easy Returns.
        </p>

        <!-- Live Countdown Timer -->
        <div style="margin-bottom:8px; font-size:0.82rem; color:var(--gold); font-weight:700; letter-spacing:0.08em; text-transform:uppercase;">
          Launch Privilege Ends In:
        </div>
        <div class="countdown-wrap" id="launchCountdown" aria-label="Launch offer countdown timer">
          <div class="countdown-box"><strong id="cdDays">01</strong><span>Days</span></div>
          <div class="countdown-box"><strong id="cdHours">23</strong><span>Hours</span></div>
          <div class="countdown-box"><strong id="cdMins">42</strong><span>Mins</span></div>
          <div class="countdown-box"><strong id="cdSecs">00</strong><span>Secs</span></div>
        </div>

        <ul class="lead-perks">
          <li>Instant Flat 20% Launch Discount applied automatically at confirmation</li>
          <li>Complimentary laser engraving (up to 18 characters — initials, dates, or quotes)</li>
          <li>Free Insured Express Shipping to Delhi NCR, Mumbai, Bengaluru, Pune, Hyderabad, Jaipur &amp; pan-India</li>
        </ul>
      </div>

      <!-- Conversion Form Card -->
      <div class="glass-card" style="padding:30px; border-color:var(--border-gold);">
        <span class="eyebrow">Zero Upfront Payment Required</span>
        <h2 style="font-size:1.65rem; margin-bottom:6px;">Claim 20% Off &amp; Pre-Book Your Watch</h2>
        <p style="color:var(--text-muted); font-size:0.88rem; margin:0 0 20px;">Receive your instant Booking Reference ID (<code>KC-2026-XXXX</code>) on screen.</p>

        <form class="kc-form js-conversion-form" action="api/submit_conversion.php" method="POST" novalidate>
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

          <div class="form-row-2">
            <div class="form-group">
              <label for="conv_name">Full Name *</label>
              <input type="text" id="conv_name" name="full_name" placeholder="e.g., Rohan Mehta" required maxlength="120">
            </div>
            <div class="form-group">
              <label for="conv_phone">Indian Mobile (10-digit) *</label>
              <input type="tel" id="conv_phone" name="phone" placeholder="98XXXXXXXX" required pattern="[6-9][0-9]{9}" maxlength="13">
            </div>
          </div>

          <div class="form-group">
            <label for="conv_email">Email Address *</label>
            <input type="email" id="conv_email" name="email" placeholder="rohan@example.in" required maxlength="160">
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="conv_category">Watch Category *</label>
              <select id="conv_category" name="watch_category" required>
                <option value="">Choose category...</option>
                <?php foreach (['Analog', 'Digital', 'Chronograph', 'Automatic', 'Smart/Hybrid'] as $cat): ?>
                  <option value="<?= e($cat) ?>" <?= $preCategory === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="conv_model">Watch Model *</label>
              <select id="conv_model" name="watch_model" required>
                <option value="">Select model...</option>
                <?php foreach ($products as $p):
                  $label = $p['name'] . ' (' . formatINR((int)$p['price_inr']) . ')';
                ?>
                  <option value="<?= e($label) ?>" data-cat="<?= e($p['category']) ?>" <?= $preModel === $label ? 'selected' : '' ?>>
                    <?= e($label) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="conv_engraving">Strap &amp; Free Caseback Engraving Preference</label>
            <input type="text" id="conv_engraving" name="strap_engraving" placeholder="e.g., Espresso Leather | Engrave: R.M. 2026" maxlength="180">
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="conv_city">City &amp; Pincode *</label>
              <input type="text" id="conv_city" name="city_pincode" placeholder="e.g., New Delhi, 110001" required maxlength="120">
            </div>
            <div class="form-group">
              <label for="conv_payment">Payment Preference *</label>
              <select id="conv_payment" name="payment_preference" required>
                <option value="UPI on Delivery">UPI on Delivery</option>
                <option value="COD">Cash on Delivery (COD)</option>
              </select>
            </div>
          </div>

          <button type="submit" class="btn btn-gold btn-block">Claim 20% Off &amp; Pre-Book Your Watch</button>
          <p class="form-note">2-Year Warranty &bull; Free Pan-India Shipping &bull; 7-Day Easy Returns</p>

          <div class="form-feedback" aria-live="polite">
            <?php if ($flash): ?>
              <div class="alert <?= !empty($flash['success']) ? 'alert-success' : 'alert-error' ?>">
                <?= e($flash['message'] ?? '') ?>
                <?php if (!empty($flash['booking_ref'])): ?>
                  <br><span class="promo-chip">Booking Ref: <?= e($flash['booking_ref']) ?></span>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- 3 Key Benefit Blocks -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">Why Pre-Book During Launch</span>
        <h2>Three Exclusive Launch Privileges</h2>
      </div>
      <div class="benefit-grid">
        <div class="benefit-card glass-card">
          <span class="eyebrow">Privilege 01</span>
          <h3>Flat 20% Launch Savings</h3>
          <p>Save up to ₹2,600 on our Automatic, Chronograph, Hybrid, Analog, and Digital watches—directly from our New Delhi studio with zero retail markup.</p>
        </div>
        <div class="benefit-card glass-card">
          <span class="eyebrow">Privilege 02</span>
          <h3>Free Laser Caseback Engraving</h3>
          <p>Worth ₹699, included free. Engrave your initials, graduation year, or a personal gift message onto the 316L stainless steel caseback.</p>
        </div>
        <div class="benefit-card glass-card">
          <span class="eyebrow">Privilege 03</span>
          <h3>Pay Only Upon Delivery</h3>
          <p>Lock your watch today with ₹0 advance. Pay via Cash on Delivery or scan-and-pay UPI at your doorstep across 18,000+ Indian pin codes.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Social Proof -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">Verified Launch Reviews</span>
        <h2>Loved by Early Collectors Across India</h2>
      </div>
      <div class="testimonial-grid">
        <div class="testimonial-card glass-card">
          <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p>"Pre-booked the Veloce Tachymeter Chrono with my dad's initials engraved. The sweeping mecha-quartz hand and steel weight feel genuinely premium."</p>
          <div class="reviewer"><strong>Aditya Joshi</strong><span>Software Engineer, Pune</span></div>
        </div>
        <div class="testimonial-card glass-card">
          <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p>"ChronoSync Hybrid Gen-2 gives me 2 weeks of battery while still looking classy with formals. Paid via UPI on Delivery in Gurugram."</p>
          <div class="reviewer"><strong>Shreya Sengupta</strong><span>Brand Strategist, Delhi NCR</span></div>
        </div>
        <div class="testimonial-card glass-card">
          <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p>"Got the Calibre IX Open-Heart Automatic at 20% off—watching the Japanese balance wheel tick through the dial never gets old."</p>
          <div class="reviewer"><strong>Devansh Rathore</strong><span>Architect, Jaipur</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Accordion -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">Common Questions</span>
        <h2>Frequently Asked Questions</h2>
      </div>
      <div class="faq-list">
        <div class="faq-item glass-card open">
          <button type="button" class="faq-trigger" aria-expanded="true">
            How does the Flat 20% Off + Free Engraving pre-booking work? <span>−</span>
          </button>
          <div class="faq-panel">
            Submit the pre-booking form above to generate your unique <code>KC-2026-XXXX</code> Booking Reference ID. Our concierge confirms your engraving text via phone/WhatsApp before laser-engraving and dispatching your watch with 20% off the listed price.
          </div>
        </div>

        <div class="faq-item glass-card">
          <button type="button" class="faq-trigger" aria-expanded="false">
            Is Cash on Delivery (COD) or UPI on Delivery available in my city? <span>+</span>
          </button>
          <div class="faq-panel">
            Yes! Both COD and UPI on Delivery are available across all Tier-1 and Tier-2 Indian metros (Delhi NCR, Mumbai, Bengaluru, Pune, Hyderabad, Jaipur, Chennai, Kolkata) and 18,000+ pin codes via BlueDart and Delhivery.
          </div>
        </div>

        <div class="faq-item glass-card">
          <button type="button" class="faq-trigger" aria-expanded="false">
            What does the 2-Year Movement Warranty cover? <span>+</span>
          </button>
          <div class="faq-panel">
            Your 2-year warranty covers internal quartz, digital, mecha-quartz, automatic, and hybrid movement defects, crown malfunctions, and manufacturing faults—with free doorstep pickup for warranty service across India.
          </div>
        </div>

        <div class="faq-item glass-card">
          <button type="button" class="faq-trigger" aria-expanded="false">
            Can I return or exchange the watch if the dial size doesn't suit my wrist? <span>+</span>
          </button>
          <div class="faq-panel">
            Absolutely. Non-engraved watches qualify for 7-day no-questions returns or size exchanges. For custom-engraved watches, we offer a complimentary strap swap or full warranty protection against any transit defect.
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer-bottom" style="background:#080A0E; text-align:center;">
    <div class="container">
      <p style="margin:0;">&copy; <?= date('Y') ?> <?= e(BRAND_NAME) ?> &bull; <a href="index.php" style="color:var(--gold-light);">Main Website</a> &bull; <a href="collections.php" style="color:var(--gold-light);">All Collections</a></p>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
