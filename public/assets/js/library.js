const overlay = document.querySelector('.no-click-container');

// Function to apply click event listener to modules
function addModuleListeners() {
  const moduleTitles = document.querySelectorAll(".module-title");
  const moduleContents = document.querySelectorAll(".module-content");

  // Initialize all module contents to be collapsed
  moduleContents.forEach((content) => {
    content.style.height = "0px"; // Set initial height to 0
  });

  // Add click listener to each module title
  moduleTitles.forEach((moduleTitle, index) => {
    moduleTitle.addEventListener("click", (event) => {
      if (!event.target.classList.contains('exclu')) {
        moduleTitle.classList.add("no-click");
        setTimeout(() => {
          moduleTitle.classList.remove("no-click"); // Re-enable clicking visually
        }, 1000);
        if (moduleContents[index].style.height === "0px") {
          // Set height to the full content height
          moduleContents[index].style.height = moduleContents[index].scrollHeight + "px";
          moduleContents[index].style.opacity = 1;
          moduleContents[index].style.transform = "translateY(0)";
          moduleTitle.querySelector("i").classList.remove("fa-angle-down");
          moduleTitle.querySelector("i").classList.add("fa-angle-up");
          // Reset the height to 'auto' after transition
          setTimeout(() => {
            moduleContents[index].style.height = "auto";
          }, 1000); // Match transition duration
        } else {
          // Set height to full content height first to trigger the transition
          moduleContents[index].style.height = moduleContents[index].scrollHeight + "px";
          setTimeout(() => {
            moduleContents[index].style.height = "0px";
            moduleContents[index].style.opacity = 0;
            moduleContents[index].style.transform = "translateY(-40px)"; // Slide up effect
            moduleTitle.querySelector("i").classList.add("fa-angle-down");
            moduleTitle.querySelector("i").classList.remove("fa-angle-up");
          }, 100);
        }
      }
    });
  });
}

// Call this function initially to add listeners to existing modules
addModuleListeners();

// Get modal elements
const pdfModal = document.getElementById('pdfModal');
const pdfFrame = document.getElementById('pdfFrame');
const closeModal = document.querySelector('.close');

// Get all list items with a 'data-pdf-url' attribute
const pdfTriggers = document.querySelectorAll('li[data-pdf-url]');

// Function to open the modal
function openPdfModal(url) {
  pdfFrame.src = url; // Set the PDF URL
  pdfModal.style.display = 'flex'; // Show the modal (flex for centering)
}

// Add click event listeners to each trigger
pdfTriggers.forEach(trigger => {
  trigger.addEventListener('click', (event) => {
    if (!event.target.classList.contains('exclu')) {
      const pdfUrl = trigger.getAttribute('data-pdf-url');
      openPdfModal(pdfUrl);
    }
  });
});

// Function to close the modal
closeModal.addEventListener('click', () => {
  pdfModal.style.display = 'none';
  pdfFrame.src = ''; // Clear the PDF URL
});

// Close modal when clicking outside the content
window.addEventListener('click', (event) => {
  if (event.target === pdfModal) {
    pdfModal.style.display = 'none';
    pdfFrame.src = '';
  }
});

//set the preview background image as the image of first slide of the corespoding pdf file
async function loadPdfImage(pdfUrl, previewDiv) {
  try {
    const loadingTask = pdfjsLib.getDocument(pdfUrl);
    const pdf = await loadingTask.promise;
    const page = await pdf.getPage(1);

    // Set up a canvas to render the page
    const viewport = page.getViewport({ scale: 1.5 });
    const canvas = document.createElement("canvas");
    const context = canvas.getContext("2d");
    canvas.width = viewport.width;
    canvas.height = viewport.height;

    // Render the page into the canvas
    await page.render({ canvasContext: context, viewport: viewport }).promise;

    // Convert canvas to an image URL
    const imageUrl = canvas.toDataURL("image/png");

    // Set the background image of the preview div
    previewDiv.style.backgroundImage = `url(${imageUrl})`;
    previewDiv.style.backgroundSize = "cover";
    previewDiv.style.backgroundPosition = "center";
  } catch (error) {
    console.error("Error loading PDF:", error);
  }
}

