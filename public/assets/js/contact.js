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
  updateCounter();
});

// Form submission with AJAX
document.getElementById('formpost').addEventListener("submit", async function(event) {
  event.preventDefault();
  const submitButton = document.querySelector(".submit-btn"); // Assuming you have a submit button with id 'submit-btn'

  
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

  if (!isValid) {
    return;
  }
  submitButton.style.pointerEvents = "none"; // Disable clicks on the button
  submitButton.style.opacity = "0.5"; // Apply opacity to indicate it's disabled

  // Create FormData object
  const formData = new FormData();
  formData.append('first_name', firstName.value.trim());
  formData.append('last_name', lastName.value.trim());
  formData.append('phone_number', phoneNumber.value.trim());
  formData.append('sender_email', email.value.trim());
  formData.append('sender_message', message.value.trim());

// In your form submit event listener, modify the try-catch block like this:
try {
  const response = await fetch('../../private/send_email.php', {
    method: 'POST',
    body: formData
  });

  const result = await response.text(); // Get the raw response text
  console.log('Server response:', result); // Log the raw response
  
  try {
      const jsonResult = JSON.parse(result); // Try to parse as JSON
      console.log('Parsed JSON:', jsonResult);
      
      if (jsonResult.success) {
          this.reset();
          updateCounter();
          document.querySelectorAll(".error-message").forEach((error) => {
              error.classList.remove("show-error");
          });
          showPopup();
      } else {
          console.log('Server reported failure:', jsonResult.message);
          showPopupFail();

      }
  } catch (jsonError) {
      console.log('Failed to parse JSON response:', result);
      showPopupFail();
  }
} catch (error) {
  console.error('Fetch Error:', error);
  showPopupFail();
} finally {
  submitButton.style.pointerEvents = "auto"; // Re-enable clicks on the button
submitButton.style.opacity = "1"; // Restore the original opacity
}
});

// Function to show the popup and add background blur
function showPopup() {
  const popup = document.querySelector(".email-succeed");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.add("email-popup-show");
  blurBackground.classList.add("background-blur-show");
}

function showPopupFail() {
  const popup = document.querySelector(".email-fails");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.add("email-popup-show");
  blurBackground.classList.add("background-blur-show");
}

function closePopup() {
  const popup = document.querySelector(".email-succeed");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.remove("email-popup-show");
  blurBackground.classList.remove("background-blur-show");
  console.log("Popup closed");
}

function closePopupFail() {
  const popup = document.querySelector(".email-fails");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.remove("email-popup-show");
  blurBackground.classList.remove("background-blur-show");
  console.log("Popup closed");
}

document.querySelector(".close-popup").addEventListener("click", () => {
  closePopup();
});

document.querySelector(".close-fail-popup").addEventListener("click", () => {
  closePopupFail();
});