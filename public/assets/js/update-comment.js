function enableCommentEdit(commentId) {
  const commentElement = document.getElementById(`comment-${commentId}`);
  const commentParagraph = commentElement.querySelector("p");

  const usernameLink = commentParagraph.querySelector("a.username");
  const commentContent = usernameLink.nextSibling?.nodeValue?.trim();

  if (!commentContent) {
    alert("Could not retrieve comment content. Please try again.");
    return;
  }

  const editBox = document.createElement("textarea");
  editBox.value = commentContent;

  const saveButton = document.createElement("button");
  saveButton.textContent = "Save";
  saveButton.onclick = () => submitCommentEdit(commentId, editBox.value);

  commentElement.innerHTML = "";
  commentElement.appendChild(editBox);
  commentElement.appendChild(saveButton);
}

function submitCommentEdit(commentId, updatedContent) {
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "../../private/update-comment.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    const response = JSON.parse(xhr.responseText);
    if (response.success) {
      location.reload();
    } else {
      alert(response.message);
    }
  };
  xhr.send(
    `comment_id=${commentId}&updated_content=${encodeURIComponent(
      updatedContent
    )}`
  );
}

function deleteComment(commentId) {
  if (!confirm("Are you sure you want to delete this comment?")) return;

  const xhr = new XMLHttpRequest();
  xhr.open("POST", "../../private/delete-comment.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    const response = JSON.parse(xhr.responseText);
    if (response.success) {
      location.reload();
    } else {
      alert(response.message);
    }
  };
  xhr.send(`comment_id=${commentId}`);
}
