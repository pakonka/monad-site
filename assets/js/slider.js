function initSlider() {
  const slides = document.querySelectorAll(".hero-slider .slide");

  if (!slides.length) return;

  let current = 0;

  setInterval(() => {
    slides[current].classList.remove("active");

    current = (current + 1) % slides.length;

    slides[current].classList.add("active");
  }, 5000);
}
