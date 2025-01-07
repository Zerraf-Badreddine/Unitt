document.addEventListener("DOMContentLoaded", () => {
  const forms = document.querySelectorAll(".selections");

  forms.forEach((form) => {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      // Get the submit button and spinner elements
      const submitButton = form.querySelector("button[type='submit']");
      const spinner = document.createElement("span");
      spinner.className = "spinner";
      spinner.style.display = "inline-block";
      spinner.innerHTML = `<i class="fa fa-spinner fa-spin"></i>`;
      submitButton.parentElement.appendChild(spinner);

      // Disable the submit button while processing
      submitButton.disabled = true;

      const reportId = form.getAttribute("data-report-id");
      const selectedAction = form.querySelector(
        "input[name='violation']:checked"
      ).value;

      console.log(
        `Form submitted for Report ID: ${reportId}, Action: ${selectedAction}`
      ); // Debug: Ensure form is submitted

      // Get the closest <tr> element to correctly target the relevant row
      const row = form.closest("tr");

      // Get reporter ID
      const reporterElement = row.querySelector(
        "td:nth-child(2) .info-name a[data-user-id]"
      );
      if (!reporterElement) {
        console.error(`Reporter element not found for Report ID: ${reportId}`); // Debug: Log missing reporter element
        alert("Failed to submit the form. Reporter information is missing.");
        spinner.style.display = "none";
        submitButton.disabled = false;
        return;
      }
      const reporterId = reporterElement.getAttribute("data-user-id");

      // Get violator ID
      const violatorElement = row.querySelector(
        "td:nth-child(3) .info-name a[data-user-id]"
      );
      if (!violatorElement) {
        console.error(`Violator element not found for Report ID: ${reportId}`); // Debug: Log missing violator element
        alert("Failed to submit the form. Violator information is missing.");
        spinner.style.display = "none";
        submitButton.disabled = false;
        return;
      }
      const violatorId = violatorElement.getAttribute("data-user-id");

      console.log(`Reporter ID: ${reporterId}, Violator ID: ${violatorId}`); // Debug: Ensure IDs are correctly fetched

      // Ask for reason and duration if the action is "ban"
      let banReason = "";
      let banDuration = "";
      if (selectedAction === "ban") {
        banReason = prompt(
          "Enter the reason for banning the user (max 100 characters):"
        );
        if (banReason && banReason.length > 100) {
          alert("Ban reason cannot exceed 100 characters.");
          spinner.style.display = "none";
          submitButton.disabled = false;
          return;
        }

        banDuration = prompt(
          "Enter the ban duration in hours (leave blank for permanent ban):"
        );
        if (
          banDuration &&
          (!/^\d+$/.test(banDuration) || parseInt(banDuration) <= 0)
        ) {
          alert("Invalid duration. Please enter a positive number in hours.");
          spinner.style.display = "none";
          submitButton.disabled = false;
          return;
        }
      }

      // Prepare the data to send
      const data = {
        action: selectedAction,
        reportId: reportId,
        reporterId: reporterId,
        violatorId: violatorId,
        banReason: banReason,
        banDuration: banDuration,
      };

      console.log("Sending data to backend:", data); // Debug: Log payload before sending

      // Send the data to the backend
      try {
        const response = await fetch("reports.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(data),
        });

        const result = await response.json();
        console.log("Processed response from backend:", result); // Debug: Log processed response

        if (result.success) {
          alert(result.message);
          window.location.reload();
        } else {
          alert("Failed to handle the report: " + result.message);
        }
      } catch (error) {
        console.error("Error during fetch:", error); // Debug: Log fetch error
        alert("An error occurred: " + error.message);
      } finally {
        // Hide spinner and enable the button
        spinner.style.display = "none";
        submitButton.disabled = false;
      }
    });
  });
});
