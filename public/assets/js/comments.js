function togglePostCommentBox(button) {
  var postSection = button.closest(".post");
  var postCommentTextareaContainer = postSection.querySelector(
    ".comment-textarea-container"
  );

  if (postCommentTextareaContainer) {
    if (
      postCommentTextareaContainer.style.display === "none" ||
      postCommentTextareaContainer.style.display === ""
    ) {
      postCommentTextareaContainer.style.display = "block";
    } else {
      postCommentTextareaContainer.style.display = "none";
    }
  } else {
    console.error("Error: .comment-textarea-container not found in the post.");
  }
}

function toggleCommentBox(button) {
  var commentSection = button.closest(".comment-in-section");
  var commentTextareaContainer = commentSection.querySelector(
    ".comment-textarea-container"
  );

  if (
    commentTextareaContainer.style.display === "none" ||
    commentTextareaContainer.style.display === ""
  ) {
    commentTextareaContainer.style.display = "block";
  } else {
    commentTextareaContainer.style.display = "none";
  }
}

function submitPostComment(button) {
  var postSection = button.closest(".post");
  var postCommentTextarea = postSection.querySelector(".comment-textarea");
  var commentContent = postCommentTextarea.value.trim();

  if (commentContent) {
    console.log("Post Comment Submitted:", commentContent);

    postCommentTextarea.value = "";
    var postCommentTextareaContainer = postSection.querySelector(
      ".comment-textarea-container"
    );
    postCommentTextareaContainer.style.display = "none";
  } else {
    alert("Please enter a comment.");
  }
}
