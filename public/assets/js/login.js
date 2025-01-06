const sign_in_btn = document.querySelector("#sign-in-btn");
const sign_up_btn = document.querySelector("#sign-up-btn");
const container = document.querySelector(".container");
const isEmailTaken = document.querySelector("#isEmailTaken");

sign_up_btn.addEventListener("click", () => {
  container.classList.add("sign-up-mode");
});

sign_in_btn.addEventListener("click", () => {
  container.classList.remove("sign-up-mode");
});

if(isEmailTaken!=null){
  sign_up_btn.click();
}

document.addEventListener("DOMContentLoaded", function () {
  const signInForm = document.querySelector(".sign-in-form");
  const signUpForm = document.querySelector(".sign-up-form");

  // regular expressions for validation
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const nameRegex = /^[A-Za-z]+$/; // allows only alphabetic characters

  // validate Login Form
  signInForm.addEventListener("submit", function (e) {
    e.preventDefault(); // prevent form submission for validation
    const emailInput = signInForm.querySelector("input[type='text']");
    const passwordInput = signInForm.querySelector("input[type='password']");
    const errorDiv = signInForm.querySelector(".invalid-in");

    // Reset error message
    errorDiv.style.display = "none";

    if (!emailRegex.test(emailInput.value) || passwordInput.value.length < 6) {
      errorDiv.style.display = "block";
    } else {
      errorDiv.style.display = "none";
      signInForm.submit();
    }
  });

  // Validate Sign-Up Form
  signUpForm.addEventListener("submit", function (e) {
    e.preventDefault(); // Prevent form submission for validation

    // Define each input and associated error p tag
    const firstNameInput = signUpForm.querySelector("input[placeholder=''][type='text']");
    const lastNameInput = signUpForm.querySelectorAll("input[placeholder=''][type='text']")[1];
    const emailInput = signUpForm.querySelector("input[type='email']");
    const passwordInput = signUpForm.querySelector("input[type='password']");
    const userTypeSelected = signUpForm.querySelector("input[name='userType']:checked");

    //find the closet parent that have class checking and get the p tag to indicate the errors
    const firstNameError = firstNameInput.closest(".checking").querySelector("p");
    const lastNameError = lastNameInput.closest(".checking").querySelector("p");
    const emailError = emailInput.closest(".checking").querySelector("p");
    const passwordError = passwordInput.closest(".checking").querySelector("p");

    let isValid = true;

    // Reset error messages
    firstNameError.style.display = "none";
    lastNameError.style.display = "none";
    emailError.style.display = "none";
    passwordError.style.display = "none";

    // Validate first name
    if (!nameRegex.test(firstNameInput.value.trim())) {
      firstNameError.textContent = "only alphabetic characters allowed";
      firstNameError.style.display = "block";
      isValid = false;
    }

    // Validate last name
    if (!nameRegex.test(lastNameInput.value.trim())) {
      lastNameError.textContent = "only alphabetic characters allowed";
      lastNameError.style.display = "block";
      isValid = false;
    }

    // Validate email
    if (!emailRegex.test(emailInput.value)) {
      emailError.textContent = "Invalid email";
      emailError.style.display = "block";
      isValid = false;
    }

    // Validate password length
    if (passwordInput.value.length < 8) {
      passwordError.textContent = "password must be at least 8 characters";
      passwordError.style.display = "block";
      isValid = false;
    }

    // Validate user type selection
    if (!userTypeSelected) {
      const userTypeError = signUpForm.querySelector(".user-type").querySelector("p");
      userTypeError.textContent = "Please select a user type";
      userTypeError.style.display = "block";
      isValid = false;
    }
    if (isValid) {
      signUpForm.submit();
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {

  const universInput = document.querySelector(".dropdown input");
  const universList = document.querySelector(".dropdown-list");
  universInput.addEventListener('focus', () => {
    universList.style.display = "block";
  })

  universInput.addEventListener('blur', () => {
    setTimeout(() => {
      universList.style.display = "none";
    }, 200);
  })

  universList.addEventListener('click', (e) => {
    if (e.target.tagName === "P") {
      universInput.value = e.target.textContent.trim(); // Assign text content
      universList.style.display = "none";
    }
  });

  universInput.addEventListener("input", () => {
    const filter = universInput.value.toLowerCase();
    [...universList.children].forEach((option) => {
      option.style.display = option.textContent.toLowerCase().includes(filter)
        ? "block"
        : "none";
    });
  });
})