// Find all preview divs within li elements and set their background
document.querySelectorAll("li").forEach((li) => {
  const pdfUrl = li.dataset.pdfUrl; // Use data-pdf-url attribute correctly
  const previewDiv = li.querySelector(".preview");

  if (pdfUrl && previewDiv) {
    loadPdfImage(pdfUrl, previewDiv);
  }
});


async function loadPdfImage(pdfUrl, previewDiv) {
  try {
    const loadingTask = pdfjsLib.getDocument(pdfUrl);
    const pdf = await loadingTask.promise;
    const page = await pdf.getPage(1);

    // Set up a canvas to render the page
    const viewport = page.getViewport({ scale: 1.5 });
    const canvas = document.createElement("canvas");
    const context = canvas.getContext("2d");
    canvas.width = viewport.width;
    canvas.height = viewport.height;

    // Render the page into the canvas
    await page.render({ canvasContext: context, viewport: viewport }).promise;

    // Convert canvas to an image URL
    const imageUrl = canvas.toDataURL("image/png");

    // Set the background image of the preview div
    previewDiv.style.backgroundImage = `url(${imageUrl})`;
    previewDiv.style.backgroundSize = "cover";
    previewDiv.style.backgroundPosition = "center";
  } catch (error) {
    console.error("Error loading PDF:", error);
  }
}

// Find all preview divs within li elements and set their background
document.querySelectorAll("li").forEach((li) => {
  const pdfUrl = li.dataset.pdfUrl; // Use data-pdf-url attribute correctly
  const previewDiv = li.querySelector(".preview");

  if (pdfUrl && previewDiv) {
    loadPdfImage(pdfUrl, previewDiv);
  }
});

function contentEvent() {
  let contentUl = document.querySelectorAll(".ul-style");
  const uploadForm = document.querySelector('.upload');
  const moduleIdInput = document.getElementById('moduleId');
  const contentTypeInput = document.getElementById('contentType');

  contentUl.forEach((ele, index) => {
    const addContentButton = ele.querySelector(".add-content");
    addContentButton.addEventListener(('click'), () => {
      uploadForm.classList.remove("hide");

      // Get the parent module element to extract module ID
      const moduleElement = addContentButton.closest('.module-content');
      const moduleId = moduleElement.getAttribute('data-module-id'); // Assume data-module-id is set

      // Get the content type based on the clicked list addContentButton's class
      let contentType = '';
      if (addContentButton.classList.contains('for-course')) contentType = 'course';
      if (addContentButton.classList.contains('for-worksheets')) contentType = 'worksheet';
      if (addContentButton.classList.contains('for-books')) contentType = 'book';
      if (addContentButton.classList.contains('for-resources')) contentType = 'resources';

      // Update the hidden input fields
      moduleIdInput.value = moduleId;
      contentTypeInput.value = contentType;
    });

  });
}

//define it as globale variable to use it in other functions
function editEvent() {
  const edit = document.querySelector(".edit");
  var select = edit.querySelector("#select");

  select.addEventListener('click', () => {
    const checkBoxes = document.querySelectorAll("input[type='checkbox']");
    checkBoxes.forEach((box) => {
      box.classList.toggle("hide");
      if (box.checked) {
        box.checked = false;
      }
    })
    const trash = edit.querySelector(".fa-trash");
    trash.classList.toggle("hide");
    penIconAppearence();
    select.classList.toggle("fa-regular");
    select.classList.toggle("fa-square-check");
    select.classList.toggle("fa-solid");
    select.classList.toggle("fa-xmark");
    addModuleButton.classList.toggle("no-click");

  })

}

