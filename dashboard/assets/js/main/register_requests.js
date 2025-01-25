document.addEventListener("DOMContentLoaded", () => {
  const actionButtons = document.querySelectorAll(".actions button");

  actionButtons.forEach((button) => {
    button.addEventListener("click", async () => {
      const requestId = button.dataset.id;
      const action = button.dataset.action;

      try {
        const response = await fetch("register_requests.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({ requestId, action }),
        });

        const textResponse = await response.text();

        try {
          const result = JSON.parse(textResponse);
          if (result.success) {
            alert(result.message);
            window.location.reload();
          } else {
            alert("Error: " + result.message);
          }
        } catch (parseError) {
          alert("Failed to handle request: Invalid JSON response.");
        }
      } catch (error) {
        alert("An error occurred while handling the request.");
      }
    });
  });
});
