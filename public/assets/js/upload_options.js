document.addEventListener("DOMContentLoaded", function () {
  const universityInput = document.getElementById("university");
  const universityList = document.getElementById("universityList");
  const yearInput = document.getElementById("year");
  const yearList = document.getElementById("yearList");
  const moduleInput = document.getElementById("module");
  const moduleList = document.getElementById("moduleList");
  const typeInput = document.getElementById("type");
  const typeList = document.getElementById("typeList");
  console.log(moduleInput, moduleList, typeInput, typeList);
  function toggleDropdown(input, list) {
    input.addEventListener("focus", () => {
      list.style.display = "block";
    });
    input.addEventListener("blur", () => {
      setTimeout(() => (list.style.display = "none"), 150);
    });
    input.addEventListener("input", () => {
      const filter = input.value.toLowerCase();
      [...list.children].forEach((option) => {
        option.style.display = option.textContent.toLowerCase().includes(filter)
          ? "block"
          : "none";
      });
    });
    list.addEventListener("click", (e) => {
      if (e.target.tagName === "P") {
        input.value = e.target.textContent;
        list.style.display = "none";
      }
    });
  }
  console.log(moduleInput, moduleList, type, typeList);
  toggleDropdown(universityInput, universityList);
  toggleDropdown(yearInput, yearList);
  toggleDropdown(moduleInput, moduleList);
  toggleDropdown(typeInput, typeList);
});
document.addEventListener("DOMContentLoaded", function () {
  const moduleDropdown = document.getElementById("module");
  const typeDropdown = document.getElementById("type");
  const universityDropdown = document.getElementById("university");
  const yearDropdown = document.getElementById("year");
  const firstButton = document.querySelector(".button a.next-button");
  const secondButton = document.querySelectorAll(".button a.next-button")[1];

  // Initially hide module and type dropdowns, their labels, and the second button
  moduleDropdown.style.display = "none";
  typeDropdown.style.display = "none";
  moduleDropdown.previousElementSibling.style.display = "none";
  typeDropdown.previousElementSibling.style.display = "none";
  secondButton.style.display = "none";

  firstButton.addEventListener("click", function (event) {
    event.preventDefault();
    // Hide the first button and show the second button
    firstButton.style.display = "none";
    secondButton.style.display = "block";
    // Show module and type dropdowns and their labels
    moduleDropdown.style.display = "block";
    typeDropdown.style.display = "block";
    moduleDropdown.previousElementSibling.style.display = "block";
    typeDropdown.previousElementSibling.style.display = "block";
    // Hide university and year dropdowns and their labels
    universityDropdown.style.display = "none";
    yearDropdown.style.display = "none";
    universityDropdown.previousElementSibling.style.display = "none";
    yearDropdown.previousElementSibling.style.display = "none";
  });
});

document.querySelector('.my-button').addEventListener('click', function () {
  const popup = document.querySelector('.form-container');
  popup.classList.toggle('show-upload-form-popup');
});


document.querySelector('.exit').addEventListener('click', function () {
  console.log('exit clicked');
  const popup = document.querySelector('.form-container');
  const blur = document.querySelector('.background-blur');
  popup.classList.remove('show-upload-form-popup'); // Hides the popup
  blur.classList.remove('background-blur-show'); // Hides the blur

});

z