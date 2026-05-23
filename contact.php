<?php
$page_title = 'Contact Us';
require_once 'Config.php';

$success = $error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
  $name    = sanitize($_POST['name'] ?? '');
  $phone   = sanitize($_POST['phone'] ?? '');
  $email   = sanitize($_POST['email'] ?? '');
  $service = sanitize($_POST['service'] ?? '');
  $message = sanitize($_POST['message'] ?? '');

  if($name && $phone && $message) {
    // In production: insert to DB, send email
    $success = "Thank you, $name! Your inquiry has been received. We'll contact you within 1 hour.";
  } else {
    $error = "Please fill all required fields.";
  }
}

require_once 'header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container position-relative" style="z-index:2">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Contact</li>
      </ol>
    </nav>
    <h1 class="page-hero-title">Contact <span style="color:var(--orange)">Us</span></h1>
    <p style="color:rgba(255,255,255,0.6);max-width:500px;font-size:1rem;margin-top:12px">
      Have a question or ready to book? Reach out — we respond within 1 hour!
    </p>
  </div>
</section>

<!-- Contact Main -->
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <!-- Contact Info -->
      <div class="col-lg-4" data-aos="fade-right">
        <div class="contact-info-card">
          <h4 style="font-family:'Playfair Display',serif;color:white;font-size:1.5rem;margin-bottom:8px">
            Get In Touch
          </h4>
          <p style="color:rgba(255,255,255,0.5);font-size:0.88rem;margin-bottom:32px;line-height:1.7">
            We're available Monday to Sunday, 8 AM to 9 PM. Reach us through any channel below.
          </p>

          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <div class="contact-info-label">Our Address</div>
              <div class="contact-info-value"><?= SITE_ADDRESS ?></div>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
            <div>
              <div class="contact-info-label">Phone / WhatsApp</div>
              <div class="contact-info-value">
                <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a>
              </div>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <div class="contact-info-label">Email Address</div>
              <div class="contact-info-value">
                <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
              </div>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="bi bi-clock-fill"></i></div>
            <div>
              <div class="contact-info-label">Business Hours</div>
              <div class="contact-info-value">Monday – Sunday<br>8:00 AM – 9:00 PM</div>
            </div>
          </div>

          <div class="mt-4 pt-4" style="border-top:1px solid rgba(255,255,255,0.08)">
            <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I want to enquire about rental services." 
               class="btn-whatsapp w-100 justify-content-center" target="_blank" style="padding:14px">
              <i class="bi bi-whatsapp"></i> Chat on WhatsApp
            </a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8" data-aos="fade-left">
        <?php if($success): ?>
        <div class="alert-success-custom mb-4">
          <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
        </div>
        <?php endif; ?>
        <?php if($error): ?>
        <div class="alert alert-danger mb-4 border-0" style="border-radius:var(--radius)"><?= $error ?></div>
        <?php endif; ?>

        <div class="contact-card">
          <h4 style="font-family:'Playfair Display',serif;color:var(--navy);margin-bottom:8px">Send an Inquiry</h4>
          <p style="color:var(--gray);font-size:0.88rem;margin-bottom:28px">Fill the form below and we'll get back to you within 1 hour.</p>

          <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" placeholder="Ramesh Kumar" required>
                <div class="invalid-feedback">Please enter your name.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number *</label>
                <input type="tel" name="phone" class="form-control" placeholder="+91 98765 43210" required
                  pattern="[0-9+\-\s]{10,15}">
                <div class="invalid-feedback">Please enter a valid phone number.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="ramesh@email.com">
              </div>
              <div class="col-md-6">
                <label class="form-label">Service Interested In</label>
                <select name="service" class="form-select">
                  <option value="">Select Service</option>
                  <?php foreach($SERVICES as $s): ?>
                  <option value="<?= $s['name'] ?>"><?= $s['name'] ?></option>
                  <?php endforeach; ?>
                  <option value="Multiple">Multiple Services</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Your City</label>
                <select name="city" class="form-select">
                  <option>Chandigarh</option>
                  <option>Mohali</option>
                  <option>Panchkula</option>
                  <option>Zirakpur</option>
                  <option>Kharar</option>
                  <option>Derabassi</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Rental Duration</label>
                <select name="duration" class="form-select">
                  <option>1 Week</option>
                  <option>2 Weeks</option>
                  <option>1 Month</option>
                  <option>2–3 Months</option>
                  <option>6 Months</option>
                  <option>1 Year</option>
                  <option>Need to Discuss</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Your Message / Requirements *</label>
                <textarea name="message" class="form-control" rows="5" required
                  placeholder="Tell us more about what you need, any special requirements, or questions you have..."></textarea>
                <div class="invalid-feedback">Please enter your message.</div>
              </div>
              <div class="col-12">
                <div class="d-flex gap-3 flex-wrap">
                  <button type="submit" name="contact_submit" class="btn-orange" style="padding:14px 32px">
                    <i class="bi bi-send-fill"></i> Send Inquiry
                  </button>
                  <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I want to enquire about rental services." 
                     class="btn-whatsapp" target="_blank" style="padding:14px 28px;font-size:0.9rem">
                    <i class="bi bi-whatsapp"></i> WhatsApp Instead
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Map / Area Coverage -->
    <div class="row mt-5" data-aos="fade-up">
      <div class="col-12">
        <div style="
          background: linear-gradient(135deg, var(--navy), var(--navy-mid));
          border-radius: var(--radius-lg);
          padding: 40px;
          color: white;
          text-align: center;
        ">
          <h4 style="font-family:'Playfair Display',serif;margin-bottom:12px">
            📍 Our Service Area
          </h4>
          <p style="color:rgba(255,255,255,0.6);font-size:0.95rem;max-width:600px;margin:0 auto 28px">
            We deliver across Chandigarh Tricity and nearby areas. Free delivery within Chandigarh, Mohali & Panchkula.
          </p>
          <div class="row g-3 justify-content-center">
            <?php
            $cities = ['Chandigarh ⭐','Mohali ⭐','Panchkula ⭐','Zirakpur','Kharar','Derabassi','Dera Bassi','Mullanpur','New Chandigarh'];
            foreach($cities as $city): ?>
            <div class="col-auto">
              <div style="
                background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.12);
                border-radius: 50px;
                padding: 8px 20px;
                font-size: 0.88rem;
                font-weight: 500;
              "><?= $city ?></div>
            </div>
            <?php endforeach; ?>
          </div>
          <p style="color:rgba(255,255,255,0.4);font-size:0.8rem;margin-top:16px">⭐ Free delivery in these cities</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'footer.php'; ?>
