<?php
session_start();
require '../../private/db_connection.php';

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
    if (isset($_SESSION['USERID'])) {
        $logged_in_user_id = $_SESSION['USERID'];
    }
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

$comment_query = "
SELECT
    pc.ID AS comment_id,
    pc.Content AS comment_content,
    pc.UploadTime AS comment_upload_time,
    CONCAT(u.fname, ' ', u.lname) AS comment_owner,
    u.USERID AS comment_owner_id,
    (
        SELECT COALESCE(SUM(v.Value), 0)
        FROM VOTE v
        WHERE v.VotedOnID = pc.ID AND v.Type = 'Comment'
    ) AS comment_vote_count
FROM
    POST_COMMENT pc
LEFT JOIN USER u ON pc.Owner = u.USERID
WHERE
    pc.PostID = $post_id
ORDER BY pc.UploadTime DESC
";

$comment_result = $conn->query($comment_query);

$comments = [];
if ($comment_result->num_rows > 0) {
    while ($comment_row = $comment_result->fetch_assoc()) {
        $comment_id = $comment_row['comment_id'];
        $reply_query = "
        SELECT
            cr.ID AS reply_id,
            cr.Content AS reply_content,
            cr.UploadTime AS reply_upload_time,
            CONCAT(u.fname, ' ', u.lname) AS reply_owner,
            u.USERID AS reply_owner_id,
            (
                SELECT COALESCE(SUM(v.Value), 0)
                FROM VOTE v
                WHERE v.VotedOnID = cr.ID AND v.Type = 'Reply'
            ) AS reply_vote_count
        FROM
            REPLY cr
        LEFT JOIN USER u ON cr.Owner = u.USERID
        WHERE
            cr.CommentID = $comment_id
        ORDER BY cr.UploadTime ASC";

        $reply_result = $conn->query($reply_query);
        $replies = [];
        if ($reply_result->num_rows > 0) {
            while ($reply_row = $reply_result->fetch_assoc()) {
                $replies[] = $reply_row;
            }
        }
        $comment_row['replies'] = $replies;
        $comments[] = $comment_row;
    }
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
    <title><?php echo $post_title ?></title>
</head>

<body>
    <div class="popup-overlay" id="loginPopup">
        <div class="popup">
            <p>You need to log in to perform this action. Would you like to log in or continue as a guest?</p>
            <button class="login-btn" onclick="redirectToLogin()">Log In</button>
            <button class="guest-btn" onclick="closePopup()">Continue as Guest</button>
        </div>
    </div>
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
                        <div style="display:flex; justify-content: space-between;">
                            <h1><?= $post_title ?></h1>
                        </div>
                        <p class="username-text">Posted by <span class="username"><a
                                    href="../profile/Profile.php?userid=<?= $post_owner_id ?>"><?= $post_owner ?></a></span>
                            - <?= $formatted_time ?>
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
                            <a class="link-in-post" href="<?= $post_link ?>" target="_blank"><?= $post_link ?></a>
                        <?php endif; ?>
                        <div class="post-footer">
                            <div class="post-voting" data-post-id="<?= $post_id ?>">
                                <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                                <span class="vote-count"><?= $vote_count ?></span>
                                <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                            </div>
                            <button class="comment"><i class="fa-solid fa-comment"></i></button>
                            <div class="comment-textarea-container" style="display: none;">
                                <textarea id="comment-textarea-<?= $post_id ?>" class="comment-textarea"></textarea>
                                <button class="post-comment-btn" onclick="submitPostComment(this)">Submit</button>
                            </div>
                        </div>
                    </div>
                    <div class="comments-section">
                        <h2>Comments</h2>
                        <?php if (empty($comments)): ?>
                            <p>No comments yet. Be the first to comment!</p>
                        <?php else: ?>
                            <?php foreach ($comments as $comment): ?>
                                <div class="comment-in-section" id="comment-<?= $comment['comment_id'] ?>">
                                    <p>
                                        <a class="username"
                                            href="../profile/Profile.php?userid=<?= $comment['comment_owner_id'] ?>">
                                            <?= htmlspecialchars($comment['comment_owner']) ?>
                                        </a>
                                        <?= htmlspecialchars($comment['comment_content']) ?>
                                    </p>
                                    <div class="post-footer">
                                        <div class="post-voting" data-comment-id="<?= $comment['comment_id'] ?>">
                                            <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                                            <span class="vote-count"><?= $comment['comment_vote_count'] ?></span>
                                            <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                                        </div>
                                        <button class="comment rep"><i class="fa-solid fa-comment"></i></button>
                                        <div class="menu-wrapper">
                                            <button class="three-dots-btn"><i class="fa-solid fa-ellipsis"></i></button>
                                            <div class="menu-popup" style="display: none;">
                                                <?php if (isset($_SESSION['USERID'])): ?>
                                                    <?php if ($logged_in_user_id == $comment['comment_owner_id']): ?>
                                                        <button class="menu-item"
                                                            onclick="enableCommentEdit(<?= $comment['comment_id'] ?>)">Edit</button>
                                                        <button class="menu-item"
                                                            onclick="deleteComment(<?= $comment['comment_id'] ?>)">Delete</button>
                                                    <?php else: ?>
                                                        <button class="menu-item"
                                                            onclick="openReportModal(<?= $comment['comment_id'] ?>, 'Comment')">Report</button>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <button class="menu-item"
                                                        onclick="openReportModal(<?= $comment['comment_id'] ?>, 'Comment')">Report</button>
                                                <?php endif; ?>
                                                <div id="reportModalComment_<?= $comment['comment_id'] ?>" class="modal"
                                                    style="display: none;">
                                                    <div class="modal-content"
                                                        style="position: fixed; top:50%; left:50%; transform: translate(-50%, -50%);">
                                                        <span class="close-btn"
                                                            onclick="closeReportModal('reportModalComment_<?= $comment['comment_id'] ?>')">&times;</span>
                                                        <h2>Report Content</h2>
                                                        <form id="reportFormComment" method="POST"
                                                            action="../../private/report-handler.php">
                                                            <input type="hidden" name="content_id" id="reportContentId">
                                                            <input type="hidden" name="content_type" id="reportContentType">
                                                            <label for="reason">Reason:</label>
                                                            <textarea name="reason" id="reason" rows="4" required></textarea>
                                                            <button type="submit">Submit Report</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="replies-section">
                                        <?php foreach ($comment['replies'] as $reply): ?>
                                            <div class="reply" id="reply-<?= $reply['reply_id'] ?>">
                                                <p>
                                                    <a class="username"
                                                        href="../profile/Profile.php?userid=<?= $reply['reply_owner_id'] ?>">
                                                        <?= htmlspecialchars($reply['reply_owner']) ?>
                                                    </a>
                                                    <?= htmlspecialchars($reply['reply_content']) ?>
                                                </p>
                                                <div class="post-footer">
                                                    <div class="post-voting" data-reply-id="<?= $reply['reply_id'] ?>">
                                                        <button class="vote-btn upvote"><i
                                                                class="fa-solid fa-arrow-up"></i></button>
                                                        <span class="vote-count"><?= $reply['reply_vote_count'] ?></span>
                                                        <button class="vote-btn downvote"><i
                                                                class="fa-solid fa-arrow-down"></i></button>
                                                    </div>
                                                    <div class="menu-wrapper">
                                                        <button class="three-dots-btn"><i class="fa-solid fa-ellipsis"></i></button>
                                                        <div class="menu-popup" style="display: none;">
                                                            <?php if (isset($_SESSION['USERID'])): ?>
                                                                <?php if ($logged_in_user_id == $reply['reply_owner_id']): ?>
                                                                    <button class="menu-item"
                                                                        onclick="enableReplyEdit(<?= $reply['reply_id'] ?>)">Edit</button>
                                                                    <button class="menu-item"
                                                                        onclick="deleteReply(<?= $reply['reply_id'] ?>)">Delete</button>
                                                                <?php else: ?>
                                                                    <button class="menu-item"
                                                                        onclick="openReportModal(<?= $reply['reply_id'] ?>, 'Reply')">Report</button>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <button class="menu-item"
                                                                    onclick="openReportModal(<?= $reply['reply_id'] ?>, 'Reply')">Report</button>
                                                            <?php endif; ?>
                                                            <div id="reportModalReply_<?= $reply['reply_id'] ?>" class="modal"
                                                                style="display: none;">
                                                                <div class="modal-content"
                                                                    style="position: fixed; top:50%; left:50%; transform: translate(-50%, -50%);">
                                                                    <span class="close-btn"
                                                                        onclick="closeReportModal('reportModalReply_<?= $reply['reply_id'] ?>')">&times;</span>
                                                                    <h2>Report Content</h2>
                                                                    <form id="reportFormReply" method="POST"
                                                                        action="../../private/report-handler.php">
                                                                        <input type="hidden" name="content_id" id="reportContentId">
                                                                        <input type="hidden" name="content_type"
                                                                            id="reportContentType">
                                                                        <label for="reason">Reason:</label>
                                                                        <textarea name="reason" id="reason" rows="4"
                                                                            required></textarea>
                                                                        <button type="submit">Submit Report</button>
                                                                    </form>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="comment-textarea-container" style="display:none;">
                                        <textarea class="comment-textarea"
                                            id="reply-textarea-<?= $comment['comment_id'] ?>"></textarea>
                                        <button class="post-comment-btn"
                                            onclick="submitReply(<?= $comment['comment_id'] ?>, this)">Post Reply</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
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
<script src="../assets/js/comments.js"></script>
<script src="../assets/js/reply.js"></script>
<script src="../assets/js/scroll-image-home.js"></script>
<script>
    function checkLogin(event) {
        <?php if (!isset($_SESSION['USERID'])) { ?>
            event.preventDefault();
            event.stopPropagation();
            document.getElementById('loginPopup').style.display = 'flex';
            return false;
        <?php } ?>
        return true;
    }

    function redirectToLogin() {
        window.location.href = '../auth/SignInUp.php';
    }

    function closePopup() {
        document.getElementById('loginPopup').style.display = 'none';
    }

    document.querySelectorAll('.vote-btn, .create-post-btn, .menu-item, .comment').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (!checkLogin(e)) {
                e.preventDefault();
                return;
            }

            if (btn.classList.contains('comment')) {
                if (btn.classList.contains('rep')) {
                    toggleReplyBox(e.target);
                } else {
                    togglePostCommentBox(e.target);
                }
            }
        });
    });

    document.querySelectorAll('.three-dots-btn').forEach(button => {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const menuPopup = this.nextElementSibling;
            const isVisible = menuPopup.style.display === 'block';

            document.querySelectorAll('.menu-popup').forEach(menu => menu.style.display = 'none');

            if (!isVisible) {
                menuPopup.style.display = 'block';
            }
        });
    });


    function hideOtherMenus(currentMenu) {
        document.querySelectorAll('.menu-popup').forEach(menu => {
            if (menu !== currentMenu) {
                menu.style.display = 'none';
            }
        });
    }

    document.addEventListener('click', function () {
        document.querySelectorAll('.menu-popup').forEach(menu => {
            menu.style.display = 'none';
        });
    });


    document.addEventListener('click', function () {
        document.querySelectorAll('.menu-popup').forEach(popup => {
            popup.style.display = 'none';
        });
    });

    document.querySelectorAll('.menu-popup, .modal-content').forEach(el => {
        el.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    });

