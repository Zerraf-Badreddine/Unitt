<?php
include '../../private/db_connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid post ID.");
}

$post_id = intval($_GET['id']);

$query = "
SELECT
    p.ID AS post_id,
    p.Title AS post_title,
    p.TextContent AS post_desc,
    p.UploadTime AS post_upload_time,
    GROUP_CONCAT(DISTINCT t.Name SEPARATOR ', ') AS tags,
    CONCAT(u.fname, ' ', u.lname) AS post_owner,
    u.USERID AS userid,
    u.bio AS user_bio,
    u.university_id AS university_id,
    un.university_name AS university_name,
    pl.URL AS post_link,
    (
        SELECT COALESCE(SUM(v.Value), 0)
        FROM VOTE v
        WHERE v.VotedOnID = p.ID AND v.Type = 'Post'
    ) AS vote_count
FROM
    POST p
LEFT JOIN POST_TAG pt ON p.ID = pt.PostID
LEFT JOIN TAG t ON pt.TagID = t.ID
LEFT JOIN USER u ON p.Owner = u.USERID
LEFT JOIN UNIVERSITY un ON u.university_id = un.university_ID
LEFT JOIN POST_LINK pl ON p.ID = pl.PostID
WHERE p.ID = $post_id
GROUP BY
    p.ID, p.Title, p.TextContent, p.UploadTime, u.USERID, u.fname, u.lname, 
    u.bio, u.university_id, un.university_name, pl.URL
";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $post_title = htmlspecialchars($row['post_title']);
    $post_desc = htmlspecialchars($row['post_desc']);
    $tags = htmlspecialchars($row['tags']);
    $upload_time = $row['post_upload_time'];
    $formatted_time = date('F j, Y, g:i a', strtotime($upload_time));
    $post_owner = htmlspecialchars($row['post_owner']);
    $post_owner_id = $row['userid'];
    $user_bio = htmlspecialchars($row['user_bio']);
    $university_name = htmlspecialchars($row['university_name']);
    $post_link = $row['post_link'];
    $vote_count = $row['vote_count'] ?? 0;

    $image_query = "SELECT File FROM POST_IMAGE WHERE PostID = $post_id";
    $image_result = $conn->query($image_query);
    $images = [];
    if ($image_result->num_rows > 0) {
        while ($image_row = $image_result->fetch_assoc()) {
            $images[] = $image_row['File'];
        }
    }
} else {
    die("Post not found.");
}
?>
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
                        <h1><?= $post_title ?></h1>
                        <p class="username-text">Posted by <span class="username"><a
                                    href="../profile/Profile.php?userid=<?= $post_owner_id ?>"><?= $post_owner ?></a></span>
                            -
                            <?= $formatted_time ?>
                        </p>
                        <?php if (!empty($images)): ?>
                            <div class="image-carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($images as $image): ?>
                                        <img src="data:image/jpeg;base64,<?= base64_encode($image) ?>" alt="Post image"
                                            class="post-image">
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($images) > 1): ?>
                                    <button class="carousel-control prev">&#10094;</button>
                                    <button class="carousel-control next">&#10095;</button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <p class="post-text"><?= $post_desc ?></p>
                        <?php if (!empty($post_link)): ?>
                            <a href="<?= $post_link ?>" target="_blank"><?= $post_link ?></a>
                        <?php endif; ?>
                        <div class="post-footer">
                            <div class="post-voting" data-post-id="<?= $post_id ?>">
                                <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                                <span class="vote-count"><?= $vote_count ?></span>
                                <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                            </div>
                            <button class="comment" onclick="togglePostCommentBox(this)"><i
                                    class="fa-solid fa-comment"></i></button>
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
<script src="../assets/js/single-voting.js"></script>
<script src="../assets/js/notification_popup.js"></script>
<script src="../assets/js/comments.js"></script>
<script src="../assets/js/scroll-image-home.js"></script>

</html>
