<?php
$page_title = 'Our Services';
require_once 'Config.php';
require_once 'header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container position-relative" style="z-index:2">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Services</li>
      </ol>
    </nav>
    <h1 class="page-hero-title">Our Rental <span style="color:var(--orange)">Services</span></h1>
    <p style="color:rgba(255,255,255,0.6);max-width:500px;font-size:1rem;margin-top:12px">
      Complete rental solutions for your home comfort — delivered to your doorstep.
    </p>
  </div>
</section>

<!-- Services Detail Section -->
<section class="section-pad">
  <div class="container">
    <?php foreach($SERVICES as $i => $s): 
      $reverse = $i % 2 !== 0;
    ?>
    <div class="row g-5 align-items-center mb-5 <?= $reverse ? 'flex-row-reverse' : '' ?>" 
         data-aos="fade-up" id="service-<?= $s['id'] ?>">
      <div class="col-lg-5">
        <div style="
          background: linear-gradient(135deg, <?= $s['color'] ?>15, <?= $s['color'] ?>05);
          border: 1px solid <?= $s['color'] ?>20;
          border-radius: 24px;
          padding: 60px;
          text-align: center;
          font-size: 8rem;
          transition: all 0.4s ease;
        " onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
          <?= $s['icon'] ?>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="section-badge" style="background:<?= $s['color'] ?>"><?= $s['name'] ?></div>
        <h2 class="section-title mt-2" style="text-align:left"><?= $s['name'] ?></h2>
        <p style="color:var(--gray);font-size:1rem;line-height:1.8;margin:16px 0 24px"><?= $s['desc'] ?></p>

        <div class="row g-3 mb-4">
          <?php foreach($s['features'] as $f): ?>
          <div class="col-6">
            <div style="
              display:flex;align-items:center;gap:10px;
              background:var(--gray-light);border-radius:10px;
              padding:12px 16px;font-size:0.88rem;font-weight:500;color:var(--navy)
            ">
              <span style="
                width:24px;height:24px;border-radius:50%;
                background:linear-gradient(135deg,<?= $s['color'] ?>,<?= $s['color'] ?>aa);
                color:white;font-size:0.65rem;font-weight:700;
                display:flex;align-items:center;justify-content:center;flex-shrink:0
              ">✓</span>
              <?= $f ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="
          background: linear-gradient(135deg, var(--navy), var(--navy-mid));
          border-radius: 16px;padding:24px;
          display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;
          margin-bottom:24px
        ">
          <div>
            <div style="color:rgba(255,255,255,0.5);font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase">Starting from</div>
            <div style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:800;color:var(--orange)"><?= $s['price_weekly'] ?><span style="font-family:'DM Sans',sans-serif;font-size:0.85rem;color:rgba(255,255,255,0.5);font-weight:400">/week</span></div>
            <div style="color:rgba(255,255,255,0.5);font-size:0.82rem">or <?= $s['price_monthly'] ?>/month</div>
          </div>
          <div>
            <div style="color:rgba(255,255,255,0.5);font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:6px">Includes</div>
            <div style="color:white;font-size:0.85rem;font-weight:500">🚚 Free Delivery + Installation</div>
            <div style="color:white;font-size:0.85rem;font-weight:500">🔧 Free Maintenance Support</div>
          </div>
        </div>

        <div class="d-flex gap-3 flex-wrap">
          <button class="btn-orange" 
            data-whatsapp-service="<?= $s['name'] ?>"
            data-phone="<?= SITE_WHATSAPP ?>">
            <i class="bi bi-whatsapp"></i> WhatsApp Inquiry
          </button>
          <a href="tel:<?= SITE_PHONE ?>" class="btn-outline-orange">
            <i class="bi bi-telephone-fill"></i> Call to Book
          </a>
        </div>
      </div>
    </div>
    <?php if($i < count($SERVICES)-1): ?>
    <hr style="border-color:#eee;margin:40px 0">
    <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<!-- Why Choose Us -->
<section class="section-pad bg-navy" id="why-us">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge" data-aos="fade-up">Why Choose Us</div>
      <h2 class="section-title" data-aos="fade-up" data-aos-delay="100" style="color:white">
        The <span>Balaji</span> Advantage
      </h2>
    </div>
    <div class="row g-4">
      <?php
      $advantages = [
        ['icon'=>'🚀','title'=>'Same-Day Delivery','desc'=>'Book before 4 PM, get delivery the same day within Chandigarh Tricity — absolutely free.'],
        ['icon'=>'🧼','title'=>'Sanitized Products','desc'=>'Every item is deep-cleaned, sanitized and quality-checked before reaching your home.'],
        ['icon'=>'💰','title'=>'No Hidden Charges','desc'=>'What you see is what you pay. Transparent pricing with no hidden fees or surprise charges.'],
        ['icon'=>'🔧','title'=>'Free Maintenance','desc'=>'We provide free maintenance and servicing during the entire rental period.'],
        ['icon'=>'📞','title'=>'24/7 Support','desc'=>'Our customer support team is just a call or WhatsApp message away, anytime you need help.'],
        ['icon'=>'↩️','title'=>'Easy Returns','desc'=>'Hassle-free pickup at the end of your rental period. No questions asked.'],
      ];
      foreach($advantages as $i => $adv): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
        <div class="glass-card p-4 h-100" style="transition:all 0.3s" 
             onmouseover="this.style.transform='translateY(-6px)'" 
             onmouseout="this.style.transform='translateY(0)'">
          <div style="font-size:2.2rem;margin-bottom:16px"><?= $adv['icon'] ?></div>
          <h5 style="color:white;font-weight:700;margin-bottom:10px"><?= $adv['title'] ?></h5>
          <p style="color:rgba(255,255,255,0.55);font-size:0.88rem;line-height:1.7;margin:0"><?= $adv['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative" style="z-index:2">
    <div data-aos="zoom-in">
      <h2 style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:white;margin-bottom:16px">
        Ready to Rent? Let's Talk!
      </h2>
      <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:500px;margin:0 auto 32px">
        Contact us now for the best deals and instant booking confirmation.
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I'm interested in a rental service." 
           class="btn-whatsapp" target="_blank" style="padding:16px 36px;font-size:1rem">
          <i class="bi bi-whatsapp"></i> WhatsApp Now
        </a>
        <a href="contact.php" 
           style="background:white;color:var(--orange);padding:16px 36px;border-radius:50px;font-weight:700;font-size:1rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
          <i class="bi bi-envelope-fill"></i> Send Inquiry
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'footer.php'; ?>
