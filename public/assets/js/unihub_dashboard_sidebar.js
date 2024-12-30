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

document.addEventListener("DOMContentLoaded", () => {
  // Handle dynamic button clicks
  // Check URL parameters on page load
const urlParams = new URLSearchParams(window.location.search);
const universityName = urlParams.get('university_name');
if (universityName) {
  const universityCard = document.querySelector(`#${universityName}`);
  if (universityCard) {
    hideUnselectedCards(universityName);
    fetchUniversityDetails(universityName);
  }
}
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
    const Content_wrapper = document.querySelector(".content-wrapper");
    const first_warning = document.querySelector("#first-warning");
    universityCards.forEach((card) => {
      const cardButton = card.querySelector(".card__button");
      if (cardButton.id !== selectedUniversityName) {
        card.style.display = "none"; // Hide unselected cards
      } else {
        card.style.display = "grid"; // Ensure the selected card remains visible
        card.classList.toggle("selected-university-position");
        cardButton.innerHTML = "Selected";
        cardButton.disabled = true;
        Content_wrapper.classList.toggle("content-wrapper-margin");
        first_warning.classList.toggle("hide");
        
      }
    });
  }

  function fetchUniversityDetails(universityName) {
    const encodedName = encodeURIComponent(universityName);
    
    // Update URL without page reload
    window.history.pushState({}, '', `?university_name=${encodedName}`);

    fetch(`./php_req/fetch_university_details.php?university_name=${encodedName}`, {
      method: "GET"
    })
      .then((response) => response.json())
      .then((data) => {
        const universityLogo = data.logo;
        const universityFullName = data.full_name;
        const years = data.years;
        const modules = data.modules;
  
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
          console.error("The fourth item of year in the sidebar doesn't exist!");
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
      .catch((error) => console.error("Error fetching university details:", error));
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const parentContainer = document.querySelector("ul"); // Adjust this selector to match the parent element containing the buttons
  const contentWrapper = document.querySelector(".content-wrapper"); // Adjust this selector to match your content wrapper element

  function checkAndToggleContentWrapper() {
    const selectedYear = parentContainer.querySelector(
      "a.year-button.selected-button"
    );
    const selectedModule = parentContainer.querySelector(
      "a.module-button.selected-button"
    );

    if (selectedYear && selectedModule) {
      const selectedYearName = selectedYear.textContent.trim();
      const selectedModuleName = selectedModule.textContent.trim();
      fetch("./php_req/fetch_cards.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `selectedYear=${encodeURIComponent(
          selectedYearName
        )}&selectedModule=${encodeURIComponent(selectedModuleName)}`,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.error) {
            console.error(data.error);
          } else {
            const scrollContainers =
              document.querySelectorAll(".scroll-container");

            // Loop through each element and remove its content
            scrollContainers.forEach((container) => {
              container.innerHTML = ""; // Clears the inner HTML of the container
            });
            data.forEach((card) => {
              const cardElement = document.createElement("div");
              cardElement.classList.add("card");
              cardElement.setAttribute("data-id", card.cardId);
              cardElement.setAttribute("data-file", card.uploadedFile);
              cardElement.setAttribute("data-type", card.contentType);
              const imgElement = document.createElement("img");
              imgElement.classList.add(card.title.replace(/\s+/g, "_").replace(/[^a-zA-Z0-9_]/g, ""));
              imgElement.src = `../assets/img/${card.title
                .toLowerCase()
                .replace(" ", "_")}.png`;
              imgElement.alt = card.title;
              const textHolder = document.createElement("div");
              textHolder.classList.add("text-holder");
              const textElement = document.createElement("p");
              textElement.textContent = card.title;
              textHolder.appendChild(textElement);

              cardElement.appendChild(imgElement);
              cardElement.appendChild(textHolder);
              const midtermscrollContainer = document.querySelector(
                "#midterms-section-id .scroll-container"
              );
              console.log(midtermscrollContainer);
              const lecturescrollContainer = document.querySelector(
                "#lectures-section-id .scroll-container"
              );
              const worksheetscrollContainer = document.querySelector(
                "#worksheets-section-id .scroll-container"
              );
              const testscrollContainer = document.querySelector(
                "#tests-section-id .scroll-container"
              );
              const examscrollContainer = document.querySelector(
                "#exams-section-id .scroll-container"
              );

              switch (card.contentType) {
                case "Midterm":
                  midtermscrollContainer.appendChild(cardElement);
                  break;
                case "Lecture":
                  lecturescrollContainer.appendChild(cardElement);
                  break;
                case "Worksheet":
                  worksheetscrollContainer.appendChild(cardElement);
                  break;
                case "Test":
                  testscrollContainer.appendChild(cardElement);
                  break;
                case "Exam":
                  examscrollContainer.appendChild(cardElement);
                  break;
                default:
                  console.error("Unknown content type:", card.contentType);
              }
              // Add click event listener to open the PDF when the card is clicked
              cardElement.addEventListener("click", function () {
                const uploadedFileBase64 = cardElement.getAttribute("data-file");
                
                // Decode the base64 file content directly into binary data
                const byteCharacters = atob(uploadedFileBase64);
                const byteArrays = new Uint8Array(byteCharacters.length);
              
                // Convert the base64 string into a byte array
                for (let i = 0; i < byteCharacters.length; i++) {
                  byteArrays[i] = byteCharacters.charCodeAt(i);
                }
              
                // Create a Blob with the proper MIME type for PDF
                const blob = new Blob([byteArrays], { type: "application/pdf" });
              
                // Create a link to open the PDF in a new window
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.target = "_blank";
                link.click();
              });
              
            });
          }
        })
        .catch((error) => {
          console.log("failed to fetch cards:", error);
        });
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
      const module_buttons =
        parentContainer.querySelectorAll("a.module-button");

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
      const module_buttons =
        parentContainer.querySelectorAll("a.module-button");
      module_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
    }

    // Check if a type button is clicked
    else if (e.target && e.target.classList.contains("type-button")) {
      const type_buttons = parentContainer.querySelectorAll("a.type-button");
      type_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
    }
    else if(e.target && e.target.classList.contains("reset-university")) {
      // Reset university cards visibility and buttons
      const universityCards = document.querySelectorAll(".university-card");
      const Content_wrapper = document.querySelector(".content-wrapper");
      const first_warning = document.querySelector("#first-warning");
    
      universityCards.forEach((card) => {
        card.style.display = "grid"; // Show all cards
        const cardButton = card.querySelector(".card__button");
        cardButton.innerHTML = "Select"; // Reset button text
        cardButton.disabled = false; // Re-enable buttons
        
        // Remove the selected position class if it exists
        if (card.classList.contains("selected-university-position")) {
          card.classList.remove("selected-university-position");
        }
      });
    
      // Remove content wrapper margin if it exists
      if (Content_wrapper.classList.contains("content-wrapper-margin")) {
        Content_wrapper.classList.remove("content-wrapper-margin");
      }
    
      // Show the first warning if it's hidden
      if (first_warning.classList.contains("hide")) {
        first_warning.classList.remove("hide");
      }
    
      // Reset sidebar university item
      const sidebarList = document.querySelector("#sidebar ul");
      const thirdListItem = sidebarList.querySelector("li:nth-child(3)");
      if (thirdListItem) {
        thirdListItem.innerHTML = `
          <button class="dropdown-btn">
            <i class="fa-solid fa-building-columns"></i>
            <span>Select University</span>
          </button>
        `;
      }
    
      // Clear years list
      const fourthListItem_Year = sidebarList.querySelector("li:nth-child(4)");
      if (fourthListItem_Year) {
        fourthListItem_Year.querySelector("div").innerHTML = "<li><a>No available years</a></li>";
      }
    
      // Clear modules list
      const sixthListItem_Module = sidebarList.querySelector("li:nth-child(6)");
      if (sixthListItem_Module) {
        sixthListItem_Module.querySelector("div").innerHTML = "<li><a>No available modules</a></li>";
      }
    
      // Remove all selected buttons
      const allButtons = sidebarList.querySelectorAll(".selected-button");
      allButtons.forEach(button => button.classList.remove("selected-button"));
    
      // Hide content wrapper
      Content_wrapper.classList.remove("show-flex");
    
      // Clear all scroll containers
      const scrollContainers = document.querySelectorAll(".scroll-container");
      scrollContainers.forEach(container => {
        container.innerHTML = "";
      });
      window.history.pushState({}, '', window.location.pathname);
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
