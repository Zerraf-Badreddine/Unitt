document.addEventListener("DOMContentLoaded", () => {
  const reportModals = document.querySelectorAll(".modal");
  const closeButtons = document.querySelectorAll(".close-btn");
  const reportButtons = document.querySelectorAll(
    '.menu-item[onclick^="openReportModal"]'
  );

  reportButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const postId = this.getAttribute("onclick").match(/\d+/)[0];
      const modal = document.querySelector("#reportModal");
      modal.style.display = "block";
      modal.querySelector("#reportPostId").value = postId;
    });
  });

  closeButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const modal = this.closest(".modal");
      modal.style.display = "none";
    });
  });

  document.querySelectorAll("#reportForm").forEach((form) => {
    form.addEventListener("submit", function (event) {
      event.preventDefault();

      const postId = this.querySelector("#reportPostId").value;
      const reason = this.querySelector("#reason").value;

      if (!reason.trim()) {
        alert("Reason cannot be empty.");
        return;
      }

      fetch("../../private/report-post.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: new URLSearchParams({
          content_id: postId,
          content_type: "Post",
          reason: reason,
        }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            alert(data.message);
            this.closest(".modal").style.display = "none";
          } else {
            alert(data.message || "Failed to submit the report.");
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          alert("An error occurred while submitting the report.");
        });
    });
  });

  window.addEventListener("click", function (event) {
    reportModals.forEach((modal) => {
      if (event.target === modal) {
        modal.style.display = "none";
      }
    });
  });
});
