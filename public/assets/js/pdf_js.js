document.addEventListener("DOMContentLoaded", () => {
    const pdfCards = document.querySelectorAll(".card[data-pdf]");

    pdfCards.forEach(card => {
      const pdfPath = card.getAttribute("data-pdf");

      // Get the preview container for the card
      const previewContainer = card.querySelector(".pdf-preview");

      // Use PDFObject to embed the PDF preview directly in the card
      PDFObject.embed(pdfPath, previewContainer, {
        height: "150px",
        width: "100%",
      });

      // Add click event listener to open PDF in modal
      card.addEventListener("click", () => {
        const modal = document.getElementById("pdfModal");
        const modalBody = document.getElementById("pdfModalBody");

        // Clear any previous PDF preview in modal
        modalBody.innerHTML = "";

        // Embed PDF in modal body using PDFObject
        PDFObject.embed(pdfPath, modalBody, {
          height: "500px",
          width: "100%",
        });

        // Show the modal
        modal.style.display = "block";
      });
    });

    // Close the modal when the user clicks on the close button (X)
    const closeBtn = document.querySelector(".close");
    closeBtn.addEventListener("click", () => {
      const modal = document.getElementById("pdfModal");
      modal.style.display = "none";
    });

    // Close the modal if the user clicks outside the modal content
    window.addEventListener("click", (event) => {
      const modal = document.getElementById("pdfModal");
      if (event.target === modal) {
        modal.style.display = "none";
      }
    });
  });


  