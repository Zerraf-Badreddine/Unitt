document
  .getElementById("postForm")
  .addEventListener("submit", function (event) {
    event.preventDefault();
    let isValid = true;

    const title = document.getElementById("postTitle");
    const titleError = document.getElementById("titleError");
    if (title.value.trim() === "") {
      setError(title, titleError, "Post title is required.");
      isValid = false;
    } else {
      clearError(title, titleError);
    }

    const textContentGroup = document.getElementById("textContentGroup");
    const linkContentGroup = document.getElementById("linkContentGroup");
    const mediaContentGroup = document.getElementById("mediaContentGroup");

    if (
      textContentGroup.style.display === "block" &&
      document.getElementById("postText").value.trim() === ""
    ) {
      const textError = document.getElementById("textError");
      setError(
        document.getElementById("postText"),
        textError,
        "Post content is required."
      );
      isValid = false;
    } else if (textContentGroup.style.display === "block") {
      clearError(
        document.getElementById("postText"),
        document.getElementById("textError")
      );
    }

    if (
      linkContentGroup.style.display === "block" &&
      document.getElementById("postLink").value.trim() === ""
    ) {
      const linkError = document.getElementById("linkError");
      setError(
        document.getElementById("postLink"),
        linkError,
        "Post content is required."
      );
      isValid = false;
    } else if (linkContentGroup.style.display === "block") {
      const linkContent = document.getElementById("postLink");
      const linkError = document.getElementById("linkError");
      if (!isValidURL(linkContent.value)) {
        setError(linkContent, linkError, "The provided URL is not valid.");
        isValid = false;
      } else {
        clearError(linkContent, linkError);
      }
    }

    if (
      mediaContentGroup.style.display === "block" &&
      !document.getElementById("file").files.length
    ) {
      const mediaError = document.getElementById("mediaError");
      setError(
        document.getElementById("file"),
        mediaError,
        "Post content is required"
      );
      isValid = false;
    } else if (mediaContentGroup.style.display === "block") {
      const mediaContent = document.getElementById("file");
      const mediaError = document.getElementById("mediaError");

      if (!isValidMedia(mediaContent.files[0])) {
        setError(
          mediaContent,
          mediaError,
          "Please upload a valid image or video under 2MB."
        );
        isValid = false;
      } else {
        clearError(mediaContent, mediaError);
      }
    }

    if (isValid) {
      this.submit();
    }
  });

function isValidURL(url) {
  try {
    new URL(url);
    return true;
  } catch (e) {
    return false;
  }
}

function isValidMedia(file) {
  if (!file) return false;

  const validTypes = [
    "image/jpeg",
    "image/png",
    "image/gif",
    "video/mp4",
    "video/webm",
    "video/ogg",
  ];

  if (!validTypes.includes(file.type)) {
    return false;
  }

  if (file.size > 2 * 1024 * 1024) {
    return false;
  }

  return true;
}