</script>

<?php if (isset($_SESSION['USERID'])): ?>
    <script>
        function submitPostComment(button) {
            const textarea = button.closest('.comment-textarea-container').querySelector('.comment-textarea');
            const commentContent = textarea.value.trim();

            if (!commentContent) {
                alert('Please enter a comment.');
                return;
            }

            button.style.pointerEvents = 'none';
            const postId = <?= $post_id ?>;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../../private/submit-comment.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                button.disabled = false;
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            };

            xhr.onerror = function () {
                button.disabled = false;
                alert('An error occurred while submitting your comment. Please try again.');
            };

            xhr.send(`post_id=${postId}&comment_content=${encodeURIComponent(commentContent)}`);
        }


        function submitReply(commentId, button) {
            const textarea = button.closest('.comment-textarea-container').querySelector('.comment-textarea');
            const replyContent = textarea.value.trim();

            if (!replyContent) {
                alert('Please enter a reply.');
                return;
            }

            button.style.pointerEvents = 'none'; 

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../../private/submit-reply.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                button.disabled = false;
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            };

            xhr.onerror = function () {
                button.disabled = false;
                alert('An error occurred while submitting your reply. Please try again.');
            };

            xhr.send(`comment_id=${commentId}&reply_content=${encodeURIComponent(replyContent)}`);
        }

    </script>
    <script src="../assets/js/single-voting.js"></script>
    <script src="../assets/js/update-comment.js"></script>
    <script src="../assets/js/update-reply.js"></script>
    <script src="../assets/js/report-comments-replies.js"></script>
<?php endif; ?>

