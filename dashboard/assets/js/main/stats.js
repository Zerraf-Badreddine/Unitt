let reminders = [];

// Function to update expired reminders
function updateExpiredReminders() {
  fetch("reminder_api.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({ action: "updateExpired" }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.error) {
        console.error("Error updating expired reminders:", data.error);
      } else {
        console.log("Expired reminders updated successfully.");
      }
    })
    .catch((error) =>
      console.error("Error updating expired reminders:", error)
    );
}

// Fetch reminders from the server
function fetchReminders() {
  updateExpiredReminders(); // Ensure expired reminders are updated before fetching

  fetch("reminder_api.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({ action: "fetch" }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.error) {
        console.error(data.error);
      } else {
        reminders = data.map((reminder) => ({
          type: reminder.remind_status ? "danger" : "warning",
          icon: "fa-clock",
          text: reminder.remind_content,
          date: reminder.remind_exp_date,
          admin: reminder.admin_name,
          id: reminder.remind_ID,
        }));
        showReminders(sortReminders(reminders, "asc"));
      }
    })
    .catch((error) => console.error("Error fetching reminders:", error));
}

// Initialize reminders
fetchReminders();

const MAX_LENGTH = 100; // Set the maximum length for the reminder text

// show reminders
function showReminders(reminders) {
  const container = document.querySelector(".reminders-container");
  container.innerHTML = "";
  reminders.forEach((reminder, index) => {
    const remind = document.createElement("div");
    remind.className = `remind ${reminder.type}`;
    remind.dataset.index = index;
    remind.innerHTML = `
        <div class="reminder-info">
          <div class="right">
            <i class="fa-regular ${reminder.icon}"></i>
            <p class="text" contenteditable="false">${reminder.text}</p>
          </div>
          <i class="fa-solid fa-ellipsis-vertical ellipsis-icon" data-index="${index}"></i>
          <div class="option-menu">
            <p class="option edit" data-index="${index}">
              <i class="fa-solid fa-edit"></i>
              <span>edit</span>
            </p>
            <p class="option delete" data-index="${index}">
              <i class="fa-solid fa-trash"></i>
              <span>delete</span>
            </p>
          </div>
        </div>
        <span class="duration">${reminder.date}</span> <!-- Show end date here -->
        <span>Admin:<span class="admin"> ${reminder.admin}</span></span>
      `;
    container.appendChild(remind);
  });

  // Add event listeners to ellipsis icons
  document.querySelectorAll(".ellipsis-icon").forEach((icon) => {
    icon.addEventListener("click", (event) => {
      event.stopPropagation(); // Prevent the click event from bubbling up

      // Close any open option menus
      document.querySelectorAll(".option-menu.show").forEach((menu) => {
        menu.classList.remove("show");
      });

      const optionMenu = icon.nextElementSibling;
      optionMenu.classList.toggle("show");

      // Close the menu when clicking outside
      document.addEventListener(
        "click",
        (event) => {
          if (!event.target.closest(".option-menu") && event.target !== icon) {
            optionMenu.classList.remove("show");
          }
        },
        { once: true }
      ); // Ensure the event listener is removed after one execution
    });
  });

  // Add event listeners to edit options
  document.querySelectorAll(".edit").forEach((option) => {
    option.addEventListener("click", (event) => {
      const index = event.target.closest(".option").getAttribute("data-index");
      editReminder(index);
    });
  });

  // Add event listeners to delete options
  document.querySelectorAll(".delete").forEach((option) => {
    option.addEventListener("click", (event) => {
      const index = event.target.closest(".option").getAttribute("data-index");
      deleteReminder(index);
    });
  });
}

// Edit reminder function
function editReminder(index) {
  const reminderElement = document.querySelector(
    `.remind[data-index="${index}"] .text`
  );
  const optionMenu = document.querySelector(
    `.remind[data-index="${index}"] .option-menu`
  );
  optionMenu.classList.remove("show"); // Hide the option menu when editing

  const originalText = reminderElement.textContent; // Store the original text

  reminderElement.setAttribute("contenteditable", "true");
  reminderElement.focus();

  const handleClickOutside = (event) => {
    if (!event.target.closest(".text") && reminderElement.isContentEditable) {
      const newText = reminderElement.textContent.trim();

      if (newText !== originalText) {
        const saveChanges = confirm("Do you want to save changes?");
        if (saveChanges) {
          // Send the updated text to the server
          const reminderId = reminders[index].id;

          fetch("reminder_api.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
              action: "update",
              id: reminderId,
              content: newText,
            }),
          })
            .then((response) => response.json())
            .then((data) => {
              if (data.error) {
                alert(data.error);
                reminderElement.textContent = originalText; // Revert to original text if there's an error
              } else {
                reminders[index].text = newText; // Update the local reminders array
              }
              reminderElement.setAttribute("contenteditable", "false");
            })
            .catch((error) => {
              console.error("Error updating reminder:", error);
              reminderElement.textContent = originalText; // Revert to original text if there's an error
              reminderElement.setAttribute("contenteditable", "false");
            });
        } else {
          reminderElement.textContent = originalText; // Revert to original text
          reminderElement.setAttribute("contenteditable", "false");
        }
      } else {
        reminderElement.setAttribute("contenteditable", "false");
      }

      document.removeEventListener("click", handleClickOutside);
    }
  };

  setTimeout(() => {
    document.addEventListener("click", handleClickOutside);
  }, 0);

  reminderElement.addEventListener("input", function () {
    if (reminderElement.textContent.length > MAX_LENGTH) {
      reminderElement.textContent = reminderElement.textContent.substring(
        0,
        MAX_LENGTH
      );
      alert(`Maximum length of ${MAX_LENGTH} characters exceeded`);
    }
  });

  reminderElement.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
      event.preventDefault();

      const newText = reminderElement.textContent.trim();
      if (newText !== originalText) {
        // Save changes directly on Enter
        const reminderId = reminders[index].id;

        fetch("reminder_api.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({
            action: "update",
            id: reminderId,
            content: newText,
          }),
        })
          .then((response) => response.json())
          .then((data) => {
            if (data.error) {
              alert(data.error);
              reminderElement.textContent = originalText; // Revert to original text if there's an error
            } else {
              reminders[index].text = newText; // Update the local reminders array
            }
            reminderElement.setAttribute("contenteditable", "false");
          })
          .catch((error) => {
            console.error("Error updating reminder:", error);
            reminderElement.textContent = originalText; // Revert to original text if there's an error
            reminderElement.setAttribute("contenteditable", "false");
          });
      } else {
        reminderElement.setAttribute("contenteditable", "false");
      }

      document.removeEventListener("click", handleClickOutside);
    }
  });
}

