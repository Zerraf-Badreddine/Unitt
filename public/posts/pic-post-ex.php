<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/general-homepage.css">
    <link rel="stylesheet" href="../assets/css/generalStyle.css">
    <link rel="stylesheet" href="../assets/css/homepage.css">
    <link rel="stylesheet" href="../assets/css/indv-post-styles.css">
    <link rel="stylesheet" href="../assets/css/uni-noti-resp.css">
    <link rel="stylesheet" href="../assets/css/sidebar-styles.css">
    <link rel="stylesheet" href="../assets/css/notifications-styles.css">
    <link rel="stylesheet" href="../assets/css/comments.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/username_hover.css">


    <script src="https://kit.fontawesome.com/206b034fad.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="header-section">
            <?php include '../components/navbar.php'; ?>
        </div>
        <div class="univerces-bar sidebar">
            <?php include '../components/sidebar.php'; ?>
        </div>
        <div class="posts-section">
            <div class="feed-container">
                <div class="post-container">
                    <div class="post">
                        <h1>Image post title</h1>
                        <p class="username-text">Posted by <span class="username"><a href="../profile/Profile.php">John
                                    Doe</a></span> -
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
                            <button class="comment" onclick="togglePostCommentBox(this)"><i
                                    class="fa-solid fa-comment"></i></button>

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
                                <button class="comment" onclick="toggleCommentBox(this)"><i
                                        class="fa-solid fa-comment"></i></button>
                            </div>
                            <div class="replies-section">
                                <div class="reply">
                                    <p><a href="username">username</a> This is a reply.</p>
                                    <div class="post-footer">
                                        <div class="post-voting">
                                            <button class="vote-btn upvote"><i
                                                    class="fa-solid fa-arrow-up"></i></button>
                                            <span class="vote-count">0</span>
                                            <button class="vote-btn downvote"><i
                                                    class="fa-solid fa-arrow-down"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="reply">
                                    <p><a href="username">username</a> This is a reply.</p>
                                    <div class="post-footer">
                                        <div class="post-voting">
                                            <button class="vote-btn upvote"><i
                                                    class="fa-solid fa-arrow-up"></i></button>
                                            <span class="vote-count">0</span>
                                            <button class="vote-btn downvote"><i
                                                    class="fa-solid fa-arrow-down"></i></button>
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
                                <button class="comment" onclick="toggleCommentBox(this)"><i
                                        class="fa-solid fa-comment"></i></button>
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

            </div>
        </div>
        <div class="notifications-bar notifications-sidebar">
            <?php include '../components/notifications.php'; ?>
        </div>
        <?php include '../components/uni-noti-resp.php'; ?>
    </div>
</body>
<script src="../assets/js/voting.js"></script>
<script src="../assets/js/username_hover.js"></script>
<script src="../assets/js/notification_popup.js"></script>
<script src="../assets/js/user_post.js"></script>
<script src="../assets/js/comments.js"></script>
<script src="../assets/js/scroll-image-home.js"></script>

</html>
