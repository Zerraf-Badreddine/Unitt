// reminders
const reminders = [
  {
    type: "success",
    icon: "fa-circle-check",
    text: "This is a reminder",
    date: "11/2/2024, 10:00 AM",
    admin: "Admin",
  },
  {
    type: "danger",
    icon: "fa-circle-xmark",
    text: "This is a reminder",
    date: "11/2/2023, 10:00 AM",
    admin: "Admin",
  },
  {
    type: "warning",
    icon: "fa-clock",
    text: "This is a reminder",
    date: "11/3/2024, 10:00 AM",
    admin: "Admin",
  },
  {
    type: "success",
    icon: "fa-circle-check",
    text: "This is a reminder",
    date: "2/28/2024, 10:00 AM",
    admin: "Admin",
  },
];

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
        <span class="duration">${reminder.date}</span>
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
      if (reminderElement.textContent !== originalText) {
        const saveChanges = confirm("Do you want to save changes?");
        if (saveChanges) {
          reminderElement.setAttribute("contenteditable", "false");
          reminders[index].text = reminderElement.textContent;
          showReminders(reminders);
        } else {
          reminderElement.setAttribute("contenteditable", "false");
          showReminders(reminders);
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
      if (reminderElement.textContent !== originalText) {
        reminders[index].text = reminderElement.textContent;
      }
      reminderElement.setAttribute("contenteditable", "false");
      showReminders(reminders);
      document.removeEventListener("click", handleClickOutside);
    }
  });

  // Add click event listener to the reminder box to stop editing without asking to save
  const reminderBox = document.querySelector(`.remind[data-index="${index}"]`);
  reminderBox.addEventListener("click", (event) => {
    if (event.target === reminderBox) {
      reminderElement.setAttribute("contenteditable", "false");
      document.removeEventListener("click", handleClickOutside);
    }
  });
}

// Delete reminder function
function deleteReminder(index) {
  const confirmDelete = confirm(
    "Are you sure you want to delete this reminder?"
  );
  if (confirmDelete) {
    reminders.splice(index, 1);
    showReminders(reminders);
  }
}

// Add new reminder function
document.getElementById("add-reminder").addEventListener("click", () => {
  const reminderText = prompt("Enter the reminder content:");
  if (reminderText && reminderText.trim() !== "") {
    const newReminder = {
      type: "success", // Default type
      icon: "fa-circle-check", // Default icon
      text: reminderText.trim(),
      date: new Date().toLocaleString([], {
        year: "numeric",
        month: "numeric",
        day: "numeric",
        hour: "numeric",
        minute: "numeric",
      }), // Automatically set the current date and time without seconds
      admin: "Admin", // Replace with the actual admin username if available
    };
    reminders.push(newReminder);
    showReminders(reminders);
  }
});

// sort reminders by date
document.getElementById("sort-icon").addEventListener("click", (event) => {
  const icon = event.target;
  const sortDirection = icon.getAttribute("data-sort");

  reminders.sort((a, b) => {
    const aDate = new Date(a.date);
    const bDate = new Date(b.date);

    if (sortDirection === "desc") {
      return bDate - aDate;
    } else {
      return aDate - bDate;
    }
  });

  // show reminders after sorting
  showReminders(reminders);

  // toggle sort direction and icon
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

// sort reminders in descending order by default
reminders.sort((a, b) => {
  return new Date(b.date) - new Date(a.date);
});

// show reminders
showReminders(reminders);


// show all recent operations 
const showAllBtn = document.getElementById("show-all-btn");
const operations = document.getElementById("recent-op");

showAllBtn.addEventListener("click", () =>
{
  if (operations.style.overflowY === "hidden")
  {
    operations.style.overflowY = "auto";
    showAllBtn.textContent = "Show less";
  }
  else
  {
    operations.style.overflowY = "hidden";
    showAllBtn.textContent = "Show all";
  }
})