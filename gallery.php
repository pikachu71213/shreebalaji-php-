<?php
$page_title = 'Gallery';
require_once 'Config.php';
require_once 'header.php';

$gallery_items = [
  ['emoji'=>'🛏️','caption'=>'Premium Mattress Collection','category'=>'mattress'],
  ['emoji'=>'🧣','caption'=>'Rajai & Blanket Range','category'=>'blanket'],
  ['emoji'=>'❄️','caption'=>'1.5 Ton Split AC','category'=>'ac'],
  ['emoji'=>'💨','caption'=>'Desert Cooler - 60L','category'=>'cooler'],
  ['emoji'=>'🌀','caption'=>'3-Speed Ceiling Fan','category'=>'fan'],
  ['emoji'=>'🛏️','caption'=>'Queen Size Mattress','category'=>'mattress'],
  ['emoji'=>'🏠','caption'=>'Our Showroom','category'=>'shop'],
  ['emoji'=>'🚚','caption'=>'Free Home Delivery','category'=>'delivery'],
  ['emoji'=>'❄️','caption'=>'Window AC - 1 Ton','category'=>'ac'],
  ['emoji'=>'🧣','caption'=>'Premium Winter Rajai','category'=>'blanket'],
  ['emoji'=>'💨','caption'=>'Personal Cooler','category'=>'cooler'],
  ['emoji'=>'🌀','caption'=>'Pedestal Fan','category'=>'fan'],
  ['emoji'=>'🔧','caption'=>'Maintenance Team','category'=>'service'],
  ['emoji'=>'📦','caption'=>'Ready for Delivery','category'=>'delivery'],
  ['emoji'=>'🛏️','caption'=>'Single Bed Mattress','category'=>'mattress'],
  ['emoji'=>'⭐','caption'=>'5-Star Customer Reviews','category'=>'shop'],
];

$categories = ['all'=>'All','mattress'=>'Mattress','blanket'=>'Blankets','ac'=>'AC','cooler'=>'Coolers','fan'=>'Fans','delivery'=>'Delivery','shop'=>'Shop'];
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container position-relative" style="z-index:2">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Gallery</li>
      </ol>
    </nav>
    <h1 class="page-hero-title">Our <span style="color:var(--orange)">Gallery</span></h1>
    <p style="color:rgba(255,255,255,0.6);max-width:500px;font-size:1rem;margin-top:12px">
      Browse through our product collection and see what we offer for rent.
    </p>
  </div>
</section>

<!-- Gallery Filter -->
<section class="section-pad">
  <div class="container">
    <!-- Filter Buttons -->
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-5" data-aos="fade-up">
      <?php foreach($categories as $key => $label): ?>
      <button class="gallery-filter-btn <?= $key==='all'?'active':'' ?>" data-filter="<?= $key ?>">
        <?= $label ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="row g-3" id="galleryGrid">
      <?php foreach($gallery_items as $i => $item): ?>
      <div class="col-6 col-md-4 col-lg-3 gallery-col" data-category="<?= $item['category'] ?>"
           data-aos="zoom-in" data-aos-delay="<?= ($i%4)*60 ?>">
        <div class="gallery-item">
          <div class="gallery-item-inner"><?= $item['emoji'] ?></div>
          <div class="gallery-overlay">
            <div>
              <div class="gallery-caption"><?= $item['caption'] ?></div>
              <div style="color:rgba(255,255,255,0.6);font-size:0.75rem;margin-top:4px">
                <i class="bi bi-zoom-in"></i> Click to view
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Upload note -->
    <div class="text-center mt-5" data-aos="fade-up">
      <div style="
        background:var(--gray-light);border-radius:var(--radius);padding:24px;
        display:inline-block;max-width:500px
      ">
        <p style="color:var(--gray);font-size:0.9rem;margin:0">
          <i class="bi bi-info-circle-fill text-orange"></i>
          Product images are for representation. Actual products may vary slightly. 
          <a href="contact.php" style="color:var(--orange);font-weight:600">Contact us</a> for live photos.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative" style="z-index:2">
    <div data-aos="zoom-in">
      <h2 style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,2.5rem);font-weight:800;color:white;margin-bottom:16px">
        Like What You See? Rent It Now!
      </h2>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I saw your gallery and want to enquire about rentals." 
           class="btn-whatsapp" target="_blank" style="padding:14px 32px;font-size:0.95rem">
          <i class="bi bi-whatsapp"></i> Book via WhatsApp
        </a>
        <a href="service.php" 
           style="background:white;color:var(--orange);padding:14px 32px;border-radius:50px;font-weight:700;font-size:0.95rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
          <i class="bi bi-grid-fill"></i> View Services
        </a>
      </div>
    </div>
  </div>
</section>

<style>
.gallery-filter-btn {
  padding: 10px 22px;
  border-radius: 50px;
  border: 2px solid #e0e7ef;
  background: white;
  color: var(--navy);
  font-weight: 600;
  font-size: 0.85rem;
  cursor: pointer;
  transition: all 0.3s ease;
}
.gallery-filter-btn:hover,
.gallery-filter-btn.active {
  background: linear-gradient(135deg, var(--orange), var(--orange-dark));
  border-color: var(--orange);
  color: white;
}
.gallery-col { transition: all 0.4s ease; }
.gallery-col.hidden { display: none; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const filterBtns = document.querySelectorAll('.gallery-filter-btn');
  const galleryCols = document.querySelectorAll('.gallery-col');
  
  filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const filter = this.dataset.filter;
      galleryCols.forEach(col => {
        if(filter === 'all' || col.dataset.category === filter) {
          col.classList.remove('hidden');
        } else {
          col.classList.add('hidden');
        }
      });
    });
  });
});
</script>

<?php require_once 'footer.php'; ?>
