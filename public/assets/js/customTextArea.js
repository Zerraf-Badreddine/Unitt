const textarea = document.querySelector("textarea");
const counterDisplay = document.querySelector(".char-counter");
const maxLength = textarea.getAttribute("maxlength");

function updateCounter() {
  const remaining = maxLength - textarea.value.length;
  counterDisplay.textContent = `${remaining} characters remaining`;

  if (remaining === 0) {
    counterDisplay.style.color = "red";
  } else {
    counterDisplay.style.color = ""; // Reset the color when not at the limit
  }
}

// Update the counter on page load
document.addEventListener("DOMContentLoaded", () => {
  updateCounter();
});

// Listen for input events on the textarea
textarea.addEventListener("input", updateCounter);