contentEvent();
editEvent();

function penIconAppearence() {
  // Function to dynamically check and update pen icon based on checked checkboxes
  const checkboxes = document.querySelectorAll("input[type='checkbox']");
  const penIcon = document.querySelector(".fa-pen-to-square");

  function togglePenIcon() {
    const checkedCount = Array.from(checkboxes).filter((checkbox) => checkbox.checked).length;
    if (checkedCount === 1) {
      penIcon.classList.remove("hide"); // Show the pen icon if exactly one checkbox is checked
    } else {
      penIcon.classList.add("hide"); // Hide the pen icon in other cases
    }
  }

  checkboxes.forEach((checkbox) => {
    checkbox.addEventListener("change", togglePenIcon);
  });

  togglePenIcon(); // Initial check
}

// Update pen icon appearance after removing elements
const trashIcon = document.querySelector(".fa-trash");
function removeContent() {

  function removeCheckedElements() {
    const checkboxes = document.querySelectorAll("li p input[type='checkbox']");
    checkboxes.forEach((checkbox) => {
      if (checkbox.checked) {
        // Create a hidden input element with the moduleId
        const hiddenInput = document.createElement("input");
        hiddenInput.type = "hidden";
        hiddenInput.name = "moduleContentIdRemove[]";
        hiddenInput.value = checkbox.closest("li").getAttribute("contentId");
         // Append the hidden input to the trash icon's parent element
        trashIcon.parentElement.appendChild(hiddenInput);
        //closet return the first li parent
        const parentElement = checkbox.closest("li");
        if (parentElement) {
          trashIcon.querySelector("#deleteButton").click();
          parentElement.remove();
        }
      }
    });
    penIconAppearence(); // Refresh pen icon state after removing content
  }

  trashIcon.addEventListener("click", removeCheckedElements);
}

// Update pen icon appearance after removing modules
function removeModule() {
  const trashIcon = document.querySelector(".fa-trash");

  function removeCheckedModules() {
    const titleCheckboxes = document.querySelectorAll(".module-title-edit input[type='checkbox']");
    titleCheckboxes.forEach((checkbox) => {
      if (checkbox.checked) {

         // Create a hidden input element with the moduleId
         const hiddenInput = document.createElement("input");
         hiddenInput.type = "hidden";
         hiddenInput.name = "moduleIdRemove[]";
         hiddenInput.value = checkbox.closest(".module-title").getAttribute("moduleId");

         // Append the hidden input to the trash icon's parent element
         trashIcon.parentElement.appendChild(hiddenInput);

        const moduleTitle = checkbox.closest(".module-title");
        const moduleContent = moduleTitle.nextElementSibling;
        if (moduleTitle && moduleContent) {
          trashIcon.querySelector("#deleteButton").click();
          moduleTitle.remove();
          moduleContent.remove();
        }
      }
    });
    penIconAppearence(); // Refresh pen icon state after removing modules
  }

  trashIcon.addEventListener("click", removeCheckedModules);
}

// Initialize
penIconAppearence();
removeContent();
removeModule();


