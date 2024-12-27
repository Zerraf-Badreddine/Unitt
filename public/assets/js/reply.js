function toggleReplyBox(button) {
  const container = button
    .closest(".comment-in-section")
    .querySelector(".comment-textarea-container");
  container.style.display =
    container.style.display === "none" ? "block" : "none";
}

function submitReply(commentId, button) {
  const textarea = button
    .closest(".comment-textarea-container")
    .querySelector(".comment-textarea");
  const replyContent = textarea.value.trim();

  if (!replyContent) {
    alert("Please enter a reply.");
    return;
  }

  const xhr = new XMLHttpRequest();
  xhr.open("POST", "../../private/submit-reply.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    if (xhr.status === 200) {
      const response = JSON.parse(xhr.responseText);
      if (response.success) {
        location.reload();
      } else {
        alert(response.message);
      }
    }
  };

  xhr.send(
    `comment_id=${commentId}&reply_content=${encodeURIComponent(replyContent)}`
  );
}
