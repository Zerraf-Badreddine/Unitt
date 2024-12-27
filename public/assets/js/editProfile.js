const camIcon = document.querySelector(".fa-camera");
const imgInput = document.getElementById("changePic");
camIcon.onclick = () => {
    imgInput.click();
};

imgInput.addEventListener("change", function (event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById("profile-pic").src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    // input fields
    const firstNameInput = document.getElementById("FNAME");
    const lastNameInput = document.getElementById("LNAME");
    const emailInput = document.querySelector("input[name='ContactEmail']");
    const phoneInput = document.querySelector("input[name='Phon_Num']");
    const urlInputs = {
        facebook: document.querySelector("input[name='facebook']"),
        instagram: document.querySelector("input[name='instagram']"),
        github: document.querySelector("input[name='github']"),
        linkedin: document.querySelector("input[name='linkedin']"),
        other: document.querySelector("input[name='other']")
    };

    // regular expressions
    const nameRegex = /^[a-zA-Z\s]+$/; // allows only letters and spaces
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^\d{10,15}$/; // basic validation for 10-15 digits
    const urlPatterns = {
        facebook: /^(https?:\/\/)?(www\.)?facebook\.com\/[A-Za-z0-9._%-=?!]+$/,
        instagram: /^(https?:\/\/)?(www\.)?instagram\.com\/[A-Za-z0-9._%-=?!]+$/,
        github: /^(https?:\/\/)?(www\.)?github\.com\/[A-Za-z0-9._%-=?!]+$/,
        linkedin: /^(https?:\/\/)?(www\.)?linkedin\.com\/in\/[A-Za-z0-9._%-=?!]+$/,
        other: /^(https?:\/\/)?[A-Za-z0-9._%-]+\.[A-Za-z]{2,6}\b([-a-zA-Z0-9()@:%_\+.~#?&//==?!]*)$/
    };

    // validation functions
    function validateName(input, errorMessageElement) {
        if (!nameRegex.test(input.value.trim())) {
            errorMessageElement.textContent = "Invalid name";
            errorMessageElement.style.display = "block";
            return false;
        }
        errorMessageElement.style.display = "none";
        return true;
    }

    function validateSpecificURL(input, pattern, errorMessageElement, platformName) {
        if (input.value.trim() && !pattern.test(input.value.trim())) {
            errorMessageElement.textContent = `Invalid ${platformName} URL`;
            errorMessageElement.style.display = "block";
            return false;
        }
        errorMessageElement.style.display = "none";
        return true;
    }

    function validateEmail(input, errorMessageElement) {
        if (input.value.trim() && !emailRegex.test(input.value.trim())) {
            errorMessageElement.textContent = "Invalid email address";
            errorMessageElement.style.display = "block";
            return false;
        }
        errorMessageElement.style.display = "none";
        return true;
    }

    function validatePhoneNumber(input, errorMessageElement) {
        if (input.value.trim() && !phoneRegex.test(input.value.trim())) {
            errorMessageElement.textContent = "Invalid phone number";
            errorMessageElement.style.display = "block";
            return false;
        }
        errorMessageElement.style.display = "none";
        return true;
    }


    // event listeners for real-time validation
    firstNameInput.addEventListener("input", () => validateName(firstNameInput, firstNameInput.parentElement.nextElementSibling));
    lastNameInput.addEventListener("input", () => validateName(lastNameInput, lastNameInput.parentElement.nextElementSibling));
    emailInput.addEventListener("input", () => validateEmail(emailInput, emailInput.parentElement.nextElementSibling));
    phoneInput.addEventListener("input", () => validatePhoneNumber(phoneInput, phoneInput.parentElement.nextElementSibling));

    // loop through each URL input and validate it based on the specified pattern
    Object.keys(urlInputs).forEach(platform => {
        const input = urlInputs[platform];
        const pattern = urlPatterns[platform];
        input.addEventListener("input", () => validateSpecificURL(input, pattern, input.parentElement.nextElementSibling, platform));
    });

    // form submission event
    form.addEventListener("submit", function (event) {
        let isValid = true;

        // validate each input field
        isValid &= validateName(firstNameInput, firstNameInput.parentElement.nextElementSibling);
        isValid &= validateName(lastNameInput, lastNameInput.parentElement.nextElementSibling);
        isValid &= validateEmail(emailInput, emailInput.parentElement.nextElementSibling);
        isValid &= validatePhoneNumber(phoneInput, phoneInput.parentElement.nextElementSibling);

        // validate each URL based on its specific platform
        Object.keys(urlInputs).forEach(platform => {
            isValid &= validateSpecificURL(urlInputs[platform], urlPatterns[platform], urlInputs[platform].parentElement.nextElementSibling, platform);
        });

        if (isValid) {
            form.submit(); // only submit if all validations pass
        }
        else {
            event.preventDefault(); // Prevent form submission if invalid
        }
    });
});
