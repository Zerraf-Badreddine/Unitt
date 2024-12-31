/**
 * Enables edit mode for a post.
 * @param {number} postId - The ID of the post to edit.
 */
function enableEditMode(postId) {
  const postElement = document.getElementById(`post-${postId}`);
  if (!postElement) {
    console.error(`Post with ID ${postId} not found`);
    return;
  }

  const title = postElement.querySelector(".post-header h2");
  const desc = postElement.querySelector(".post-desc");
  const controls = postElement.querySelector(".edit-controls");

  if (title) title.contentEditable = true;
  if (desc) desc.contentEditable = true;

  if (controls) controls.style.display = "block";

  const postLink = postElement.querySelector("a");
  if (postLink) {
    postLink.addEventListener("click", preventLinkWhenEditing);

    postElement._postLinkListenerAdded = true;
  }

  if (title) title.addEventListener("keydown", handleKeyPress(postId));
  if (desc) desc.addEventListener("keydown", handleKeyPress(postId));
}

/**
 * Handles key press events to save the post on Enter key press.
 * @param {number} postId - The ID of the post.
 */
function handleKeyPress(postId) {
  return function (event) {
    if (event.key === "Enter") {
      event.preventDefault();
      savePostChanges(postId);
    }
  };
}

/**
 * Prevents the link from being followed when in edit mode.
 * @param {Event} event - The click event on the link.
 */
function preventLinkWhenEditing(event) {
  const postElement = event.target.closest(".post");
  const title = postElement.querySelector(".post-header h2");
  const desc = postElement.querySelector(".post-desc");

  if (
    (title && title.contentEditable === "true") ||
    (desc && desc.contentEditable === "true")
  ) {
    event.preventDefault();
  }
}

/**
 * Saves changes made to a post.
 * @param {number} postId - The ID of the post to save.
 */
function savePostChanges(postId) {
  const postElement = document.getElementById(`post-${postId}`);
  if (!postElement) {
    console.error(`Post with ID ${postId} not found`);
    return;
  }

  const title = postElement.querySelector(".post-header h2");
  const desc = postElement.querySelector(".post-desc");

  if (!title || !desc) {
    console.error("Title or description element not found.");
    return;
  }

  const titleText = title.innerText.trim();
  const descText = desc.innerText.trim();

  fetch("../../private/update-post.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ postId, title: titleText, desc: descText }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (!data.success) {
        alert("Failed to update post: " + data.message);
      }
      cancelEdit(postId); // No need to pass the event here
    })
    .catch((error) => {
      console.error("Error updating post:", error);
      alert("An error occurred. Please try again.");
    });
}

/**
 * Cancels edit mode for a post.
 * @param {number} postId - The ID of the post to cancel editing for.
 * @param {Event} event - The click event (no need to pass explicitly).
 */
function cancelEdit(postId, event) {
  if (event) {
    event.preventDefault(); // Prevents link redirection
  }

  const postElement = document.getElementById(`post-${postId}`);
  if (!postElement) {
    console.error(`Post with ID ${postId} not found`);
    return;
  }

  const title = postElement.querySelector(".post-header h2");
  const desc = postElement.querySelector(".post-desc");
  const controls = postElement.querySelector(".edit-controls");

  if (title) title.contentEditable = false;
  if (desc) desc.contentEditable = false;

  if (controls) controls.style.display = "none";

  const postLink = postElement.querySelector("a");
  if (postLink && postElement._postLinkListenerAdded) {
    postLink.removeEventListener("click", preventLinkWhenEditing);
    postElement._postLinkListenerAdded = false;
  }
}
