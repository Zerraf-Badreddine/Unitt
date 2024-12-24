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

// function show_lectures() {
//   const sections = document.querySelectorAll("section");
//   sections.forEach((section)=>
//   {
//     if(!section.classList.contains("hide")) {
//       section.classList.toggle("hide");
//     }
//   });
//   const lecture_section = document.getElementById("lectures-section-id");
//   lecture_section.classList.remove("hide");
//   const type_buttons = document.querySelectorAll(".type-button");
//   type_buttons.forEach((type_button)=>
//   {
//     type_button.classList.remove("selected-button");
//   });
//   const lecture_button = document.getElementById("lecture-button");
//   lecture_button.classList.add("selected-button");
// }

// function show_worksheets() {
//   const sections = document.querySelectorAll("section");
//   sections.forEach((section)=>
//   {
//     if(!section.classList.contains("hide")) {
//       section.classList.toggle("hide");
//     }
//   });
//   const worksheet_section = document.getElementById("worksheets-section-id");
//   worksheet_section.classList.remove("hide");
//   const type_buttons = document.querySelectorAll(".type-button");
//   type_buttons.forEach((type_button)=>
//   {
//     type_button.classList.remove("selected-button");
//   });
//   const worksheet_button = document.getElementById("worksheet-button");
//   worksheet_button.classList.add("selected-button");
// }

// function show_exams() {
//   const sections = document.querySelectorAll("section");
//   sections.forEach((section)=>
//   {
//     if(!section.classList.contains("hide")) {
//       section.classList.toggle("hide");
//     }
//   });
//   const exam_section = document.getElementById("exams-section-id");
//   exam_section.classList.remove("hide");
//   const type_buttons = document.querySelectorAll(".type-button");
//   type_buttons.forEach((type_button)=>
//   {
//     type_button.classList.remove("selected-button");
//   });
//   const exam_button = document.getElementById("exam-button");
//   exam_button.classList.add("selected-button");
// }
// function show_tests () {
//   const sections = document.querySelectorAll("section");
//   sections.forEach((section)=>
//   {
//     if(!section.classList.contains("hide")) {
//       section.classList.toggle("hide");
//     }
//   });
//   const test_section = document.getElementById("tests-section-id");
//   test_section.classList.remove("hide");
//   const type_buttons = document.querySelectorAll(".type-button");
//   type_buttons.forEach((type_button)=>
//   {
//     type_button.classList.remove("selected-button");
//   });
//   const test_button = document.getElementById("test-button");
//   test_button.classList.add("selected-button");
// }

// function show_midterms() {
//   const sections = document.querySelectorAll("section");
//   sections.forEach((section)=>
//   {
//     if(!section.classList.contains("hide")) {
//       section.classList.toggle("hide");
//     }
//   });
//   const midterm_section = document.getElementById("midterms-section-id");
//   midterm_section.classList.remove("hide");
//   const type_buttons = document.querySelectorAll(".type-button");
//   type_buttons.forEach((type_button)=>
//   {
//     type_button.classList.remove("selected-button");
//   });
//   const midterm_button = document.getElementById("midterm-button");
//   midterm_button.classList.add("selected-button");
// };

// document.addEventListener("DOMContentLoaded", function() {

// });
// document.addEventListener("DOMContentLoaded", function () {
//   const reset_university_button = document.querySelector("#sidebar ul li:nth-child(3) i");

//   if (reset_university_button) { // Check if the element exists
//     reset_university_button.addEventListener("click", (e) => {
//       console.log("button clicked to remove university");
//       const selected_university = document.querySelector("#sidebar ul li:nth-child(3)");
//       selected_university.classList.add("hide-list");
//     });
//   }
// });

