<?php
$page_title = 'Home';
require_once 'Config.php';
require_once 'header.php';
?>

<!-- Hero -->
<section class="hero">
  <div class="hero-pattern"></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-content" data-aos="fade-right">
          <div class="hero-badge">
            <i class="bi bi-stars"></i> Premium Rental Solutions
          </div>
          <h1 class="hero-title">
            Rent Home Comfort Items <span class="highlight">Without Hassle</span>
          </h1>
          <p class="hero-desc">
            Mattress, rajai, blankets, coolers, ACs and fans available on weekly and monthly rent across Chandigarh Tricity.
          </p>
          <div class="d-flex gap-3 flex-wrap">
            <a href="service.php" class="btn-orange">
              <i class="bi bi-grid-fill"></i> View Services
            </a>
            <a href="contact.php" class="btn-outline-orange">
              <i class="bi bi-envelope-fill"></i> Send Inquiry
            </a>
          </div>
          <div class="hero-stats">
            <div class="hero-stat">
              <div class="hero-stat-num counter-num" data-target="500" data-suffix="+">0</div>
              <div class="hero-stat-label">Happy Customers</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num counter-num" data-target="5" data-suffix="+">0</div>
              <div class="hero-stat-label">Rental Categories</div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num counter-num" data-target="1" data-suffix=" hr">0</div>
              <div class="hero-stat-label">Quick Response</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="hero-visual" data-aos="fade-left" data-aos-delay="150">
          <div class="hero-card-stack">
            <div class="hero-main-card">
              <h3 style="font-family:'Playfair Display',serif;font-weight:800;margin-bottom:12px">What You Can Rent</h3>
              <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:0">
                Clean products, transparent pricing, doorstep delivery and support during the full rental period.
              </p>
              <div class="service-icon-grid">
                <?php foreach($SERVICES as $s): ?>
                <a href="service.php#service-<?= $s['id'] ?>" class="service-icon-item text-decoration-none">
                  <span class="icon"><?= $s['icon'] ?></span>
                  <span class="name"><?= $s['name'] ?></span>
                </a>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="hero-float-card top-right">
              <i class="bi bi-truck"></i> Free Delivery
            </div>
            <div class="hero-float-card bottom-left">
              <i class="bi bi-shield-check"></i> Sanitized Items
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="section-pad" id="services-preview">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge" data-aos="fade-up">Our Services</div>
      <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">
        Rent What You <span>Need</span>
      </h2>
      <p class="section-subtitle" data-aos="fade-up" data-aos-delay="160">
        Flexible weekly and monthly rental plans for everyday comfort products.
      </p>
    </div>

    <div class="row g-4">
      <?php foreach($SERVICES as $i => $s): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
        <div class="service-card">
          <div class="service-card-image">
            <div class="service-emoji"><?= $s['icon'] ?></div>
            <div class="service-card-badge"><?= $s['price_weekly'] ?>/week</div>
          </div>
          <div class="service-card-body">
            <h4 style="font-weight:800;color:var(--navy);margin-bottom:8px"><?= $s['name'] ?></h4>
            <p style="color:var(--gray);font-size:0.9rem;line-height:1.7"><?= $s['desc'] ?></p>
            <div class="service-card-price"><?= $s['price_monthly'] ?><small>/month</small></div>
            <ul class="service-features">
              <?php foreach(array_slice($s['features'], 0, 3) as $feature): ?>
              <li><?= $feature ?></li>
              <?php endforeach; ?>
            </ul>
            <a href="service.php#service-<?= $s['id'] ?>" class="btn-outline-orange w-100 justify-content-center">
              Details <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- About -->
<section class="section-pad bg-light-gray" id="about">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="about-visual">
          <div class="about-main-img">🏠</div>
          <div class="about-stat-card card-1">
            <div class="about-stat-num">8+</div>
            <div class="about-stat-lbl">Cities Served</div>
          </div>
          <div class="about-stat-card card-2">
            <div class="about-stat-num">24/7</div>
            <div class="about-stat-lbl">Support</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="section-badge">Why Us</div>
        <h2 class="section-title" style="text-align:left">Comfort Rentals Made <span>Simple</span></h2>
        <p style="color:var(--gray);font-size:1rem;line-height:1.8;margin:18px 0 26px">
          Shree Balaji Bister House helps students, PG residents, families and offices get essential comfort products quickly without buying them upfront.
        </p>
        <div class="about-features">
          <div class="about-feature-item">
            <div class="about-feature-icon">🚚</div>
            <div class="about-feature-text">
              <h6>Doorstep Delivery</h6>
              <p>Delivery, pickup and setup support across Chandigarh, Mohali and Panchkula.</p>
            </div>
          </div>
          <div class="about-feature-item">
            <div class="about-feature-icon">🧼</div>
            <div class="about-feature-text">
              <h6>Clean Products</h6>
              <p>Every product is cleaned, sanitized and quality checked before dispatch.</p>
            </div>
          </div>
          <div class="about-feature-item">
            <div class="about-feature-icon">💬</div>
            <div class="about-feature-text">
              <h6>Fast Booking</h6>
              <p>Book through WhatsApp, call, or the contact form and get a quick response.</p>
            </div>
          </div>
        </div>
        <a href="contact.php" class="btn-orange mt-2">
          <i class="bi bi-send-fill"></i> Contact Now
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Reviews -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge" data-aos="fade-up">Reviews</div>
      <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">
        Customers <span>Trust Us</span>
      </h2>
    </div>
    <div class="row g-4">
      <?php foreach(array_slice($REVIEWS, 0, 3) as $i => $review): ?>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="review-card">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="review-avatar"><?= $review['avatar'] ?></div>
            <div>
              <div class="review-name"><?= $review['name'] ?></div>
              <div class="review-city"><?= $review['city'] ?></div>
            </div>
          </div>
          <div class="review-stars mb-3">
            <?php for($star = 1; $star <= 5; $star++): ?>
            <i class="bi <?= $star <= $review['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
            <?php endfor; ?>
          </div>
          <p class="review-text mb-0">"<?= $review['review'] ?>"</p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section-pad faq-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge" data-aos="fade-up">FAQ</div>
      <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">
        Common <span>Questions</span>
      </h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <?php foreach(array_slice($FAQS, 0, 5) as $i => $faq): ?>
        <div class="faq-item <?= $i === 0 ? 'active' : '' ?>" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
          <div class="faq-question">
            <span><?= $faq['q'] ?></span>
            <span class="faq-icon"><i class="bi bi-chevron-down"></i></span>
          </div>
          <div class="faq-answer"><?= $faq['a'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative" style="z-index:2">
    <div data-aos="zoom-in">
      <h2 style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:white;margin-bottom:16px">
        Need Something on Rent Today?
      </h2>
      <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px;margin:0 auto 32px">
        Call or WhatsApp us for availability, pricing and same-day delivery options.
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I want to enquire about rental services." class="btn-whatsapp" target="_blank" style="padding:16px 36px;font-size:1rem">
          <i class="bi bi-whatsapp"></i> WhatsApp Now
        </a>
        <a href="gallery.php" style="background:white;color:var(--orange);padding:16px 36px;border-radius:50px;font-weight:700;font-size:1rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
          <i class="bi bi-images"></i> View Gallery
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'footer.php'; ?>
