document.addEventListener("DOMContentLoaded", () => {
  const actionButtons = document.querySelectorAll(".actions button");

  actionButtons.forEach((button) => {
    button.addEventListener("click", async () => {
      const requestId = button.dataset.id;
      const action = button.dataset.action;

      console.log(`Sending Request ID: ${requestId}, Action: ${action}`); // Debug

      try {
        const response = await fetch("register_requests.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({ requestId, action }),
        });

        const textResponse = await response.text();
        console.log("Raw Response:", textResponse); // Debug raw response

        try {
          const result = JSON.parse(textResponse); // Parse JSON
          if (result.success) {
            alert(result.message);
            window.location.reload();
          } else {
            alert("Error: " + result.message);
          }
        } catch (parseError) {
          alert("Failed to handle request: Invalid JSON response.");
          console.error("Response was not valid JSON:", textResponse);
        }
      } catch (error) {
        console.error("Request failed:", error);
        alert("An error occurred while handling the request.");
      }
    });
  });
});
