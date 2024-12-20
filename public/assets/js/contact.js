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

// Function to validate each field individually
function validateField(field, errorSelector, validationFn) {
  const errorElement = document.querySelector(errorSelector);
  if (validationFn(field.value.trim())) {
    errorElement.classList.remove("show-error");
  } else {
    errorElement.classList.add("show-error");
  }
}

// Define validation functions for individual fields
const validations = {
  firstName: (value) => value.length > 0,
  lastName: (value) => value.length > 0,
  phoneNumber: (value) => /^(05|06|07)\d{8}$/.test(value),
  email: (value) => /\S+@\S+\.\S+/.test(value),
  message: (value) => value.length >= 50,
};

// Event listeners for live validation
document.querySelector(".name-fields input:nth-child(1)").addEventListener("input", (e) => {
  validateField(e.target, ".first-name-error", validations.firstName);
});
document.querySelector(".name-fields input:nth-child(2)").addEventListener("input", (e) => {
  validateField(e.target, ".last-name-error", validations.lastName);
});
document.querySelector('input[type="tel"]').addEventListener("input", (e) => {
  validateField(e.target, ".phone-number-error", validations.phoneNumber);
});
document.querySelector('input[type="email"]').addEventListener("input", (e) => {
  validateField(e.target, ".email-error", validations.email);
});
document.querySelector(".textarea-field").addEventListener("input", (e) => {
  validateField(e.target, ".textarea-error", validations.message);
  updateCounter(); // Update the character counter live
});

// Form submission validation (final check for all fields)
document.querySelector("form").addEventListener("submit", function (event) {
  event.preventDefault(); // Prevent actual form submission
  const firstName = document.querySelector(".name-fields input:nth-child(1)");
  const lastName = document.querySelector(".name-fields input:nth-child(2)");
  const phoneNumber = document.querySelector('input[type="tel"]');
  const email = document.querySelector('input[type="email"]');
  const message = document.querySelector(".textarea-field");

  let isValid = true;

  // Validate all fields
  if (!validations.firstName(firstName.value)) {
    document.querySelector(".first-name-error").classList.add("show-error");
    isValid = false;
  }
  if (!validations.lastName(lastName.value)) {
    document.querySelector(".last-name-error").classList.add("show-error");
    isValid = false;
  }
  if (!validations.phoneNumber(phoneNumber.value)) {
    document.querySelector(".phone-number-error").classList.add("show-error");
    isValid = false;
  }
  if (!validations.email(email.value)) {
    document.querySelector(".email-error").classList.add("show-error");
    isValid = false;
  }
  if (!validations.message(message.value)) {
    document.querySelector(".textarea-error").classList.add("show-error");
    isValid = false;
  }

  // Show popup if all fields are valid
  if (isValid) {
    showPopup();
  }
});

// Event listener for form submission
document.querySelector("form").addEventListener("submit", function (event) {
  event.preventDefault(); // Prevent actual form submission
  validateForm(); // Run validation and show popup if valid
});

// Function to show the popup and add background blur
function showPopup() {
  const popup = document.querySelector(".email-succeed");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.add("email-popup-show");
  blurBackground.classList.add("background-blur-show");
  // Reset all fields
  document.querySelectorAll("input, textarea").forEach((field) => {
    field.value = "";
  });
  document.querySelector("form").reset();
  // Remove all error messages
  document.querySelectorAll(".error-message").forEach((error) => {
    error.classList.remove("show-error");
  });
  // Reset character counter
  updateCounter();
}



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


