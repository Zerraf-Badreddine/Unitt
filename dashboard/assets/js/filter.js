document.addEventListener("DOMContentLoaded", () => {
  const searchBars = document.querySelectorAll(".search-bar");
  const filterButtons = document.querySelectorAll(".filter-btn");
  
  searchBars.forEach((searchBar) => {
    searchBar.addEventListener("input", (e) => {
      const query = e.target.value.toLowerCase();
      const tableRows = e.target
        .closest(".search-filter")
        .nextElementSibling.querySelectorAll("tbody tr");

      tableRows.forEach((row) => {
        const name =
          row.querySelector(".info-name")?.textContent.toLowerCase() ?? "";
        const email =
          row.querySelector(".email a")?.textContent.toLowerCase() ?? "";

        if (name.includes(query) || email.includes(query)) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      });
    });
  });

  filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const filterType = button.textContent.toLowerCase().trim(); // "all", "students", "teachers"
      const tableRows = button
        .closest(".search-filter")
        .nextElementSibling.querySelectorAll("tbody tr");

      // Log the filter type for debugging
      console.log(`Filter type selected: ${filterType}`);

      // Reset all buttons and activate the current one
      filterButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");

      // Apply filter
      tableRows.forEach((row) => {
        const roleElement = row.querySelector(".role");
        const role = roleElement
          ? roleElement.textContent.toLowerCase().trim()
          : "";

        console.log(`Row role: ${role}`); // Debugging each row's role

        // Show or hide rows based on filter
        if (filterType === "all" || role.includes(filterType.slice(0, -1))) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      });
    });
  });
});
