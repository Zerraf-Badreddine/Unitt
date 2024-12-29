function openReportModal(contentId, contentType) {
  let modalId =
    contentType === "Comment"
      ? "reportModalComment_" + contentId
      : "reportModalReply_" + contentId;
  let modal = document.getElementById(modalId);

  modal.querySelector("#reportContentId").value = contentId;
  modal.querySelector("#reportContentType").value = contentType;

  modal.style.display = "block";
}

function closeReportModal(modalId) {
  let modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "none";
  }
}
