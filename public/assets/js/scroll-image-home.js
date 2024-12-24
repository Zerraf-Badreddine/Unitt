document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".image-carousel").forEach((carousel) => {
    const inner = carousel.querySelector(".carousel-inner");
    const images = inner.querySelectorAll("img");
    const prevBtn = carousel.querySelector(".carousel-control.prev");
    const nextBtn = carousel.querySelector(".carousel-control.next");

    if (!inner || images.length === 0 || !prevBtn || !nextBtn) return;

    let currentIndex = 0;

    function updateCarousel() {
      const offset = -currentIndex * 100;
      inner.style.transform = `translateX(${offset}%)`;
    }

    prevBtn.addEventListener("click", (event) => {
      event.preventDefault();
      event.stopPropagation();
      currentIndex = (currentIndex - 1 + images.length) % images.length;
      updateCarousel();
    });

    nextBtn.addEventListener("click", (event) => {
      event.preventDefault();
      event.stopPropagation();
      currentIndex = (currentIndex + 1) % images.length;
      updateCarousel();
    });
  });
});
