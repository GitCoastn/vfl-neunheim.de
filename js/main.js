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
