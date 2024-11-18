<div class="post-container">
    <div class="post">
        <h1>Image post title</h1>
        <p class="username-text">Posted by <span class="username"><a href="../profile/Profile.php">John Doe</a></span> - Date</p>
        <img src="../assets/img/image.png" alt="Post image" class="post-image">
        <p class="post-text">This is an image post.</p>
        <div class="post-footer">
        <?php include '../components/voting.php'; ?>
    </div>
    </div>
    <?php include '../components/comment-section.php'; ?>
</div>
