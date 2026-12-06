-- ============================================================================
-- KronoCraft Timepieces — Complete MySQL Database Schema & Seed Data
-- Hosting Target: InfinityFree (VistaPanel / phpMyAdmin)
-- Compatibility: MyISAM Engine (No InnoDB Foreign Key Constraints)
-- Charset: utf8mb4_unicode_ci
-- Import once in phpMyAdmin, then DO NOT upload this file to htdocs.
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+05:30";

-- ----------------------------------------------------------------------------
-- 1. Products Table
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sku` VARCHAR(32) NOT NULL,
  `name` VARCHAR(140) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `category` ENUM('Analog', 'Digital', 'Chronograph', 'Automatic', 'Smart/Hybrid') NOT NULL,
  `price_inr` INT UNSIGNED NOT NULL,
  `mrp_inr` INT UNSIGNED NOT NULL,
  `water_resistance` VARCHAR(40) NOT NULL,
  `strap_type` VARCHAR(80) NOT NULL,
  `movement` VARCHAR(80) NOT NULL,
  `case_diameter` VARCHAR(30) NOT NULL,
  `badge` VARCHAR(40) DEFAULT NULL,
  `short_desc` VARCHAR(260) NOT NULL,
  `full_desc` TEXT NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(200) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_sku` (`sku`),
  KEY `idx_category` (`category`),
  KEY `idx_featured` (`is_featured`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Blog Posts Table (SEO-Optimized Articles)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(180) NOT NULL,
  `title` VARCHAR(220) NOT NULL,
  `meta_title` VARCHAR(220) NOT NULL,
  `meta_description` VARCHAR(320) NOT NULL,
  `category` VARCHAR(60) NOT NULL,
  `author` VARCHAR(80) NOT NULL DEFAULT 'KronoCraft Editorial',
  `read_time` VARCHAR(24) NOT NULL DEFAULT '6 min read',
  `cover_image` VARCHAR(255) NOT NULL,
  `cover_alt` VARCHAR(200) NOT NULL,
  `excerpt` VARCHAR(320) NOT NULL,
  `content_html` LONGTEXT NOT NULL,
  `published_at` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Leads Table (Lead Generation Form — Welcome Code KRONO10)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `preferred_style` VARCHAR(50) NOT NULL,
  `source_page` VARCHAR(80) NOT NULL DEFAULT 'homepage',
  `promo_code` VARCHAR(32) NOT NULL DEFAULT 'KRONO10',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_created` (`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Conversions Table (Landing Page Pre-Book / Order Requests)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `conversions`;
CREATE TABLE `conversions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_ref` VARCHAR(24) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `watch_category` VARCHAR(50) NOT NULL,
  `watch_model` VARCHAR(140) NOT NULL,
  `strap_engraving` VARCHAR(180) DEFAULT NULL,
  `city_pincode` VARCHAR(120) NOT NULL,
  `payment_preference` ENUM('COD', 'UPI on Delivery') NOT NULL DEFAULT 'UPI on Delivery',
  `status` ENUM('Pending', 'Confirmed') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_booking_ref` (`booking_ref`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Contact Messages Table (Replaces PHP mail() on InfinityFree)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `subject` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created` (`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA: 10 Curated KronoCraft Timepieces (₹1,499 – ₹12,999)
-- ============================================================================
INSERT INTO `products`
(`sku`, `name`, `slug`, `category`, `price_inr`, `mrp_inr`, `water_resistance`, `strap_type`, `movement`, `case_diameter`, `badge`, `short_desc`, `full_desc`, `image_url`, `alt_text`, `is_featured`)
VALUES
('KC-AN-01', 'Aurelia Minimalist 38mm', 'aurelia-minimalist-38mm', 'Analog', 2999, 3999, '5 ATM (50m)', 'Italian Full-Grain Leather', 'Japanese Miyota Quartz', '38 mm', 'Bestseller',
 'Ultra-slim brushed gold indices on a matte obsidian dial crafted for daily wear office watches.',
 'Designed for young professionals across Delhi NCR, Mumbai, and Bengaluru, the Aurelia Minimalist 38mm pairs a 7.2mm brushed 316L stainless steel case with hardened mineral crystal and quick-release Italian leather straps. Ideal as one of our signature unisex minimalist watches.',
 'assets/images/watch-analog.jpg',
 'Aurelia Minimalist 38mm — buy analog watches online India from KronoCraft Timepieces', 1),

('KC-AN-02', 'Sovereign Ivory Dress', 'sovereign-ivory-dress', 'Analog', 3999, 5299, '5 ATM (50m)', 'Espresso Calfskin Leather', 'Seiko Epson Quartz', '40 mm', 'Gift Pick',
 'Sunburst champagne dial with Breguet-inspired hands, built for weddings, interviews, and milestones.',
 'One of the best gift watches in India under ₹5,000, the Sovereign Ivory Dress features applied gold baton markers, a recessed seconds sub-dial, and a supple espresso leather strap that patinates gracefully with age.',
 'assets/images/watch-analog.jpg',
 'Sovereign Ivory Dress affordable luxury watches India by KronoCraft', 1),

('KC-DG-01', 'PulseX Tactical 10ATM', 'pulsex-tactical-10atm', 'Digital', 1999, 2799, '10 ATM (100m)', 'Fluoroelastomer Sport Strap', 'High-Contrast LCD Digital', '44 mm', 'Student Pick',
 'Shock-resistant waterproof digital watch with EL backlight, dual time, and 1/100s stopwatch.',
 'Engineered for monsoon commutes, campus runs, and weekend treks, the PulseX Tactical ranks among the best digital watches for men in India. Offers 10 ATM waterproofing, 5 daily alarms, and a 3-year CR2025 battery.',
 'assets/images/watch-digital.jpg',
 'PulseX Tactical waterproof digital watch and best digital watches for men', 1),

('KC-DG-02', 'RetroGrid Steel Digital', 'retrogrid-steel-digital', 'Digital', 1499, 2199, '5 ATM (50m)', 'Brushed 316L Steel Mesh', 'Quartz Digital Module', '36 mm', 'Under ₹1,999',
 'Vintage 1980s geometric steel silhouette updated with amber LED illumination and unisex fit.',
 'Lightweight, scratch-resistant, and effortlessly stylish, the RetroGrid Steel Digital transitions from college lectures to evening cafes without missing a beat.',
 'assets/images/watch-digital.jpg',
 'RetroGrid Steel unisex minimalist watches digital edition India', 0),

('KC-CH-01', 'Veloce Tachymeter Chrono', 'veloce-tachymeter-chrono', 'Chronograph', 5499, 7499, '10 ATM (100m)', 'Solid Brushed Steel Link', 'Seiko VK63 Mecha-Quartz', '42 mm', 'Editor Choice',
 'Crisp mechanical-feel stopwatch snapback with recessed panda sub-dials and sapphire-coated glass.',
 'Shop chronograph watches online with confidence: the Veloce Tachymeter blends quartz precision with a sweeping 1/5th-second chronograph hand, luminous indices, and a milled butterfly clasp.',
 'assets/images/watch-chrono.jpg',
 'Veloce Tachymeter chronograph watches online India KronoCraft', 1),

('KC-CH-02', 'Meridian Obsidian Chrono', 'meridian-obsidian-chrono', 'Chronograph', 4899, 6499, '5 ATM (50m)', 'Saddle Tan Perforated Leather', 'Miyota 0S20 Chronograph', '41 mm', 'Under ₹5,000',
 'Stealth matte-black case with champagne gold pushers and rally-inspired leather strap.',
 'Built for drivers and boardrooms alike, the Meridian Obsidian Chrono delivers 60-minute elapsed timing, 24-hour sub-dial, and date window under ₹5,000.',
 'assets/images/watch-chrono.jpg',
 'Meridian Obsidian Chrono best watches under 5000 India', 0),

('KC-AU-01', 'Calibre IX Open-Heart Auto', 'calibre-ix-open-heart-auto', 'Automatic', 11499, 14999, '10 ATM (100m)', '316L Steel + Leather Bonus', 'Seiko NH38 Automatic (41h)', '40 mm', 'Flagship',
 'Battery-free Japanese automatic movement with exhibition sapphire caseback and open-heart balance wheel.',
 'Experience true mechanical horology without the ₹50,000 markup. Powered by the legendary self-winding NH38 calibre with hacking seconds, 24 jewels, and hand-finished champagne rotor.',
 'assets/images/watch-chrono.jpg',
 'Calibre IX Open-Heart affordable luxury watches India automatic timepiece', 1),

('KC-AU-02', 'Heritage GMT Automatic', 'heritage-gmt-automatic', 'Automatic', 12999, 16999, '10 ATM (100m)', 'Jubilee Brushed Steel', 'Miyota 8215 Automatic (42h)', '41 mm', 'Limited Run',
 'Bi-directional ceramic bezel, domed sapphire crystal, and luminous gold hands for frequent flyers.',
 'Crafted for modern travellers and collectors, the Heritage GMT Automatic brings screw-down crown security, 100m water resistance, and timeless obsidian-and-gold presence.',
 'assets/images/watch-chrono.jpg',
 'Heritage GMT Automatic KronoCraft Timepieces India', 0),

('KC-SH-01', 'ChronoSync Hybrid Gen-2', 'chronosync-hybrid-gen-2', 'Smart/Hybrid', 6499, 8999, '5 ATM (50m)', 'Hybrid Silicone-Leather', 'Analog Hands + E-Ink Smart', '42 mm', 'New Launch',
 'Real mechanical hands layered over a discreet notification display with 14-day battery life.',
 'Stop choosing between boardroom elegance and fitness tracking. ChronoSync Hybrid Gen-2 tracks steps, heart rate, SpO2, sleep stages, and WhatsApp/call alerts while looking like a classic dress watch.',
 'assets/images/watch-hybrid.jpg',
 'ChronoSync Hybrid Gen-2 smart hybrid daily wear office watches India', 1),

('KC-SH-02', 'Aura Fit AMOLED Smart', 'aura-fit-amoled-smart', 'Smart/Hybrid', 4499, 6299, '5 ATM (50m)', 'Champagne Milanese Mesh', '1.43" AMOLED + Bluetooth 5.3', '41 mm', 'Trending',
 'Always-on 60Hz AMOLED sapphire-glass display with Bluetooth calling, 100+ sports modes, and 10-day battery.',
 'Tailored for Indian professionals and students who want crisp notification clarity, UPI QR quick-pay display, and refined metallic styling that pairs cleanly with ethnic and office wear.',
 'assets/images/watch-hybrid.jpg',
 'Aura Fit AMOLED Smart watch under 5000 India by KronoCraft', 0);

-- ============================================================================
-- SEED DATA: 2 Complete 700+ Word SEO Blog Posts
-- ============================================================================
INSERT INTO `blog_posts`
(`slug`, `title`, `meta_title`, `meta_description`, `category`, `author`, `read_time`, `cover_image`, `cover_alt`, `excerpt`, `content_html`, `published_at`)
VALUES
(
  'analog-vs-digital-watches-which-timepiece-fits-your-lifestyle-2026',
  'Analog vs. Digital Watches: Which Timepiece Fits Your Lifestyle in 2026?',
  'Analog vs. Digital Watches (2026 Guide) | KronoCraft Timepieces India',
  'Complete analog vs digital watch comparison for Indian students and professionals in 2026. Compare durability, styling, battery life, and find your ideal watch.',
  'Watch Buying Guide',
  'Aarav Mehta, Horology Editor',
  '7 min read',
  'assets/images/watch-analog.jpg',
  'Analog vs digital watch comparison for Indian professionals and students in 2026',
  'Torn between classic sweeping hands and rugged digital utility? Our 2026 watch buying guide breaks down aesthetics, durability, office etiquette, and hybrid alternatives for Indian buyers.',
  '<p>Walk into any coworking space in Bengaluru, a lecture hall in Pune, or a client boardroom in Delhi NCR, and you will notice wrists split into two distinct camps: timeless <strong>analog dials</strong> and feature-packed <strong>digital or hybrid timepieces</strong>. If you are researching an <strong>analog vs digital watch comparison</strong> before investing in your next timepiece, this comprehensive <strong>watch buying guide 2026</strong> will help you decide which architecture genuinely fits your daily routine, wardrobe, and budget.</p>

<h2>1. Aesthetic Presence &amp; Styling Versatility</h2>
<p>An analog watch communicates poise, restraint, and craftsmanship. With physical hour markers, depth-layered dials, and brushed 316L stainless steel cases, analog watches elevate formal shirts, blazers, and festive kurtas effortlessly. If you have ever wondered <strong>how to style an analog watch</strong>, the golden rule is simple: match your leather strap tone to your belt and shoes for formal meetings, or opt for a brushed steel bracelet when you want one versatile piece for <strong>daily wear office watches</strong>.</p>
<p>Digital watches, by contrast, prioritize legibility and functional minimalism. Modern metallic silhouettes like our <a href="collections.php?category=Digital">Digital Collection</a> pair surprisingly well with smart-casual denim, hoodies, and streetwear—making them favorites among college students and creative teams.</p>

<h2>2. Everyday Durability, Water Resistance &amp; Indian Weather</h2>
<p>Indian cities test a watch harder than most European climates. Between 42°C summer humidity in Jaipur, sudden Mumbai monsoons, and daily metro commutes, build quality matters far more than brand hype.</p>
<ul>
  <li><strong>Waterproof Digital Watch Advantage:</strong> A dedicated <strong>waterproof digital watch</strong> rated to 10 ATM (100 meters) with a fluoroelastomer strap shrugs off heavy rain, gym sweat, and swimming pools without corrosion.</li>
  <li><strong>Analog Longevity:</strong> When you <strong>buy analog watches online India</strong>, look for at least 5 ATM water resistance and a 316L surgical-grade steel case. Pair it with a steel bracelet during the monsoon, and rotate to Italian leather during cooler months.</li>
</ul>

<h2>3. Movement Technology: Quartz, Automatic, or Digital?</h2>
<p>Understanding the <strong>difference between quartz and automatic watches</strong> helps you spend wisely:</p>
<ul>
  <li><strong>Quartz Analog &amp; Mecha-Quartz Chronographs:</strong> Battery-powered, accurate to within ±15 seconds per month, slim on the wrist, and virtually maintenance-free for 2–3 years. Explore our <a href="collections.php?category=Chronograph">chronograph watches online</a> if you love stopwatch sub-dials with crisp tactile pushers.</li>
  <li><strong>Automatic Mechanical:</strong> Self-winding via wrist motion with zero batteries. Collectors prize the sweeping seconds hand and exhibition caseback, though automatics sit higher in price (typically ₹9,999–₹12,999 in the <strong>affordable luxury watches India</strong> segment).</li>
  <li><strong>Digital &amp; Hybrid Smartwatches:</strong> Digital modules offer multi-year batteries, dual time zones, timers, and EL backlights. Meanwhile, hybrid smartwatches layer real analog hands over discreet step, sleep, and call tracking—ideal if you dislike charging a smartwatch every night.</li>
</ul>

<h2>4. How to Care for Leather Strap Watches</h2>
<p>If you lean toward a classic analog timepiece, knowing <strong>how to care for leather strap watches</strong> will double their lifespan in humid weather. Wipe the underside of the strap with a soft dry microfiber cloth each evening, avoid wearing leather directly into the shower or gym, and condition full-grain calfskin once every three months with a neutral leather balm. Quick-release spring bars let you swap from leather to steel in ten seconds without tools.</p>

<h2>5. The Verdict: Which Should You Pick in 2026?</h2>
<h3>Choose an Analog or Chronograph Watch If:</h3>
<p>You attend client meetings, interviews, weddings, or want a timeless heirloom piece that never looks outdated next year. Our <a href="collections.php?category=Analog">Analog Classics</a> and <strong>unisex minimalist watches</strong> start at ₹2,999 and carry a 2-year pan-India warranty.</p>

<h3>Choose a Digital or Smart/Hybrid Watch If:</h3>
<p>You prioritize rugged water resistance, gym timers, backlit night visibility, or discreet fitness notifications. Check out the <strong>best digital watches for men</strong> and students in our catalog, starting at ₹1,499.</p>

<div class="blog-cta-box">
  <h3>Ready to Upgrade Your Wrist?</h3>
  <p>Claim our limited Launch Offer: <strong>Flat 20% Off + Free Custom Caseback Engraving</strong> on any Analog, Digital, Chronograph, Automatic, or Hybrid watch—with Free Pan-India Shipping and COD/UPI on Delivery.</p>
  <a href="landing.php" class="btn btn-gold">Claim 20% Off Launch Offer →</a>
</div>',
  '2026-10-18'
),
(
  'how-to-choose-best-mens-womens-watch-under-5000-india',
  'How to Choose the Best Men''s & Women''s Watch Under ₹5,000 in India',
  'Best Watches Under ₹5,000 in India (2026) | Men''s & Women''s Buying Guide',
  'Discover how to pick the best watches under 5000 India for men and women. Spec checklist covering case steel, movements, strap sizing, and gifting tips.',
  'Smart Shopping',
  'Riya Deshmukh, Product Strategist',
  '6 min read',
  'assets/images/watch-chrono.jpg',
  'Best watches under 5000 India for men and women by KronoCraft Timepieces',
  'Shopping for a reliable, sharp-looking watch under ₹5,000? Learn the 6 specs that separate lasting horology from fast-fashion alloy watches—plus our top picks for office, college, and gifting.',
  '<p>The ₹1,500 to ₹5,000 segment is the sweet spot of the Indian watch market. It is where college students buy their first serious timepiece, young professionals pick dependable <strong>daily wear office watches</strong>, and families search for the <strong>best gift watches in India</strong> for graduations, birthdays, and anniversaries. Yet this price bracket is also crowded with flimsy brass-alloy fashion watches that peel within six months. Here is how to identify the <strong>best watches under 5000 India</strong> like an insider.</p>

<h2>1. Insist on 316L Stainless Steel—Skip Plated Alloy</h2>
<p>Many mass-market fashion labels use chrome-plated zinc alloy cases to cut costs. Within one Indian summer, perspiration corrodes the plating and leaves dull patches on the caseback. Always check the product specifications for <strong>316L surgical-grade stainless steel</strong>. Every timepiece in the <a href="collections.php">KronoCraft Collection</a> uses corrosion-resistant steel cases and backs so your watch stays crisp for years.</p>

<h2>2. Match Case Diameter to Your Wrist Size</h2>
<p>Proportion is the secret behind <strong>affordable luxury watches India</strong> buyers admire. Even an expensive dial looks awkward if the lugs overhang your wrist bone.</p>
<ul>
  <li><strong>Slim Wrists (14–16 cm):</strong> 34 mm to 38 mm dials—ideal for women and anyone who prefers sleek <strong>unisex minimalist watches</strong>.</li>
  <li><strong>Medium Wrists (16–18 cm):</strong> 38 mm to 41 mm dials—the universal sweet spot for dress watches and everyday chronographs.</li>
  <li><strong>Broad Wrists (18+ cm):</strong> 42 mm to 44 mm dials—great for sport chronographs and a rugged <strong>waterproof digital watch</strong>.</li>
</ul>

<h2>3. Check the Movement Inside the Case</h2>
<p>Never judge a watch by its dial logo alone. Under ₹5,000, reliable Japanese quartz movements—such as <strong>Miyota</strong> and <strong>Seiko Epson</strong>—deliver exceptional accuracy, smooth crown feel, and affordable ₹150–₹250 battery swaps years down the road. If you are curious about stepping up later, read our breakdown on the <a href="blog-post.php?slug=analog-vs-digital-watches-which-timepiece-fits-your-lifestyle-2026">difference between quartz and automatic watches</a>.</p>

<h2>4. Water Resistance Ratings Decoded</h2>
<p>A watch stamped "Water Resistant" without an ATM rating only survives light splashes. Look for:</p>
<ul>
  <li><strong>5 ATM (50m):</strong> Safe for handwashing, sudden rain showers, and daily commute humidity—our baseline for all KronoCraft analog and dress watches.</li>
  <li><strong>10 ATM (100m):</strong> Safe for swimming, heavy monsoons, and intense workouts—featured on our <a href="collections.php?category=Digital">PulseX Tactical</a> and <a href="collections.php?category=Chronograph">Veloce Chronograph</a>.</li>
</ul>

<h2>5. Top Watch Picks Under ₹5,000 by Use Case</h2>
<h3>For Interviews &amp; Daily Office Wear</h3>
<p>The <strong>Aurelia Minimalist 38mm (₹2,999)</strong> slips effortlessly under a cuffed shirt and pairs with both formal and casual outfits—making it one of the <strong>top watch brands for students and professionals</strong> starting their career.</p>

<h3>For Sport, Campus &amp; Monsoon Commutes</h3>
<p>The <strong>PulseX Tactical 10ATM (₹1,999)</strong> stands out among the <strong>best digital watches for men</strong> with 100m water resistance, high-contrast display, and shock-absorbing bezel.</p>

<h3>For Memorable Gifting (Weddings, Birthdays &amp; Anniversaries)</h3>
<p>The <strong>Sovereign Ivory Dress (₹3,999)</strong> and <strong>Meridian Obsidian Chrono (₹4,899)</strong> arrive in signature matte-obsidian presentation boxes. Add complimentary custom caseback engraving through our <a href="landing.php">Launch Offer Page</a> to turn an under-₹5,000 watch into a deeply personal keepsake.</p>

<h2>6. Warranty, Returns &amp; COD Peace of Mind</h2>
<p>Before you <strong>buy analog watches online India</strong> or order <strong>chronograph watches online</strong>, confirm three buyer protections: a minimum 2-year movement warranty, 7-day no-questions returns, and Cash on Delivery (COD) or UPI on Delivery across Tier-1 and Tier-2 pin codes. Every KronoCraft timepiece ships free across India with all three guarantees built in.</p>

<div class="blog-cta-box">
  <h3>Pre-Book Your Watch &amp; Save 20% Today</h3>
  <p>Lock in <strong>Flat 20% Off + Free Custom Caseback Engraving</strong> on any model—including our under-₹5,000 bestsellers—with zero upfront payment required via COD or UPI on Delivery.</p>
  <a href="landing.php" class="btn btn-gold">Pre-Book With 20% Off →</a>
</div>',
  '2026-11-12'
);
