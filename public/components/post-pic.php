<div class="post-container">
    <div class="post">
        <h1>Image post title</h1>
        <p class="username-text">Posted by <span class="username"><a href="../profile/Profile.php">John Doe</a></span> - Date</p>
        <div class="image-carousel">
            <div class="carousel-inner">
                <img src="../assets/img/badro.jpg" alt="Post image 1" class="post-image">
                <img src="../assets/img/ibrahim.jpeg" alt="Post image 2" class="post-image">
                <img src="../assets/img/image.png" alt="Post image 3" class="post-image">
            </div>
            <button class="carousel-control prev">&#10094;</button>
            <button class="carousel-control next">&#10095;</button>
        </div>
        <p class="post-text">This is an image post.</p>
        <div class="post-footer">
        <?php include '../components/voting.php'; ?>
    </div>
    </div>
    <?php include '../components/comment-section.php'; ?>
</div>