document.addEventListener("DOMContentLoaded", () => {
  // Handle dynamic button clicks
  const universityButtons = document.querySelectorAll(
    ".university-card .card__button"
  );

  universityButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      const universityName = e.target.id; // Get the university name from the button's id
      hideUnselectedCards(universityName); // Hide other cards
      fetchUniversityDetails(universityName);
    });
  });

  function hideUnselectedCards(selectedUniversityName) {
    const universityCards = document.querySelectorAll(".university-card");
    universityCards.forEach((card) => {
      const cardButton = card.querySelector(".card__button");
      if (cardButton.id !== selectedUniversityName) {
        card.style.display = "none"; // Hide unselected cards
      } else {
        card.style.display = "grid"; // Ensure the selected card remains visible
        cardButton.innerHTML = "Selected";
        cardButton.disabled = true;
      }
    });
  }

  function fetchUniversityDetails(universityName) {
    fetch("./php_req/fetch_university_details.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded", // Set content type to URL encoded
      },
      body: `university_name=${encodeURIComponent(universityName)}`, // Send university name in the body
    })
      .then((response) => response.json())
      .then((data) => {
        const universityLogo = data.logo; // Assume response contains a base64 string
        const universityFullName = data.full_name;
        const years = data.years; // Array of years
        const modules = data.modules;

        // Update the sidebar with the selected university's name and logo
        const sidebarList = document.querySelector("#sidebar ul");
        const thirdListItem = sidebarList.querySelector("li:nth-child(3)");

        if (thirdListItem) {
          thirdListItem.innerHTML = `
          <button class="dropdown-btn">
            <img src="data:image/png;base64,${universityLogo}" width="24px" height="24px" draggable="false" />
            <span>${universityName}</span>
            <i class="reset-university fa-solid fa-xmark"></i>
          </button>
        `;
        } else {
          console.error("The third item in the list doesn't exist!");
        }

        // Update the fourth item with the years
        const sideBar = document.querySelector("#sidebar ul");
        const fourthListItem_Year = sideBar.querySelector("li:nth-child(4)");

        if (fourthListItem_Year) {
          if (years.length != 0) {
            fourthListItem_Year.querySelector("div").innerHTML = "";
            for (let i = 0; i < years.length; i++) {
              fourthListItem_Year.querySelector(
                "div"
              ).innerHTML += `<li><a class="year-button">${years[i]}</a></li>\n`;
            }
          } else {
            fourthListItem_Year.querySelector("div").innerHTML =
              "<li><a>No available years</a></li>";
          }
        } else {
          console.error(
            "The fourth item of year in the sidebar doesn't exist!"
          );
        }

        const sixthListItem_Module = sidebar.querySelector("li:nth-child(6)");
        if (sixthListItem_Module) {
          if (modules.length != 0) {
            sixthListItem_Module.querySelector("div").innerHTML = "";
            for (let i = 0; i < modules.length; i++) {
              sixthListItem_Module.querySelector(
                "div"
              ).innerHTML += `<li><a class=" ${modules[i].year_name} module-button">${modules[i].module_name}</a></li>\n`;
            }
          } else {
            sixthListItem_Module.querySelector("div").innerHTML =
              "<li><a>No available modules</a></li>\n";
          }
        } else {
          console.error("6th item list of module in the sidebar doesnt exist ");
        }
      })
      .catch((error) =>
        console.error("Error fetching university details:", error)
      );
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const parentContainer = document.querySelector("ul"); // Adjust this selector to match the parent element containing the buttons
  const contentWrapper = document.querySelector(".content-wrapper"); // Adjust this selector to match your content wrapper element

  function checkAndToggleContentWrapper() {
    const selectedYear = parentContainer.querySelector("a.year-button.selected-button");
    const selectedModule = parentContainer.querySelector("a.module-button.selected-button");

    if (selectedYear && selectedModule) {
      contentWrapper.classList.add("show-flex");
    } else {
      contentWrapper.classList.remove("show-flex");
    }
  }

  parentContainer.addEventListener("click", function (e) {
    // Check if a year button is clicked
    if (e.target && e.target.classList.contains("year-button")) {
      const year_buttons = parentContainer.querySelectorAll("a.year-button");
      year_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
    
      const selectedYear = e.target.textContent; // Get the text content of the clicked year button
      const module_buttons = parentContainer.querySelectorAll("a.module-button");
    
      // Loop through all modules and show/hide based on the selected year
      module_buttons.forEach((module) => {
        if (module.classList.contains(selectedYear)) {
          module.parentElement.classList.toggle("show-block"); // Show the module if it matches the selected year
        } else {
          module.parentElement.classList.toggle("hide"); // Hide the module if it doesn't match
        }
      });
    }
    

    // Check if a module button is clicked
    else if (e.target && e.target.classList.contains("module-button")) {
      const module_buttons = parentContainer.querySelectorAll("a.module-button");
      module_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
    }

    // Check if a type button is clicked
    else if (e.target && e.target.classList.contains("type-button")) {
      const type_buttons = parentContainer.querySelectorAll("a.type-button");
      type_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
    }

    // Check conditions after every interaction
    checkAndToggleContentWrapper();
  });
});




  // this is to save state of previous elected year and module if we change session will come back to this soon
  // // Check if a year is already selected from sessionStorage and apply the selected class
  // const selectedYear = sessionStorage.getItem('selected_year');
  // if (selectedYear) {
  //   const year_buttons = parentContainer.querySelectorAll("a.year-button");
  //   year_buttons.forEach(btn => {
  //     if (btn.textContent === selectedYear) {
  //       btn.classList.add("selected-button"); // Reapply the selected class if the button matches
  //     }
  //   });
  //   console.log("Previously selected year:", selectedYear);
  // }

  // // Check if a module is already selected from sessionStorage and apply the selected class
  // const selectedModule = sessionStorage.getItem('selected_module');
  // if (selectedModule) {
  //   const module_buttons = parentContainer.querySelectorAll("a.module-button");
  //   module_buttons.forEach(btn => {
  //     if (btn.textContent === selectedModule) {
  //       btn.classList.add("selected-button"); // Reapply the selected class if the button matches
  //     }
  //   });
  //   console.log("Previously selected module:", selectedModule);
  // }
