<div class="post-container">
    <div class="post">
        <h1>Image post title</h1>
        <p class="username-text">Posted by <span class="username">username</span> - Date</p>
        <div class="video-container">
            <iframe src="https://www.youtube.com/embed/ih20l3pJoeU?si=3bvLF7JlffDCv5IQ" title="YouTube video player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <p class="post-text">This is a link post.</p>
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
