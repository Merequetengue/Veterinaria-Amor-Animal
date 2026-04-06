
/* js/main.js */

/**
 * Inicializa un carrusel dado un contenedor .carousel
 */
function initCarousel(carouselEl) {
  const track = carouselEl.querySelector('.carousel-track');
  const slides = Array.from(track.querySelectorAll('.slide'));
  const prevBtn = carouselEl.querySelector('.carousel-btn.prev');
  const nextBtn = carouselEl.querySelector('.carousel-btn.next');
  const dots = Array.from(carouselEl.querySelectorAll('.dot'));

  // Índice actual
  let current = slides.findIndex(s => s.classList.contains('is-active'));
  if (current < 0) current = 0;

  // Mostrar slide inicial
  show(current);

  /**
   * Muestra la diapositiva en el índice dado
   */
  function show(index) {
    slides.forEach((s, i) => s.classList.toggle('is-active', i === index));
    dots.forEach((d, i) => d.classList.toggle('is-active', i === index));
    current = index;

    // Si el carrusel pertenece a un grupo, sincroniza los demás
    const group = carouselEl.getAttribute('data-group');
    if (group) syncGroup(group, current, carouselEl);
  }

  // Funciones para avanzar y retroceder
  function next() { show((current + 1) % slides.length); }
  function prev() { show((current - 1 + slides.length) % slides.length); }

  // Eventos de botones
  if (prevBtn) prevBtn.addEventListener('click', prev);
  if (nextBtn) nextBtn.addEventListener('click', next);

  // Eventos en los dots
  dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));

  // Auto-play cada 6 segundos
  setInterval(next, 6000);

  // Exponer API simple en el elemento
  carouselEl._goTo = show;
  carouselEl._getIndex = () => current;
  carouselEl._len = () => slides.length;
}

/**
 * Sincroniza todos los carruseles del mismo grupo con el índice dado
 */
function syncGroup(group, index, sourceEl) {
  const groupCarousels = Array.from(document.querySelectorAll(`.carousel[data-group="${group}"]`));
  groupCarousels.forEach(c => {
    if (c !== sourceEl && typeof c._goTo === 'function') c._goTo(index);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  // Inicializa todos los carruseles presentes en la página
  const carousels = Array.from(document.querySelectorAll('.carousel'));
  carousels.forEach(initCarousel);

  
function initCarousel(carouselEl) {
  const track = carouselEl.querySelector('.carousel-track');
  const slides = Array.from(track.querySelectorAll('.slide'));
  const prevBtn = carouselEl.querySelector('.carousel-btn.prev');
  const nextBtn = carouselEl.querySelector('.carousel-btn.next');
  const dots = Array.from(carouselEl.querySelectorAll('.dot'));

  let current = slides.findIndex(s => s.classList.contains('is-active'));
  if (current < 0) current = 0;

  // Ajusta altura del track según la imagen activa
  function fitTrackToImage(index) {
    const activeSlide = slides[index];
    const img = activeSlide?.querySelector('img');
    if (!img) return;

    const setHeight = () => {
      const containerWidth = track.clientWidth;     // ancho disponible
      const naturalW = img.naturalWidth || img.width;
      const naturalH = img.naturalHeight || img.height;
      if (!naturalW || !naturalH) return;

      const aspect = naturalH / naturalW;
      const targetHeight = Math.round(containerWidth * aspect);
      track.style.height = `${targetHeight}px`;
    };

    if (img.complete) {
      setHeight();
    } else {
      img.addEventListener('load', setHeight, { once: true });
    }
  }

  function show(index) {
    slides.forEach((s, i) => s.classList.toggle('is-active', i === index));
    dots.forEach((d, i) => d.classList.toggle('is-active', i === index));
    current = index;
    fitTrackToImage(index);

    const group = carouselEl.getAttribute('data-group');
    if (group) syncGroup(group, current, carouselEl);
  }

  function next() { show((current + 1) % slides.length); }
  function prev() { show((current - 1 + slides.length) % slides.length); }

  if (prevBtn) prevBtn.addEventListener('click', prev);
  if (nextBtn) nextBtn.addEventListener('click', next);
  dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));

  // Ajustar al cargar y en resize
  show(current);
  window.addEventListener('resize', () => fitTrackToImage(current));

  // Auto-play opcional
  setInterval(next, 6000);

  carouselEl._goTo = show;
  carouselEl._getIndex = () => current;
  carouselEl._len = () => slides.length;
}

document.addEventListener('DOMContentLoaded', () => {
  // 1. Inicializa todos los carruseles
  const carousels = Array.from(document.querySelectorAll('.carousel'));
  carousels.forEach(initCarousel);

  // 2. Comportamiento: seleccionar servicio -> mover carrusel superior
  const servicesPage = document.querySelector('.services-page');
  if (servicesPage) {
    const topCarousel = servicesPage.querySelector('.carousel');
    const cards = Array.from(servicesPage.querySelectorAll('.service-card'));
    cards.forEach(card => {
      const idx = parseInt(card.getAttribute('data-services-target'), 10);
      const trigger = card.querySelector('.select-service') || card;
      trigger.addEventListener('click', () => {
        if (topCarousel && typeof topCarousel._goTo === 'function') {
          topCarousel._goTo(idx);
        }
        // feedback visual
        cards.forEach(c => c.classList.toggle('is-selected', c === card));
      });
      // Accesibilidad con teclado
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          trigger.click();
        }
      });
    });
  }

  // 3. Menú hamburguesa
  const toggle = document.querySelector('.nav-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (toggle && mobileMenu) {
    toggle.addEventListener('click', () => {
      const isOpen = !mobileMenu.hasAttribute('hidden');
      if (isOpen) {
        mobileMenu.setAttribute('hidden', '');
        toggle.setAttribute('aria-expanded', 'false');
      } else {
        mobileMenu.removeAttribute('hidden');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });
  }
});


  // Menú hamburguesa
  const toggle = document.querySelector('.nav-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (toggle && mobileMenu) {
    toggle.addEventListener('click', () => {
      const isOpen = !mobileMenu.hasAttribute('hidden');
      if (isOpen) {
        mobileMenu.setAttribute('hidden', '');
        toggle.setAttribute('aria-expanded', 'false');
      } else {
        mobileMenu.removeAttribute('hidden');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });
  }
});
