document.querySelectorAll(".post-voting").forEach((votingComponent) => {
  const upvoteButton = votingComponent.querySelector(".upvote");
  const downvoteButton = votingComponent.querySelector(".downvote");
  const voteCountDisplay = votingComponent.querySelector(".vote-count");
  const postId = votingComponent.closest(".post").dataset.postId;

  let voteCount = parseInt(voteCountDisplay.textContent) || 0;
  let currentVote = null;

  function updateVoteState(vote) {
    const formData = new FormData();
    formData.append("post_id", postId);
    formData.append("vote_type", vote);

    fetch("http://localhost/unitt/private/update-vote.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          voteCount = data.new_vote_count;
          voteCountDisplay.textContent = voteCount;
        }
      });
  }

  fetch(`http://localhost/unitt/private/check-vote.php?post_id=${postId}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.user_vote === "upvote") {
        currentVote = "upvote";
        upvoteButton.classList.add("active");
      } else if (data.user_vote === "downvote") {
        currentVote = "downvote";
        downvoteButton.classList.add("active");
      }
    });

  upvoteButton.addEventListener("click", () => {
    if (currentVote === "upvote") {
      currentVote = null;
      voteCount--;
      upvoteButton.classList.remove("active");
      updateVoteState("remove");
    } else {
      if (currentVote === "downvote") {
        voteCount += 2;
        downvoteButton.classList.remove("active");
      } else {
        voteCount++;
      }
      currentVote = "upvote";
      upvoteButton.classList.add("active");
      updateVoteState("upvote");
    }
    voteCountDisplay.textContent = voteCount;
  });

  downvoteButton.addEventListener("click", () => {
    if (currentVote === "downvote") {
      currentVote = null;
      voteCount++;
      downvoteButton.classList.remove("active");
      updateVoteState("remove");
    } else {
      if (currentVote === "upvote") {
        voteCount -= 2;
        upvoteButton.classList.remove("active");
      } else {
        voteCount--;
      }
      currentVote = "downvote";
      downvoteButton.classList.add("active");
      updateVoteState("downvote");
    }
    voteCountDisplay.textContent = voteCount;
  });
});
