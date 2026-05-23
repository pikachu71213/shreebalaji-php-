<!-- Footer -->
<footer class="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand mb-3">
                        <span class="me-2 fs-3">🏠</span>
                        <div>
                            <div class="footer-brand-name">Shree Balaji Bister House</div>
                            <div class="footer-brand-tag">Premium Rental Solutions</div>
                        </div>
                    </div>
                    <p class="footer-desc">Your trusted partner for home comfort rentals in Chandigarh Tricity. Quality products, affordable prices, doorstep delivery.</p>
                    <div class="social-links mt-3">
                        <a href="https://wa.me/<?= SITE_WHATSAPP ?>" class="social-btn whatsapp-btn" target="_blank"><i class="bi bi-whatsapp"></i></a>
                        <a href="tel:<?= SITE_PHONE ?>" class="social-btn call-btn"><i class="bi bi-telephone-fill"></i></a>
                        <a href="mailto:<?= SITE_EMAIL ?>" class="social-btn email-btn"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-heading">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                        <li><a href="service.php"><i class="bi bi-chevron-right"></i> Services</a></li>
                        <li><a href="gallery.php"><i class="bi bi-chevron-right"></i> Gallery</a></li>
                        <li><a href="contact.php"><i class="bi bi-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-heading">Our Services</h5>
                    <ul class="footer-links">
                        <li><a href="service.php#service-1"><i class="bi bi-chevron-right"></i> Mattress Rental</a></li>
                        <li><a href="service.php#service-2"><i class="bi bi-chevron-right"></i> Rajai / Blanket Rental</a></li>
                        <li><a href="service.php#service-3"><i class="bi bi-chevron-right"></i> Cooler Rental</a></li>
                        <li><a href="service.php#service-4"><i class="bi bi-chevron-right"></i> AC Rental</a></li>
                        <li><a href="service.php#service-5"><i class="bi bi-chevron-right"></i> Fan Rental</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-heading">Contact Us</h5>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill text-orange"></i> <?= SITE_ADDRESS ?></li>
                        <li><i class="bi bi-telephone-fill text-orange"></i> <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a></li>
                        <li><i class="bi bi-envelope-fill text-orange"></i> <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
                        <li><i class="bi bi-clock-fill text-orange"></i> Mon–Sun: 8:00 AM – 9:00 PM</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">© <?= date('Y') ?> <?= SITE_NAME ?>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="admin/login.php" class="text-muted small">Admin Panel</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Buttons -->
<div class="floating-buttons">
    <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I want to book a rental." class="float-btn whatsapp-float" target="_blank" title="WhatsApp Us">
        <i class="bi bi-whatsapp"></i>
        <span>Chat</span>
    </a>
    <a href="tel:<?= SITE_PHONE ?>" class="float-btn call-float" title="Call Us">
        <i class="bi bi-telephone-fill"></i>
        <span>Call</span>
    </a>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?= isset($admin_page) ? '../' : '' ?>main.js"></script>
</body>
</html>
