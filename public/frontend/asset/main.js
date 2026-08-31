document.addEventListener('DOMContentLoaded', () => {

  // ==========================================
  // 1. CAROUSEL TESTIMONI
  // ==========================================
  const track = document.getElementById('testimonial-track');
  const prevBtn = document.getElementById('prev-btn');
  const nextBtn = document.getElementById('next-btn');
  let currentIndex = 0;

  function getCardsPerView() {
    if (window.innerWidth >= 1024) return 3; // Desktop
    if (window.innerWidth >= 640) return 2;  // Tablet
    return 1;                                // Mobile HP
  }

  function updateCarousel() {
    if (!track) return;
    const cards = track.children;
    const cardsPerView = getCardsPerView();
    const maxIndex = cards.length - cardsPerView;

    if (currentIndex > maxIndex) currentIndex = maxIndex;
    if (currentIndex < 0) currentIndex = 0;

    const cardWidth = cards[0].getBoundingClientRect().width;
    const gap = parseFloat(window.getComputedStyle(track).gap) || 16;
    const moveAmount = (cardWidth + gap) * currentIndex;

    track.style.transform = `translateX(-${moveAmount}px)`;
  }

  if (nextBtn && prevBtn && track) {
    nextBtn.addEventListener('click', () => {
      const cards = track.children;
      const maxIndex = cards.length - getCardsPerView();
      if (currentIndex < maxIndex) {
        currentIndex++;
      } else {
        currentIndex = 0;
      }
      updateCarousel();
    });

    prevBtn.addEventListener('click', () => {
      const cards = track.children;
      const maxIndex = cards.length - getCardsPerView();
      if (currentIndex > 0) {
        currentIndex--;
      } else {
        currentIndex = maxIndex;
      }
      updateCarousel();
    });
  }

  // ==========================================
  // 2. PROGRESS BAR OVERLAY
  // ==========================================
  const scrollContainer = document.querySelector('main') || document.querySelector('.snap-y') || document.documentElement || window;

  function updateProgressBar() {
    let scrollTop, scrollHeight, clientHeight;

    if (scrollContainer === window) {
      scrollTop = window.scrollY || document.documentElement.scrollTop;
      scrollHeight = document.documentElement.scrollHeight;
      clientHeight = window.innerHeight;
    } else {
      scrollTop = scrollContainer.scrollTop;
      scrollHeight = scrollContainer.scrollHeight;
      clientHeight = scrollContainer.clientHeight;
    }

    const totalScroll = scrollHeight - clientHeight;
    const scrolled = totalScroll > 0 ? (scrollTop / totalScroll) * 100 : 0;
    
    const progressBar = document.getElementById('progress-bar');
    if (progressBar) {
      progressBar.style.width = `${scrolled}%`;
    }
  }

  // Bind Event Listener
  if (scrollContainer === window) {
    window.addEventListener('scroll', updateProgressBar);
  } else {
    scrollContainer.addEventListener('scroll', updateProgressBar);
  }

  window.addEventListener('resize', () => {
    updateCarousel();
    updateProgressBar();
  });

  // Jalankan sekali di awal
  updateProgressBar();



  // ==========================================
  // FAQ ACCORDION LOGIC
  // ==========================================
  const faqToggles = document.querySelectorAll('.faq-toggle');

  faqToggles.forEach(button => {
    button.addEventListener('click', () => {
      const item = button.parentElement;
      const content = item.querySelector('.faq-content');
      const icon = item.querySelector('.faq-icon');
      
      const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

      // Tutup semua item lain agar rapi
      document.querySelectorAll('.faq-content').forEach(c => c.style.maxHeight = null);
      document.querySelectorAll('.faq-icon').forEach(i => {
        i.textContent = '+';
      });

      // Toggle item yang diklik
      if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + "px";
        icon.textContent = '✕';
      }
    });
  });
});

// ==========================================
// 3. FUNGSI GANTI FOTO PRODUK
// ==========================================
window.changeProductImage = function (imageSrc, angleLabel, selectedBtn) {
  const mainImg = document.getElementById('main-product-img');
  const badge = document.getElementById('angle-badge');
  const buttons = document.querySelectorAll('.thumb-btn');

  if (mainImg) mainImg.src = imageSrc;
  if (badge) badge.textContent = angleLabel;

  buttons.forEach(btn => {
    btn.classList.remove('border-sky-400', 'opacity-100', 'scale-95');
    btn.classList.add('border-slate-800', 'opacity-60');
  });

  if (selectedBtn) {
    selectedBtn.classList.remove('border-slate-800', 'opacity-60');
    selectedBtn.classList.add('border-sky-400', 'opacity-100', 'scale-95');
  }
};

// ==========================================
// 4. MODAL DROPSHIP & CHECKOUT
// ==========================================
window.openModal = function () {
  const modal = document.getElementById('dropshipModal');
  const box = document.getElementById('dropshipModalBox');
  if (modal && box) {
    modal.classList.remove('opacity-0', 'pointer-events-none');
    box.classList.remove('scale-95');
    box.classList.add('scale-100');
  }
};

window.closeModal = function () {
  const modal = document.getElementById('dropshipModal');
  const box = document.getElementById('dropshipModalBox');
  if (modal && box) {
    modal.classList.add('opacity-0', 'pointer-events-none');
    box.classList.remove('scale-100');
    box.classList.add('scale-95');
  }
};

window.openCheckoutModal = function () {
  const modal = document.getElementById('checkoutModal');
  const box = document.getElementById('modalBox');
  if (modal && box) {
    modal.classList.remove('opacity-0', 'pointer-events-none');
    box.classList.remove('scale-95');
    box.classList.add('scale-100');
  }
};

window.closeCheckoutModal = function () {
  const modal = document.getElementById('checkoutModal');
  const box = document.getElementById('modalBox');
  if (modal && box) {
    modal.classList.add('opacity-0', 'pointer-events-none');
    box.classList.remove('scale-100');
    box.classList.add('scale-95');
  }
};

// Close modal saat klik latar belakang
document.addEventListener('click', (e) => {
  const dropshipModal = document.getElementById('dropshipModal');
  const checkoutModal = document.getElementById('checkoutModal');

  if (e.target === dropshipModal) window.closeModal();
  if (e.target === checkoutModal) window.closeCheckoutModal();
});

