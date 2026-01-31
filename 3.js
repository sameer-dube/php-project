// Optional: Pause on hover
const slider = document.querySelector('.slides');
slider.addEventListener('mouseover', () => {
  slider.style.animationPlayState = 'paused';
});
slider.addEventListener('mouseout', () => {
  slider.style.animationPlayState = 'running';
});
