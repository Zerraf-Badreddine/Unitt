const toggleButton = document.getElementById("toggle-btn");
const sidebar = document.getElementById("sidebar");

function toggleSidebar() {
  sidebar.classList.toggle("close");
  toggleButton.classList.toggle("rotate");

  closeAllSubMenus();
}

function toggleSubMenu(button) {
  if (!button.nextElementSibling.classList.contains("show")) {
    closeAllSubMenus();
  }

  button.nextElementSibling.classList.toggle("show");
  button.classList.toggle("rotate");

  if (sidebar.classList.contains("close")) {
    sidebar.classList.toggle("close");
    toggleButton.classList.toggle("rotate");
  }
}

function closeAllSubMenus() {
  Array.from(sidebar.getElementsByClassName("show")).forEach((ul) => {
    ul.classList.remove("show");
    ul.previousElementSibling.classList.remove("rotate");
  });
}

function openPopup() {
  const modal = document.getElementById("university-popup");
  modal.style.display = "block";
  modal.querySelector(".close-button").focus(); // Focus on close button
}

document.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    closePopup();
  }
});

function closePopup() {
  document.getElementById("university-popup").style.display = "none";
}

function selectUniversity(universityName) {
  document.querySelector(
    "main div h2"
  ).textContent = `Selected: ${universityName}`;
  closePopup();
}

document.querySelector(".my-button").addEventListener("click", function () {
  const form_popup = document.querySelector(".form-container");
  const file_popup = document.querySelector(".file-form-container");
  const blur = document.querySelector(".background-blur");
  form_popup.classList.toggle("show-upload-form-popup");
  file_popup.classList.toggle("show-inline-block");
  blur.classList.toggle("background-blur-show");
});

function toggle_first_year() {
  const year_buttons = document.querySelectorAll(".year-button");
  year_buttons.forEach((year) => {
    year.classList.remove("selected-button");
  });
  const first_year_button = document.getElementById("first-year-button");
  first_year_button.classList.add("selected-button");

  const _1st_year_modules = document.querySelectorAll(".first-year-module");
  _1st_year_modules.forEach((module) => {
    module.classList.remove("hide");
  });
  const _2nd_year_modules = document.querySelectorAll(".second-year-module");
  _2nd_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _3rd_year_modules = document.querySelectorAll(".third-year-module");
  _3rd_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _4th_year_modules = document.querySelectorAll(".forth-year-module");
  _4th_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });
}

function toggle_second_year() {
  const year_buttons = document.querySelectorAll(".year-button");
  year_buttons.forEach((year) => {
    year.classList.remove("selected-button");
  });
  const second_year_button = document.getElementById("second-year-button");
  second_year_button.classList.add("selected-button");

  const _2nd_year_modules = document.querySelectorAll(".second-year-module");
  _2nd_year_modules.forEach((module) => {
    module.classList.remove("hide");
  });
  const _1st_year_modules = document.querySelectorAll(".first-year-module");
  _1st_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _3rd_year_modules = document.querySelectorAll(".third-year-module");
  _3rd_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _4th_year_modules = document.querySelectorAll(".forth-year-module");
  _4th_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });
}

function toggle_third_year() {
  const year_buttons = document.querySelectorAll(".year-button");
  year_buttons.forEach((year) => {
    year.classList.remove("selected-button");
  });
  const third_year_button = document.getElementById("third-year-button");
  third_year_button.classList.add("selected-button");

  const _3rd_year_modules = document.querySelectorAll(".third-year-module");
  _3rd_year_modules.forEach((module) => {
    module.classList.remove("hide");
  });
  const _2nd_year_modules = document.querySelectorAll(".second-year-module");
  _2nd_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _1st_year_modules = document.querySelectorAll(".first-year-module");
  _1st_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _4th_year_modules = document.querySelectorAll(".forth-year-module");
  _4th_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });
}

function toggle_forth_year() {
  const year_buttons = document.querySelectorAll(".year-button");
  year_buttons.forEach((year) => {
    year.classList.remove("selected-button");
  });
  const forth_year_button = document.getElementById("forth-year-button");
  forth_year_button.classList.add("selected-button");

  const _4th_year_modules = document.querySelectorAll(".forth-year-module");
  _4th_year_modules.forEach((module) => {
    module.classList.remove("hide");
  });
  const _2nd_year_modules = document.querySelectorAll(".second-year-module");
  _2nd_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _3rd_year_modules = document.querySelectorAll(".third-year-module");
  _3rd_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });

  const _1st_year_modules = document.querySelectorAll(".first-year-module");
  _1st_year_modules.forEach((module) => {
    if (!module.classList.contains("hide")) {
      module.classList.toggle("hide");
    }
  });
}

function show_lectures() {
  const sections = document.querySelectorAll("section");
  sections.forEach((section)=>
  {
    if(!section.classList.contains("hide")) {
      section.classList.toggle("hide");
    }
  });
  const lecture_section = document.getElementById("lectures-section-id");
  lecture_section.classList.remove("hide");
  const type_buttons = document.querySelectorAll(".type-button");
  type_buttons.forEach((type_button)=>
  {
    type_button.classList.remove("selected-button");
  });
  const lecture_button = document.getElementById("lecture-button");
  lecture_button.classList.add("selected-button");
}

function show_worksheets() {
  const sections = document.querySelectorAll("section");
  sections.forEach((section)=>
  {
    if(!section.classList.contains("hide")) {
      section.classList.toggle("hide");
    }
  });
  const worksheet_section = document.getElementById("worksheets-section-id");
  worksheet_section.classList.remove("hide");
  const type_buttons = document.querySelectorAll(".type-button");
  type_buttons.forEach((type_button)=>
  {
    type_button.classList.remove("selected-button");
  });
  const worksheet_button = document.getElementById("worksheet-button");
  worksheet_button.classList.add("selected-button");
}

function show_exams() {
  const sections = document.querySelectorAll("section");
  sections.forEach((section)=>
  {
    if(!section.classList.contains("hide")) {
      section.classList.toggle("hide");
    }
  });
  const exam_section = document.getElementById("exams-section-id");
  exam_section.classList.remove("hide");
  const type_buttons = document.querySelectorAll(".type-button");
  type_buttons.forEach((type_button)=>
  {
    type_button.classList.remove("selected-button");
  });
  const exam_button = document.getElementById("exam-button");
  exam_button.classList.add("selected-button");
}
function show_tests () {
  const sections = document.querySelectorAll("section");
  sections.forEach((section)=>
  {
    if(!section.classList.contains("hide")) {
      section.classList.toggle("hide");
    }
  });
  const test_section = document.getElementById("tests-section-id");
  test_section.classList.remove("hide");
  const type_buttons = document.querySelectorAll(".type-button");
  type_buttons.forEach((type_button)=>
  {
    type_button.classList.remove("selected-button");
  });
  const test_button = document.getElementById("test-button");
  test_button.classList.add("selected-button");
}

function show_midterms() {
  const sections = document.querySelectorAll("section");
  sections.forEach((section)=>
  {
    if(!section.classList.contains("hide")) {
      section.classList.toggle("hide");
    }
  });
  const midterm_section = document.getElementById("midterms-section-id");
  midterm_section.classList.remove("hide");
  const type_buttons = document.querySelectorAll(".type-button");
  type_buttons.forEach((type_button)=>
  {
    type_button.classList.remove("selected-button");
  });
  const midterm_button = document.getElementById("midterm-button");
  midterm_button.classList.add("selected-button");
}
