<div class="comments-section">
    <h2>Comments</h2>
    <div class="comment-in-section">
        <?php include 'username_hover.php' ?>
        <p>This is a comment.</p>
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
                <p><?php include 'username_hover.php' ?> This is a reply.</p>
                <div class="post-footer">
                    <div class="post-voting">
                        <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                        <span class="vote-count">0</span>
                        <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                    </div>
                </div>
            </div>
            <div class="reply">
                <p><?php include 'username_hover.php' ?> Another reply.</p>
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
        <?php include 'username_hover.php' ?>
        <p>Another comment.</p>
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
