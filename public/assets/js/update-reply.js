function enableReplyEdit(replyId) {
  const replyElement = document.getElementById(`reply-${replyId}`);
  const replyContent = replyElement.querySelector("p").textContent.trim();

  const editBox = document.createElement("textarea");
  editBox.value = replyContent;

  const saveButton = document.createElement("button");
  saveButton.textContent = "Save";
  saveButton.onclick = () => submitReplyEdit(replyId, editBox.value);

  replyElement.innerHTML = "";
  replyElement.appendChild(editBox);
  replyElement.appendChild(saveButton);
}

function submitReplyEdit(replyId, updatedContent) {
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "../../private/update-reply.php", true);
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
    `reply_id=${replyId}&updated_content=${encodeURIComponent(updatedContent)}`
  );
}

function deleteReply(replyId) {
  if (!confirm("Are you sure you want to delete this reply?")) return;

  const xhr = new XMLHttpRequest();
  xhr.open("POST", "../../private/delete-reply.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    const response = JSON.parse(xhr.responseText);
    if (response.success) {
      location.reload();
    } else {
      alert(response.message);
    }
  };
  xhr.send(`reply_id=${replyId}`);
}
