<div class="post-container">
    <div class="post">
        <h1>Image post title</h1>
        <p class="username-text">Posted by <span class="username"><a href="../profile/Profile.php">John Doe</a></span> -
            Date</p>
        <div class="image-carousel">
            <div class="carousel-inner">
                <img src="../assets/img/badro.jpg" alt="Post image 1" class="post-image">
                <img src="../assets/img/ibrahim.jpeg" alt="Post image 2" class="post-image">
                <img src="../assets/img/image.png" alt="Post image 3" class="post-image">
            </div>
            <button class="carousel-control prev">&#10094;</button>
            <button class="carousel-control next">&#10095;</button>
        </div>
        <p class="post-text">This is a post.</p>
        <a href="example.com">example.com</a>
        <div class="post-footer">
            <div class="post-voting">
                <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                <span class="vote-count">0</span>
                <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
            </div>
            <button class="comment" onclick="togglePostCommentBox(this)"><i class="fa-solid fa-comment"></i></button>

            <div class="comment-textarea-container" style="display:none;">
                <textarea class="comment-textarea" placeholder="comment..."></textarea>
                <button class="post-comment-btn">Post Comment</button>
            </div>

        </div>
    </div>
    <div class="comments-section">
        <h2>Comments</h2>
        <div class="comment-in-section">
            <p><a href="username">username</a> This is a comment.</p>
            <div class="post-footer">
                <div class="post-voting">
                    <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                    <span class="vote-count">0</span>
                    <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                </div>
                <button class="comment" onclick="toggleCommentBox(this)"><i class="fa-solid fa-comment"></i></button>
            </div>
            <div class="replies-section">
                <div class="reply">
                    <p><a href="username">username</a> This is a reply.</p>
                    <div class="post-footer">
                        <div class="post-voting">
                            <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                            <span class="vote-count">0</span>
                            <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                        </div>
                    </div>
                </div>
                <div class="reply">
                    <p><a href="username">username</a> This is a reply.</p>
                    <div class="post-footer">
                        <div class="post-voting">
                            <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                            <span class="vote-count">0</span>
                            <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="comment-textarea-container" style="display:none;">
                <textarea class="comment-textarea" placeholder="comment..."></textarea>
                <button class="post-comment-btn" onclick="submitPostComment(this)">Post Comment</button>
            </div>
        </div>
        <div class="comment-in-section">
            <p><a href="username">username</a> This is a comment.</p>
            <div class="post-footer">
                <div class="post-voting">
                    <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                    <span class="vote-count">0</span>
                    <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                </div>
                <button class="comment" onclick="toggleCommentBox(this)"><i class="fa-solid fa-comment"></i></button>
            </div>
            <div class="replies-section">
            </div>
            <div class="comment-textarea-container" style="display:none;">
                <textarea class="comment-textarea" placeholder="comment..."></textarea>
                <button class="post-comment-btn" onclick="submitPostComment(this)">Post Comment</button>
            </div>
        </div>
    </div>
</div>
