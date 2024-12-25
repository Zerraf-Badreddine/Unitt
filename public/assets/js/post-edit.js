/**
 * Enables edit mode for a post.
 * @param {number} postId - The ID of the post to edit.
 */
function enableEditMode(postId) {
  const postElement = document.getElementById(`post-${postId}`);
  const title = postElement.querySelector(".post-title");
  const desc = postElement.querySelector(".post-desc");
  const controls = postElement.querySelector(".edit-controls");

  title.contentEditable = true;
  desc.contentEditable = true;

  controls.style.display = "block";
}

/**
 * Saves changes made to a post.
 * @param {number} postId - The ID of the post to save.
 */
function savePostChanges(postId) {
  const postElement = document.getElementById(`post-${postId}`);
  const title = postElement.querySelector(".post-title").innerText.trim();
  const desc = postElement.querySelector(".post-desc").innerText.trim();

  fetch("../../private/update-post.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ postId, title, desc }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (!data.success) {
        alert("Failed to update post: " + data.message);
      }

      cancelEdit(postId);
    })
    .catch((error) => {
      console.error("Error updating post:", error);
      alert("An error occurred. Please try again.");
    });
}

/**
 * Cancels edit mode for a post.
 * @param {number} postId - The ID of the post to cancel editing for.
 */
function cancelEdit(postId) {
  const postElement = document.getElementById(`post-${postId}`);
  const title = postElement.querySelector(".post-title");
  const desc = postElement.querySelector(".post-desc");
  const controls = postElement.querySelector(".edit-controls");

  title.contentEditable = false;
  desc.contentEditable = false;

  controls.style.display = "none";
}
