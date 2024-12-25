document.querySelectorAll(".vote-btn").forEach((button) => {
  button.addEventListener("click", function () {
    const postId = this.getAttribute("data-post-id");
    const voteValue = this.classList.contains("upvote") ? 1 : -1;

    fetch("../../private/user-voting.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: new URLSearchParams({
        action: "vote",
        post_id: postId,
        value: voteValue,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        const voteCountElement =
          this.closest(".post-footer").querySelector(".vote-count");
        voteCountElement.textContent = data.vote_count;

        if (voteValue === 1) {
          this.classList.add("active");
          this.closest(".post-footer")
            .querySelector(".downvote")
            .classList.remove("active");
        } else {
          this.classList.add("active");
          this.closest(".post-footer")
            .querySelector(".upvote")
            .classList.remove("active");
        }
      });
  });
});
