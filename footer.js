let lastScrollTop = 0;
const footer = document.getElementById('site-footer');

window.addEventListener('scroll', () => {
  let currentScroll = window.scrollY;

  if (currentScroll < lastScrollTop) {
    // Scrolling up
    footer.classList.add('footer-hidden');
  } else {
    // Scrolling down
    footer.classList.remove('footer-hidden');
  }

  lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
});
