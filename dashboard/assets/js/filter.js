document.addEventListener("DOMContentLoaded", () => {
  // filter users based on role
  function filterUsers(section, role) {
    const tableRows = section.querySelectorAll("tbody tr");
    tableRows.forEach((row) => {
      const userRole = row.querySelector(".role").textContent.trim().toLowerCase();
      if (role === "all" || userRole === role) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });
  }

  // search users
  function searchUsers(section, query) {
    const tableRows = section.querySelectorAll("tbody tr");
    tableRows.forEach((row) => {
      const userName = row.querySelector(".info-name .name").textContent.toLowerCase();
      if (userName.includes(query.toLowerCase())) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });
  }


  function initSection(section) {
    const searchBar = section.querySelector(".search-bar");
    const filterButtons = section.querySelectorAll(".filter-btn");

    filterButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const role = button.textContent.trim().toLowerCase();
        filterUsers(section, role);

        filterButtons.forEach((btn) => btn.classList.remove("active"));
        button.classList.add("active");
      });
    });

    searchBar.addEventListener("input", () => {
      const query = searchBar.value;
      searchUsers(section, query);
    });

    // initial show all users
    filterUsers(section, "all");
  }

  const usersSection = document.querySelector(".users-list");
  const bannedUsersSection = document.querySelector(".banned-users-list");

  // initial users and banned users
  initSection(usersSection);
  initSection(bannedUsersSection);
});