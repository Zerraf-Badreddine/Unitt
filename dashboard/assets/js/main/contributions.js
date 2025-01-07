document.addEventListener("DOMContentLoaded", () => {
  const actionButtons = document.querySelectorAll(".actions button");

  actionButtons.forEach((button) => {
    button.addEventListener("click", async () => {
      const idUnivReq = button.dataset.id; // Fetch ID_univ_req
      const action = button.dataset.action; // Fetch action (accepted/refused)

      try {
        const response = await fetch("universes_requests.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({ idUnivReq, action }),
        });

        const result = await response.json();
        if (result.success) {
          alert(result.message);
          window.location.reload();
        } else {
          alert("Error: " + result.message);
        }
      } catch (error) {
        console.error("Request failed:", error);
        alert("An error occurred while handling the request.");
      }
    });
  });
});
