function updateCounter() {
  const textarea = document.querySelector(".textarea-field");
  const maxLength = textarea.getAttribute("maxlength");
  const remaining = maxLength - textarea.value.length;
  const counterDisplay = document.querySelector(".char-counter");
  counterDisplay.textContent = `${remaining} characters remaining`;
  if (remaining == 0) {
    counterDisplay.style.color = "red";
  } else {
    counterDisplay.style.color = "";
  }
}

document.addEventListener("DOMContentLoaded", updateCounter);

// form validation

// Function to check if all fields are filled and valid
function validateForm() {
  const firstName = document.querySelector(".name-fields input:nth-child(1)");
  const lastName = document.querySelector(".name-fields input:nth-child(2)");
  const phoneNumber = document.querySelector('input[type="tel"]');
  const email = document.querySelector('input[type="email"]');
  const message = document.querySelector(".textarea-field");

  let isValid = true;

  // Remove previous error messages
  document
    .querySelectorAll(".show-error")
    .forEach((error) => error.classList.remove("show-error"));

  // Validate each field
  if (!firstName.value.trim()) {
    document.querySelector(".first-name-error").classList.add("show-error");
    isValid = false; 
  }
  if (!lastName.value.trim()) {
    document.querySelector(".last-name-error").classList.add("show-error");
    isValid = false;
  }
  if (!phoneNumber.value.trim() || !/^\d{10}$/.test(phoneNumber.value)) {
    document.querySelector(".phone-error").classList.add("show-error");
    isValid = false;
  }
  if (!email.value.trim() || !/\S+@\S+\.\S+/.test(email.value)) {
    document.querySelector(".email-error").classList.add("show-error");
    isValid = false;
  }
  if (!message.value.trim()) {
    document.querySelector(".textarea-error").classList.add("show-error");
    isValid = false;
  }

  // Show popup if all fields are valid
  if (isValid) {
    showPopup();
  }
}

// Function to show the popup and add background blur
function showPopup() {
  const popup = document.querySelector(".email-succeed");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.add("email-popup-show");
  blurBackground.classList.add("background-blur-show");
}

// Event listener for form submission
document.querySelector("form").addEventListener("submit", function (event) {
  event.preventDefault(); // Prevent actual form submission
  validateForm(); // Run validation and show popup if valid
});

function closePopup() {
  const popup = document.querySelector(".email-succeed");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.remove("email-popup-show");
  blurBackground.classList.remove("background-blur-show");
  console.log("Popup closed");
}
// document.querySelector('.close-popup').addEventListener('click', closePopup()); // doesnt work
document.querySelector(".close-popup").addEventListener("click", () => {
  closePopup();
});


