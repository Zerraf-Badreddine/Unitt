const password = document.getElementById("user-pass");
const username = document.getElementById("user-name");
const eye = document.getElementById("eye");
const reset = document.querySelector(".reset");


// Display eye icon
password.addEventListener("keyup", () => {
  if (password.value !== "") {
    eye.classList.add("fa-eye");
  } else {
    eye.classList.remove("fa-eye");
    eye.classList.remove("fa-eye-slash");
  }
});

// Toggle password visibility
eye.addEventListener("click", () => {
  if (password.value !== "") {
    if (password.type === "password") {
      password.type = "text";
      eye.classList.remove("fa-eye");
      eye.classList.add("fa-eye-slash");
    } else {
      password.type = "password";
      eye.classList.remove("fa-eye-slash");
      eye.classList.add("fa-eye");
    }
  }
});

// Reset fields
reset.addEventListener("click", () => {
  username.value = "";
  password.value = "";
  eye.classList.remove("fa-eye");
  eye.classList.remove("fa-eye-slash");
});

// Alert Effect
function showAlert()
{
  const alert = document.querySelector(".alert");
  alert.classList.add("show");

  setTimeout(() => {
    alert.classList.remove("show");
  }, 2000);
}

// const submit = document.querySelector(".submit");
// submit.addEventListener("click", () =>
// {
//   showAlert();
// })

document.body.addEventListener("keydown", (e) => {
  if (e.key === "Enter") {
    const submit = document.querySelector(".submit");
    submit.click();
  }
});