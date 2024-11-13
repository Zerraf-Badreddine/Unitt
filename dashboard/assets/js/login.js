const password = document.getElementById("user-pass");
const username = document.getElementById("user-name");
const eye = document.getElementById("eye");
const reset = document.querySelector(".reset");
const form = document.querySelector("form");
const alert = document.querySelector(".alert");

// Display eye icon
password.addEventListener("keyup", () => {
  eye.classList.toggle("fa-eye", password.value !== "");
  if (!password.value) eye.classList.remove("fa-eye-slash");
});

// Toggle password visibility
eye.addEventListener("click", () => {
  if (password.value !== "") {
    const isPassword = password.type === "password";
    password.type = isPassword ? "text" : "password";
    eye.classList.toggle("fa-eye-slash", isPassword);
    eye.classList.toggle("fa-eye", !isPassword);
  }
});

// Reset fields and error classes
reset.addEventListener("click", () => {
  username.value = "";
  password.value = "";
  eye.classList.remove("fa-eye", "fa-eye-slash");
  username.classList.remove("error");
  password.classList.remove("error");
});

// Show alert
function showAlert(message) {
  alert.querySelector("span").textContent = message;
  alert.classList.add("show");
  setTimeout(() => {
    alert.classList.remove("show"), 2000;
  });
}

// Input validation functions
function isEmpty(input) {
  return input.value.trim() === "";
}

function usernameValidation() {
  const usernamePattern = /^[a-zA-Z0-9]{5,12}$/;
  return usernamePattern.test(username.value.trim());
}

function passwordValidation() {
  const passwordPattern = /^[a-zA-Z0-9!@#$%^&*]{6,20}$/;
  return passwordPattern.test(password.value.trim());
}

// Form submission
form.addEventListener("submit", (e) => {
  e.preventDefault();

  username.classList.remove("error");
  password.classList.remove("error");

  if (isEmpty(username) || isEmpty(password)) {
    showAlert("Please fill in all fields");
    username.classList.add("error");
    password.classList.add("error");
  } else if (!usernameValidation()) {
    showAlert("Please enter a valid username");
    username.classList.add("error");
  } else if (!passwordValidation()) {
    showAlert("Please enter a valid password");
    password.classList.add("error");
  } else {
    form.submit();
  }
});
