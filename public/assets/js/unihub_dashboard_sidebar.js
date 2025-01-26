const toggleButton = document.getElementById("toggle-btn");
const sidebar = document.getElementById("sidebar");

function toggleSidebar() {
  sidebar.classList.toggle("close");
  toggleButton.classList.toggle("rotate");
  closeAllSubMenus();
}

function toggleSubMenu(button) {
  // Wait for the next sibling to be available
  setTimeout(() => {
    if (button && button.nextElementSibling) {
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
  }, 0);
}

function closeAllSubMenus() {
  Array.from(sidebar.getElementsByClassName("show")).forEach((ul) => {
    ul.classList.remove("show");
    ul.previousElementSibling.classList.remove("rotate");
  });
}

var spinnerTimeout;

function showSpinner() {
  clearTimeout(spinnerTimeout); // Clear previous timeout if any
  const spinner = document.getElementById("loadingSpinner");
  spinner.style.display = "flex"; // Show spinner
}

function hideSpinner() {
  const spinner = document.getElementById("loadingSpinner");
  spinnerTimeout = setTimeout(() => {
    spinner.style.display = "none"; // Hide spinner after a slight delay
  }, 300); // Delay to avoid abrupt hiding
}

document.addEventListener("DOMContentLoaded", () => {
  // Handle dynamic button clicks
  // Check URL parameters on page load
  const urlParams = new URLSearchParams(window.location.search);
  const universityName = urlParams.get("university_name");
  if (universityName) {
    const universityCard = document.querySelector(`#${universityName}`);
    if (universityCard) {
      hideUnselectedCards(universityName);
      fetchUniversityDetails(universityName);
      setTimeout(() => {
        const yearButton = document.querySelector("#year-button-wanted");
        if (yearButton) {
          toggleSubMenu(yearButton);
          console.log("Year button submenu toggled");
        }
      }, 800);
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
      setTimeout(() => {
        const yearButton = document.querySelector("#year-button-wanted");
        if (yearButton) {
          // Check if nearest ul has class show
          const nearestUl = yearButton.nextElementSibling;
          if (nearestUl && nearestUl.classList.contains("show")) {
            console.log("Year button submenu already open");
            return; // Do nothing if ul already has show class
          }
          toggleSubMenu(yearButton);
          console.log("Year button submenu toggled");
        }
      }, 1500);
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
  async function isLoggedIn() {
    try {
      const response = await fetch("./php_req/check_login_status.php", {
        method: "GET",
      });
      const result = await response.json();
      return result.loggedIn;
    } catch (error) {
      console.error("Error checking login status:", error);
      return false;
    }
  }
  async function checkIfPinnable(universityName) {
    try {
      // Sending a request to check_is_pinnable.php with the university name
      const response = await fetch("./php_req/check_is_pinnable.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ universityName }), // Send the university name in the request body
      });

      const result = await response.json(); // Assuming the server returns a JSON response
      if (result.success) {
        console.log("University is pinnable.");
        return true; // Success
      } else {
        console.log("University cannot be pinned:", result.message);
        return false; // Failure
      }
    } catch (error) {
      console.error("Error:", error);
      return false; // Failure due to error
    }
  }

  async function fetchUniversityDetails(universityName) {
    const encodedName = encodeURIComponent(universityName);

    // Update URL without page reload
    window.history.pushState({}, "", `?university_name=${encodedName}`);

    try {
      const response = await fetch(
        `./php_req/fetch_university_details.php?university_name=${encodedName}`,
        {
          method: "GET",
        }
      );
      const data = await response.json();

      const universityLogo = data.logo;
      const universityFullName = data.full_name;
      const years = data.years;
      const modules = data.modules;

      const sidebarList = document.querySelector("#sidebar ul");
      const thirdListItem = sidebarList.querySelector("li:nth-child(3)");
      const isPinnable = await checkIfPinnable(universityName);

      if (thirdListItem && isPinnable) {
        thirdListItem.innerHTML = `
        
        <button class="dropdown-btn">
        <div class="image-container">
          <img src="data:image/png;base64,${universityLogo}" width="24px" height="24px" draggable="false" />
          </div>
          <span>${universityName}</span>
              <div class="pin-wrapper" style="padding: 1.5px;">
          ${
            (await isLoggedIn())
              ? `
          <svg class="pin-university" title="Pin this university" width="18px" height="18px" aria-hidden="true" data-prefix="far" data-icon="thumbtack" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="svg-inline--fa fa-thumbtack fa-w-12 fa-7x">
            <path fill="currentColor" d="M306.49 186.64L300.8 144H328c13.25 0 24-10.75 24-24V24c0-13.25-10.75-24-24-24H56C42.75 0 32 10.75 32 24v96c0 13.25 10.75 24 24 24h27.2l-5.69 42.64C29.582 219.397 0 270.66 0 328c0 13.25 10.75 24 24 24h144v104.014a8 8 0 0 0 .411 2.53l16 48c2.423 7.269 12.752 7.281 15.179 0l16-48a8 8 0 0 0 .411-2.53V352h144c13.25 0 24-10.75 24-24-.001-57.306-29.56-108.587-77.511-141.36zM50.54 304c8.253-38.45 35.63-70.048 71.46-87.83L138.02 96H80V48h224v48h-58.02L262 216.17c35.849 17.791 63.212 49.402 71.46 87.83H50.54z"></path>
          </svg>`
              : ""
          }
          </div>
          <i title="Reset" class="reset-university fa-solid fa-xmark"></i>
        </button>
      `;
      } else if (thirdListItem && !isPinnable) {
        thirdListItem.innerHTML = `
        <button class="dropdown-btn">
                <div class="image-container">
          <img src="data:image/png;base64,${universityLogo}" width="24px" height="24px" draggable="false" />
          </div>
          <span>${universityName}</span>
          <div class="pin-wrapper" style="padding: 1.5px;">
          ${
            (await isLoggedIn())
              ? `
            <svg fill="#000000" class="pin-university unpin" title="Pin this university" width="18px" height="18px" viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg">
             <path d="M 47.2561 44.3576 C 47.9779 45.0794 49.1191 45.0794 49.7943 44.3576 C 50.4924 43.6591 50.5158 42.5414 49.7943 41.8196 L 8.6498 .6985 C 7.9512 0 6.7870 0 6.0885 .6985 C 5.4132 1.3738 5.4132 2.5613 6.0885 3.2366 Z M 35.9629 24.2162 L 37.3134 14.4599 C 37.3600 13.9476 37.4531 13.6449 37.9188 13.3422 L 43.5770 9.2441 C 44.8577 8.3127 45.3932 7.1717 45.3932 6.1239 C 45.3932 4.5638 44.1591 3.1900 42.3429 3.1900 L 14.9367 3.1900 Z M 13.1670 37.5119 L 25.6011 37.5119 L 25.6011 49.4803 C 25.6011 53.0195 27.0914 56 27.6502 56 C 28.2323 56 29.7226 53.0195 29.7226 49.4803 L 29.7226 37.5119 L 36.2656 37.5119 L 18.7554 20.0016 L 19.1512 22.9588 C 19.2910 23.9135 18.9650 24.2861 18.4993 24.7983 L 11.3741 32.5289 C 10.6988 33.2507 10.3962 33.9493 10.3962 34.9273 C 10.3962 36.4873 11.5371 37.5119 13.1670 37.5119 Z"/></svg>
              <title>Unpin ${universityName}</title>
            </svg>`
              : ""
          }
          </div>
          <i title="Reset" class="reset-university fa-solid fa-xmark"></i>
        </button>
      `;
      } else {
        console.error("The third item in the list doesn't exist!");
      }

      const sideBar = document.querySelector("#sidebar ul");
      const fourthListItem_Year = sideBar.querySelector("li:nth-child(4)");

      if (fourthListItem_Year) {
        if (years.length !== 0) {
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
        if (modules.length !== 0) {
          sixthListItem_Module.querySelector("div").innerHTML = "";
          for (let i = 0; i < modules.length; i++) {
            sixthListItem_Module.querySelector(
              "div"
            ).innerHTML += `<li><a class="${modules[i].year_name} module-button">${modules[i].module_name}</a></li>\n`;
          }
        } else {
          sixthListItem_Module.querySelector("div").innerHTML =
            "<li><a>No available modules</a></li>\n";
        }
      } else {
        console.error("6th item list of module in the sidebar doesn't exist ");
      }
    } catch (error) {
      console.error("Error fetching university details:", error);
    }
  }
});

async function handlePinClick(event, target) {
  event.stopPropagation();

  // Prevent multiple clicks
  if (target.style.pointerEvents === "none") {
    return;
  }

  // Disable the button while processing
  target.style.pointerEvents = "none";
  target.style.opacity = "0.3";

  const sidebarList = document.querySelector("#sidebar ul");
  const thirdListItem = sidebarList.querySelector("li:nth-child(3)");
  const university_name_pin = thirdListItem.querySelector("span");
  const universityName = university_name_pin.textContent.trim();

  const tool = target.classList.contains("unpin") ? "unpin" : "pin";

  try {
    const response = await fetch("./php_req/update_pinned_university.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ universityName, tool }),
    });

    const result = await response.json();
    if (result.success) {
      // Show success message
      alert(`University successfully ${tool}ned!`);

      // Get the parent SVG element
      const parentSvg = target.closest("svg");

      if (tool === "pin") {
        parentSvg.outerHTML = `
          <svg fill="#000000" class="pin-university unpin" title="Pin this university" width="18px" height="18px" viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg">
            <path d="M 47.2561 44.3576 C 47.9779 45.0794 49.1191 45.0794 49.7943 44.3576 C 50.4924 43.6591 50.5158 42.5414 49.7943 41.8196 L 8.6498 .6985 C 7.9512 0 6.7870 0 6.0885 .6985 C 5.4132 1.3738 5.4132 2.5613 6.0885 3.2366 Z M 35.9629 24.2162 L 37.3134 14.4599 C 37.3600 13.9476 37.4531 13.6449 37.9188 13.3422 L 43.5770 9.2441 C 44.8577 8.3127 45.3932 7.1717 45.3932 6.1239 C 45.3932 4.5638 44.1591 3.1900 42.3429 3.1900 L 14.9367 3.1900 Z M 13.1670 37.5119 L 25.6011 37.5119 L 25.6011 49.4803 C 25.6011 53.0195 27.0914 56 27.6502 56 C 28.2323 56 29.7226 53.0195 29.7226 49.4803 L 29.7226 37.5119 L 36.2656 37.5119 L 18.7554 20.0016 L 19.1512 22.9588 C 19.2910 23.9135 18.9650 24.2861 18.4993 24.7983 L 11.3741 32.5289 C 10.6988 33.2507 10.3962 33.9493 10.3962 34.9273 C 10.3962 36.4873 11.5371 37.5119 13.1670 37.5119 Z"/>
          </svg>`;
      } else {
        parentSvg.outerHTML = `
          <svg class="pin-university" title="Pin this university" width="18px" height="18px" aria-hidden="true" data-prefix="far" data-icon="thumbtack" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
            <path fill="currentColor" d="M306.49 186.64L300.8 144H328c13.25 0 24-10.75 24-24V24c0-13.25-10.75-24-24-24H56C42.75 0 32 10.75 32 24v96c0 13.25 10.75 24 24 24h27.2l-5.69 42.64C29.582 219.397 0 270.66 0 328c0 13.25 10.75 24 24 24h144v104.014a8 8 0 0 0 .411 2.53l16 48c2.423 7.269 12.752 7.281 15.179 0l16-48a8 8 0 0 0 .411-2.53V352h144c13.25 0 24-10.75 24-24-.001-57.306-29.56-108.587-77.511-141.36zM50.54 304c8.253-38.45 35.63-70.048 71.46-87.83L138.02 96H80V48h224v48h-58.02L262 216.17c35.849 17.791 63.212 49.402 71.46 87.83H50.54z"></path>
          </svg>`;
      }
    } else {
      alert(`Error ${tool}ning university: ${result.message}`);
    }
  } catch (error) {
    console.error("Error:", error);
    alert(`An error occurred while ${tool}ning the university.`);
  } finally {
    // Re-enable the button after processing is complete
    setTimeout(() => {
      const newButton = document.querySelector(".pin-university");
      if (newButton) {
        newButton.style.pointerEvents = "auto";
        newButton.style.opacity = "1";
      }
    }, 500); // Small delay to prevent rapid re-clicking
  }
}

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

    if (selectedYear && selectedModule ) {
      const selectedYearName = selectedYear.textContent.trim();
      const selectedModuleName = selectedModule.textContent.trim();
      showSpinner();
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
            // we have card.description too
            data.forEach((card) => {
              const cardElement = document.createElement("div");
              cardElement.classList.add("card");
              cardElement.setAttribute("data-id", card.cardId);
              cardElement.setAttribute("data-file", card.uploadedFile);
              cardElement.setAttribute("data-type", card.contentType);

              const canvas = document.createElement("canvas");
              canvas.classList.add(
                card.title.replace(/\s+/g, "_").replace(/[^a-zA-Z0-9_]/g, "")
              );

              const textHolder = document.createElement("div");
              textHolder.classList.add("text-holder");
              const textElement = document.createElement("p");
              textElement.textContent = card.title;
              textHolder.appendChild(textElement);

              cardElement.appendChild(canvas);
              cardElement.appendChild(textHolder);
              const midtermscrollContainer = document.querySelector(
                "#midterms-section-id .scroll-container"
              );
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
              // After creating the cardElement
              cardElement.addEventListener("mouseover", function (event) {
                const popup = document.createElement("div");
                popup.classList.add("card-popup");
                popup.textContent = card.description
                  ? card.description + " - " + card.contributor
                  : "No description available" + " - " + card.contributor;

                // Position the popup near the mouse
                popup.style.left = `${event.pageX}px`;
                popup.style.top = `${event.pageY}px`;

                document.body.appendChild(popup);

                cardElement.addEventListener("mousemove", function (event) {
                  popup.style.left = `${event.pageX + 10}px`; // Offset for better visibility
                  popup.style.top = `${event.pageY + 10}px`;
                });

                cardElement.addEventListener("mouseout", function () {
                  popup.remove();
                });
              });

              // Specify the workerSrc for pdfjsLib
              pdfjsLib.GlobalWorkerOptions.workerSrc =
                "../../../private/pdf_js/build/pdf.worker.mjs";
              // Render PDF first page to canvas
              const pinedFileBase64 = cardElement.getAttribute("data-file");
              const byteCharacters = atob(pinedFileBase64);
              const byteArrays = new Uint8Array(byteCharacters.length);

              for (let i = 0; i < byteCharacters.length; i++) {
                byteArrays[i] = byteCharacters.charCodeAt(i);
              }

              const pdfBlob = new Blob([byteArrays], {
                type: "application/pdf",
              });
              const pdfUrl = URL.createObjectURL(pdfBlob);

              pdfjsLib.getDocument(pdfUrl).promise.then((pdf) => {
                pdf.getPage(1).then((page) => {
                  const context = canvas.getContext("2d");
                  const viewport = page.getViewport({ scale: 1 });

                  canvas.width = viewport.width;
                  canvas.height = viewport.height;

                  page.render({
                    canvasContext: context,
                    viewport: viewport,
                  });
                });
              });

              // Add click event listener to open the PDF in the pdf.js viewer
              cardElement.addEventListener("click", function () {
                const viewerUrl = `../../private/pdf_js/web/viewer.html?file=${encodeURIComponent(
                  pdfUrl
                )}`;
                window.open(viewerUrl, "_blank");
              });
            });
            scrollContainers.forEach((container) => {
              if (container.innerHTML === "") {
                container.innerHTML += `
                  <div class="empty-container">
                  <svg aria-hidden="true" width="180px" height="180px" data-prefix="fas" data-icon="empty-set" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-empty-set fa-w-16 fa-7x"><path fill="currentColor" d="M507.31 27.31L484.69 4.69c-6.25-6.25-16.38-6.25-22.63 0l-72.09 72.09C352.57 48.78 306.31 32 256 32 132.29 32 32 132.29 32 256c0 50.3 16.78 96.57 44.78 133.96l-72.09 72.1c-6.25 6.25-6.25 16.38 0 22.63l22.63 22.63c6.25 6.25 16.38 6.25 22.63 0l72.09-72.09C159.43 463.22 205.7 480 256 480c123.71 0 224-100.29 224-224 0-50.3-16.78-96.57-44.78-133.96l72.09-72.09c6.25-6.26 6.25-16.39 0-22.64zM112 256c0-79.4 64.6-144 144-144 28.11 0 54.16 8.41 76.35 22.39L134.39 332.35C120.41 310.16 112 284.11 112 256zm288 0c0 79.4-64.6 144-144 144-28.11 0-54.16-8.41-76.35-22.39L377.6 179.65C391.59 201.84 400 227.89 400 256z" class=""></path></svg>
                  <p>We are working to fill all the modules.<br> Make sure to contribute <a href="../Contribute/contribute.php">here.</a> </p>
                  </div>
                `;
              }
            });
            contentWrapper.classList.add("show-flex");
            hideSpinner();
          }
        })
        .catch((error) => {
          console.log("failed to fetch cards:", error);
        });
    } else {
      contentWrapper.classList.remove("show-flex");
    }
  }

  parentContainer.addEventListener("click", function (e) {
    // Check if a year button is clicked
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
          module.parentElement.classList.remove("hide"); // Show the module if it matches
          module.parentElement.classList.add("show-block");
        } else {
          module.parentElement.classList.add("hide"); // Hide the module if it doesn't match
          module.parentElement.classList.remove("show-block");
        }
      });
      checkAndToggleContentWrapper();
    }

    // Check if a module button is clicked
    else if (e.target && e.target.classList.contains("module-button")) {
      const module_buttons =
        parentContainer.querySelectorAll("a.module-button");
      module_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
      checkAndToggleContentWrapper();
    }

    // Check if a type button is clicked
    else if (e.target && e.target.classList.contains("type-button")) {
      const type_buttons = parentContainer.querySelectorAll("a.type-button");
      type_buttons.forEach((btn) => btn.classList.remove("selected-button")); // Deselect all buttons
      e.target.classList.add("selected-button"); // Select the clicked button
    } else if (e.target && e.target.classList.contains("reset-university")) {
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
        fourthListItem_Year.querySelector("div").innerHTML =
          "<li><a>No available years</a></li>";
      }

      // Clear modules list
      const sixthListItem_Module = sidebarList.querySelector("li:nth-child(6)");
      if (sixthListItem_Module) {
        sixthListItem_Module.querySelector("div").innerHTML =
          "<li><a>No available modules</a></li>";
      }

      // Remove all selected buttons
      const allButtons = sidebarList.querySelectorAll(".selected-button");
      allButtons.forEach((button) =>
        button.classList.remove("selected-button")
      );
      const yearButton = document.querySelector("#year-button-wanted");
      if (yearButton) {
        toggleSubMenu(yearButton);
        console.log("Year button submenu toggled");
      }
      // Hide content wrapper
      Content_wrapper.classList.remove("show-flex");

      // Clear all scroll containers
      const scrollContainers = document.querySelectorAll(".scroll-container");
      scrollContainers.forEach((container) => {
        container.innerHTML = "";
      });
      window.history.pushState({}, "", window.location.pathname);
    }
    if (e.target && e.target.classList.contains("pin-university")) {
      handlePinClick(e, e.target);
    }
    // Check conditions after every interaction
    // checkAndToggleContentWrapper();
  });
});

function showPopupFailPin() {
  const popup = document.querySelector(".pin-fails");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.add("pin-popup-show");
  blurBackground.classList.add("background-blur-show");
  document.body.style.overflow = "hidden";
}
function closePopupFail() {
  const popup = document.querySelector(".pin-fails");
  const blurBackground = document.querySelector(".background-blur");
  popup.classList.remove("pin-popup-show");
  blurBackground.classList.remove("background-blur-show");
  document.body.style.overflow = "";
  console.log("Popup closed");
}
document.querySelector(".close-fail-popup").addEventListener("click", () => {
  closePopupFail();
});
