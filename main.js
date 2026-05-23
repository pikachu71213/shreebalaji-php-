// ===== SHREE BALAJI BISTER HOUSE - Main JS =====

document.addEventListener('DOMContentLoaded', function () {

  // ===== AOS Init =====
  AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80,
  });

  // ===== Navbar Scroll Effect =====
  const nav = document.getElementById('mainNav');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 60);
    });
  }

  // ===== Scroll to Top =====
  const scrollBtn = document.createElement('button');
  scrollBtn.className = 'scroll-top';
  scrollBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
  scrollBtn.title = 'Scroll to top';
  document.body.appendChild(scrollBtn);

  window.addEventListener('scroll', () => {
    scrollBtn.classList.toggle('visible', window.scrollY > 400);
  });

  scrollBtn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // ===== FAQ Accordion =====
  document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', function () {
      const item = this.closest('.faq-item');
      const isActive = item.classList.contains('active');
      document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
      if (!isActive) item.classList.add('active');
    });
  });

  // ===== Counter Animation =====
  const counters = document.querySelectorAll('.counter-num[data-target]');
  if (counters.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));
  }

  function animateCounter(el) {
    const target = parseInt(el.dataset.target);
    const suffix = el.dataset.suffix || '';
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = Math.floor(current) + suffix;
    }, 16);
  }

  // ===== Form Validation =====
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });

  // ===== Service Card 3D tilt =====
  document.querySelectorAll('.service-card').forEach(card => {
    card.addEventListener('mousemove', function (e) {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const cx = rect.width / 2;
      const cy = rect.height / 2;
      const rotX = ((y - cy) / cy) * -6;
      const rotY = ((x - cx) / cx) * 6;
      card.style.transform = `perspective(1000px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-12px)`;
    });
    card.addEventListener('mouseleave', function () {
      card.style.transform = '';
    });
  });

  // ===== Gallery Lightbox =====
  const galleryItems = document.querySelectorAll('.gallery-item');
  galleryItems.forEach(item => {
    item.addEventListener('click', function () {
      const caption = this.querySelector('.gallery-caption');
      const emoji = this.querySelector('.gallery-item-inner');
      if (caption && emoji) {
        showLightbox(emoji.textContent.trim(), caption.textContent.trim());
      }
    });
  });

  function showLightbox(emoji, caption) {
    const lb = document.createElement('div');
    lb.style.cssText = `
      position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999;
      display:flex;flex-direction:column;align-items:center;justify-content:center;
      cursor:pointer;animation:fadeIn .3s ease;
    `;
    lb.innerHTML = `
      <div style="font-size:10rem;animation:scaleIn .3s ease">${emoji}</div>
      <p style="color:white;font-size:1.2rem;margin-top:24px;font-weight:600">${caption}</p>
      <p style="color:rgba(255,255,255,0.4);font-size:0.85rem;margin-top:8px">Click to close</p>
    `;
    document.body.appendChild(lb);
    lb.addEventListener('click', () => lb.remove());
    document.addEventListener('keydown', function esc(e) {
      if (e.key === 'Escape') { lb.remove(); document.removeEventListener('keydown', esc); }
    });
  }

  // ===== WhatsApp Inquiry Prefill =====
  document.querySelectorAll('[data-whatsapp-service]').forEach(btn => {
    btn.addEventListener('click', function () {
      const service = this.dataset.whatsappService;
      const phone = this.dataset.phone || '919876543210';
      const msg = encodeURIComponent(`Hi! I'm interested in *${service}* rental. Please share pricing and availability.`);
      window.open(`https://wa.me/${phone}?text=${msg}`, '_blank');
    });
  });

  // ===== Sticky header active link highlight on scroll =====
  const sections = document.querySelectorAll('section[id]');
  if (sections.length) {
    window.addEventListener('scroll', () => {
      let scrollY = window.pageYOffset;
      sections.forEach(sec => {
        const top = sec.offsetTop - 120;
        const height = sec.offsetHeight;
        const id = sec.getAttribute('id');
        if (scrollY >= top && scrollY < top + height) {
          document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
          const link = document.querySelector(`.nav-link[href="#${id}"]`);
          if (link) link.classList.add('active');
        }
      });
    });
  }

  // ===== Admin: File preview =====
  const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
  fileInputs.forEach(input => {
    input.addEventListener('change', function () {
      const previewId = this.dataset.preview;
      const preview = document.getElementById(previewId);
      if (preview && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  });

  // ===== Admin: Confirm Delete =====
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
  });

  // CSS animation keyframes for lightbox
  const style = document.createElement('style');
  style.textContent = `
    @keyframes fadeIn { from { opacity: 0 } to { opacity: 1 } }
    @keyframes scaleIn { from { transform: scale(0.5) } to { transform: scale(1) } }
  `;
  document.head.appendChild(style);

});