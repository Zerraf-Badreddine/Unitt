document.querySelectorAll('.post-voting').forEach((votingComponent) => {
    const upvoteButton = votingComponent.querySelector('.upvote');
    const downvoteButton = votingComponent.querySelector('.downvote');
    const voteCountDisplay = votingComponent.querySelector('.vote-count');

    let voteCount = 0;
    let currentVote = null;

    upvoteButton.addEventListener('click', () => {
        if (currentVote === 'upvote') {
            voteCount -= 1;
            currentVote = null;
            upvoteButton.classList.remove('active');
        } else {
            if (currentVote === 'downvote') {
                voteCount += 2; 
                downvoteButton.classList.remove('active');
            } else {
                voteCount += 1;
            }
            currentVote = 'upvote';
            upvoteButton.classList.add('active');
        }
        updateVoteCount();
    });

    downvoteButton.addEventListener('click', () => {
        if (currentVote === 'downvote') {
            voteCount += 1;
            currentVote = null;
            downvoteButton.classList.remove('active');
        } else {
            if (currentVote === 'upvote') {
                voteCount -= 2; 
                upvoteButton.classList.remove('active');
            } else {
                voteCount -= 1;
            }
            currentVote = 'downvote';
            downvoteButton.classList.add('active');
        }
        updateVoteCount();
    });

    function updateVoteCount() {
        voteCountDisplay.textContent = voteCount;
    }
});
