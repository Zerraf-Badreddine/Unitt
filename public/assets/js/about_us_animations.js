document.addEventListener("DOMContentLoaded", function () {
  // Apply ScrollReveal to individual components inside .frame1
  // ScrollReveal().reveal(".title", {
  //   origin: "top",
  //   distance: "20px",
  //   duration: 1000,
  //   easing: "ease-in-out",
  //   reset: false,
  //   delay: 200, // Trigger when 90% of the element is visible
  // });

  ScrollReveal().reveal(".description", {
    origin: "left",
    distance: "50px",
    duration: 1000,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  ScrollReveal().reveal(".seemore-button", {
    origin: "left",
    distance: "50px",
    duration: 1000,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  ScrollReveal().reveal("#logo", {
    origin: "right",
    distance: "50px",
    duration: 1000,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  // Animations for other sections remain the same
  ScrollReveal().reveal(".standfor", {
    origin: "bottom",
    distance: "50px",
    duration: 1000,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  ScrollReveal().reveal(".mission-container", {
    origin: "right",
    distance: "100px",
    duration: 1200,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  ScrollReveal().reveal(".vision-container", {
    origin: "left",
    distance: "100px",
    duration: 1200,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  ScrollReveal().reveal(".offer-container", {
    origin: "bottom",
    distance: "80px",
    duration: 1200,
    easing: "ease-in-out",
    reset: false,
    delay: 200,
  });

  // Apply ScrollReveal to the list items one by one
  ScrollReveal().reveal(".offer-list li", {
    interval: 300, // Delay between each reveal (in milliseconds)
    origin: "bottom", // The direction from which the element will appear
    distance: "30px", // The distance the element will move while revealing
    duration: 800, // Duration of the reveal animation
    easing: "ease-in-out", // Easing function for the animation
    reset: false, // Don't reset the animation on scroll
    delay: 200, // Only trigger when 90% of the element is visible
  });

  ScrollReveal().reveal('.card', {
    interval: 200, // Delay between each reveal (in milliseconds)
    distance: '50px', // Distance to move the element while revealing
    duration: 600, // Duration of the reveal animation
    easing: 'ease-in-out', // Easing function for the animation
    origin: 'bottom', // Direction from which the element will appear
    delay: 500, // Only trigger when 90% of the element is visible
  });
});