function deleteReminder(index) {
  const confirmDelete = confirm(
    "Are you sure you want to delete this reminder?"
  );
  if (confirmDelete) {
    const reminderId = reminders[index].id;

    fetch("reminder_api.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({ action: "delete", id: reminderId }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.error) {
          alert(data.error);
        } else {
          fetchReminders(); // Refresh reminders
        }
      })
      .catch((error) => console.error("Error deleting reminder:", error));
  }
}

// Function to validate the end date and time
function isValidDate(dateString) {
  // Regular expression to match MM/DD/YYYY, HH:MM AM/PM format
  const regex =
    /^(0[1-9]|1[0-2]|[1-9])\/(0[1-9]|[12][0-9]|3[01]|[1-9])\/(20[0-9]{2})\s*,?\s*(0[1-9]|1[0-2]):([0-5][0-9])\s*(AM|PM)$/i;
  return regex.test(dateString);
}

// Function to check if the entered date is in the future
function isFutureDate(dateString) {
  const enteredDate = new Date(dateString);
  const currentDate = new Date();
  return enteredDate > currentDate;
}

// Add new reminder function
document.getElementById("add-reminder").addEventListener("click", () => {
  const content = prompt("Enter the reminder content");
  if (content === null) {
    // User cancelled the content prompt
    return;
  }

  const expDate = prompt("Enter the expiration date (YYYY-MM-DD HH:MM)");
  if (expDate === null) {
    // User cancelled the expiration date prompt
    return;
  }

  if (!content.trim() || !expDate.trim()) {
    alert("Content and expiration date are required!");
    return;
  }

  // Check if the expiration date is valid and in the future
  const currentDate = new Date();
  const expirationDate = new Date(expDate);

  if (expirationDate <= currentDate) {
    alert("Expiration date must be grater than current date.");
    return;
  }

  fetch("reminder_api.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({ action: "add", content, exp_date: expDate }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.error) {
        alert(data.error);
      } else {
        fetchReminders(); // Refresh reminders
      }
    })
    .catch((error) => console.error("Error adding reminder:", error));
});

// Sort reminders by priority: non-expired first, current admin's reminders first, and by expiration date
function sortReminders(reminders, sortDirection = "desc") {
  return reminders.sort((a, b) => {
    const now = new Date();
    const aExpired = new Date(a.date) < now;
    const bExpired = new Date(b.date) < now;

    // Prioritize non-expired reminders
    if (aExpired && !bExpired) return 1;
    if (!aExpired && bExpired) return -1;

    // Within expiration status, prioritize current admin's reminders
    if (a.admin === "You" && b.admin !== "You") return -1;
    if (a.admin !== "You" && b.admin === "You") return 1;

    // Sort by expiration date (ascending or descending)
    const aDate = new Date(a.date);
    const bDate = new Date(b.date);
    return sortDirection === "desc" ? bDate - aDate : aDate - bDate;
  });
}

// Apply sorting on sort icon click
document.getElementById("sort-icon").addEventListener("click", (event) => {
  const icon = event.target;
  const sortDirection = icon.getAttribute("data-sort");

  // Apply sorting
  reminders = sortReminders(reminders, sortDirection);

  // Show reminders after sorting
  showReminders(reminders);

  // Toggle sort direction and icon
  if (sortDirection === "desc") {
    icon.setAttribute("data-sort", "asc");
    icon.classList.remove("fa-sort-down");
    icon.classList.add("fa-sort-up");
  } else {
    icon.setAttribute("data-sort", "desc");
    icon.classList.remove("fa-sort-up");
    icon.classList.add("fa-sort-down");
  }
});

// Set default arrow direction and sorting
document.getElementById("sort-icon").setAttribute("data-sort", "desc");
document.getElementById("sort-icon").classList.add("fa-sort-down");

// Apply default sorting on load
reminders = sortReminders(reminders);
showReminders(reminders);

// show all recent operations
const showAllBtn = document.getElementById("show-all-btn");
const operations = document.getElementById("recent-op");

showAllBtn.addEventListener("click", () => {
  if (operations.style.overflowY === "hidden") {
    operations.style.overflowY = "auto";
    showAllBtn.textContent = "Show less";
  } else {
    operations.style.overflowY = "hidden";
    showAllBtn.textContent = "Show all";
  }
});
