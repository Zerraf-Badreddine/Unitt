<div class="post-container">
    <div class="post">
        <h1>Image post title</h1>
        <p class="username-text">Posted by <span class="username">username</span> - Date</p>
        <img src="../assets/img/image.png" alt="Post image" class="post-image">
        <p class="post-text">This is an image post.</p>
        <div class="post-footer">
            <div class="post-voting">
                <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                <span class="vote-count">123</span>
                <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
            </div>
            <button class="comment"><i class="fa-solid fa-comment"></i></button>
            <button class="share"><i class="fa-solid fa-share"></i></button>
        </div>
    </div>
    <?php include '../components/comment-section.php'; ?>
</div>