// rename the content or the title:
function rename() {

  const renameButton = document.querySelector('.fa-pen-to-square');
  const renameContainer = document.querySelector('.rename-container');

  renameButton.addEventListener('click', () => {
    renameContainer.classList.add('rename-container-active');
    overlay.style.display = 'block'; // Show overlay to block clicks
    const checkedbox = document.querySelector('input[type="checkbox"]:checked');
    const textElement = checkedbox.parentElement;
    const textContent = textElement.textContent.trim();
    renameContainer.querySelector("input").value = textContent;

  });

  // Close the rename container when clicking on the close icon
  const exitX = renameContainer.querySelector('i');
  exitX.addEventListener('click', () => {
    renameContainer.classList.remove('rename-container-active');
    overlay.style.display = 'none'; // Hide overlay when rename container is closed
  });

  renameContainer.querySelector(".done").addEventListener('click', () => {
    const formEdit = document.querySelector(".rename-container");

    const checkedbox = document.querySelector('input[type="checkbox"]:checked');
    if (!checkedbox) return; // Ensure a checkbox is selected

    const textElement = checkedbox.parentElement.querySelector('.title-text');
    const inputField = renameContainer.querySelector("input");

    formEdit.addEventListener('submit' , (event)=>{
      // Set an error style if input is empty
      if (inputField.value.trim() === "") {
        event.preventDefault();
        return;
      } else {
        let hiddenInput = formEdit.querySelector('#hiddenInput');
        if(textElement.parentElement.tagName == "SPAN"){
          hiddenInput.name = "moduleEdit";
          hiddenInput.value = textElement.closest(".module-title").getAttribute("moduleId");
        }
        else{
          hiddenInput.name = "moduleContentEdit";
          hiddenInput.value = textElement.closest('li').getAttribute("contentId");
        }
        formEdit.submit();
      }
      })
  
    // Set an error style if input is empty
    if (inputField.value.trim() === "") {
      inputField.classList.add("input-error");
      return;
    } else {
      inputField.classList.remove("input-error");
    }


    // Update only the text content in `.title-text`
    textElement.textContent = inputField.value;
    //close the rename conatiner
    renameContainer.classList.remove('rename-container-active');
    overlay.style.display = 'none'; // Hide overlay when rename container is closed
  });


  overlay.addEventListener('click', () => {
    // Add the pop-up animation class
    renameContainer.classList.add('popUp-animation');

    // Remove the animation class after it finishes so it can be reapplied on the next click
    renameContainer.addEventListener('animationend', () => {
      renameContainer.classList.remove('popUp-animation');
    }, { once: true });
  });
}

rename();

const exitButton = document.querySelector(".exit");
const uploadForm = document.querySelector(".upload");
exitButton.addEventListener('click', () => {
  uploadForm.classList.add("hide");
})


const addModuleButton = document.querySelector(".add");
const addModuleContainer = document.querySelector(".add-module");
const moduleSection = document.querySelector(".moduleSection");

addModuleButton.addEventListener('click', () => {
  addModuleContainer.classList.add("add-module-active");
  overlay.style.display = 'block'; // Show overlay to block clicks

});

addModuleContainer.querySelector("i").addEventListener('click', () => {
  addModuleContainer.classList.remove("add-module-active");
  overlay.style.display = 'none'; // Hide overlay when rename container is closed

});

addModuleContainer.querySelector(".done").addEventListener('click', () => {
  const moduleName = addModuleContainer.querySelector("input").value;

  if (moduleName !== '') {
    moduleSection.innerHTML += `
      <div class="module-title">
      <span class="line-left"></span>
      <span class="module-title-edit"> <input type="checkbox" class="hide exclu"><span
          class="title-text">${moduleName}</span> <i class="fa-solid fa-angle-down"></i></span>
      <span class="line-right"></span>
    </div>
    <div class="module-content">
      <div class="course">Course</div>
      <div class="course-content">
        <ul class="ul-style">
          <li class="add-content for-course"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="worksheets">Worksheets</div>
      <div class="worksheets-content">
        <ul class="ul-style">
          <li class="add-content for-worksheets"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="books">Books</div>
      <div class="books-content">
        <ul class="ul-style">
          <li class="add-content for-books"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="resources">Resources</div>
      <div class="resources-content">
        <ul class="ul-style">
          <li class="add-content for-resources"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
    </div>
    `;

    // Call the function again to add listeners to the newly added module
    addModuleListeners();
    contentEvent();
    editEvent();
    penIconAppearence();
    removeContent();
    removeModule();
    rename();

    addModuleContainer.classList.remove("add-module-active");
    overlay.style.display = 'none'; // Hide overlay when rename container is closed

  }
});