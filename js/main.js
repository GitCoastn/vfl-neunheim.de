'use strict';

// Keep the footer year current without requiring a build step.
const year = document.getElementById('jahr');
if (year) year.textContent = new Date().getFullYear();

// Close the mobile menu after choosing an in-page destination.
document.querySelectorAll('#hauptmenue .nav-link, #hauptmenue .btn').forEach((link) => {
  link.addEventListener('click', () => {
    const menu = document.getElementById('hauptmenue');
    if (menu && menu.classList.contains('show') && window.bootstrap) {
      window.bootstrap.Collapse.getOrCreateInstance(menu).hide();
    }
  });
});

const newsCarousel = document.querySelector('.news-carousel');
if (newsCarousel) {
  const track = newsCarousel.querySelector('.news-track');
  const cards = Array.from(newsCarousel.querySelectorAll('.news-card'));
  const current = newsCarousel.querySelector('.news-current');
  const toggleButton = newsCarousel.querySelector('[data-news-action="toggle"]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let index = 0;
  let hovered = false;
  let focused = false;
  let rotationPaused = reducedMotion.matches;

  const visibleCount = () => window.matchMedia('(max-width: 767.98px)').matches ? 1 : 3;

  const updateRotationButton = () => {
    toggleButton.setAttribute('aria-label', rotationPaused ? 'Automatische Rotation starten' : 'Automatische Rotation pausieren');
    toggleButton.innerHTML = `<i class="fa-solid ${rotationPaused ? 'fa-play' : 'fa-pause'}" aria-hidden="true"></i>`;
  };

  const updateCarousel = () => {
    const cardWidth = cards[0].getBoundingClientRect().width;
    const gap = parseFloat(window.getComputedStyle(track).columnGap);
    const maxIndex = Math.max(0, cards.length - visibleCount());
    index = Math.min(index, maxIndex);
    track.style.transform = `translateX(-${index * (cardWidth + gap)}px)`;
    current.textContent = String(index + 1).padStart(2, '0');

    cards.forEach((card, cardIndex) => {
      const visible = cardIndex >= index && cardIndex < index + visibleCount();
      card.setAttribute('aria-hidden', String(!visible));
      card.inert = !visible;
    });
  };

  const move = (direction) => {
    const maxIndex = Math.max(0, cards.length - visibleCount());
    index = (index + direction + maxIndex + 1) % (maxIndex + 1);
    updateCarousel();
  };

  newsCarousel.querySelector('[data-news-action="previous"]').addEventListener('click', () => move(-1));
  newsCarousel.querySelector('[data-news-action="next"]').addEventListener('click', () => move(1));
  toggleButton.addEventListener('click', () => {
    rotationPaused = !rotationPaused;
    updateRotationButton();
  });
  newsCarousel.addEventListener('pointerenter', () => { hovered = true; });
  newsCarousel.addEventListener('pointerleave', () => { hovered = false; });
  newsCarousel.addEventListener('focusin', () => { focused = true; });
  newsCarousel.addEventListener('focusout', (event) => {
    focused = newsCarousel.contains(event.relatedTarget);
  });
  window.addEventListener('resize', updateCarousel);
  reducedMotion.addEventListener('change', (event) => {
    rotationPaused = event.matches;
    updateRotationButton();
  });

  updateRotationButton();
  updateCarousel();
  window.setInterval(() => {
    if (!rotationPaused && !hovered && !focused && !document.hidden) move(1);
  }, 5000);
}
