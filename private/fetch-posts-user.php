<?php
require './db_connection.php';

$logged_in_user_id = $_SESSION['USERID'];
$userid = $_GET['userid'];

$query = "
SELECT
    p.ID AS post_id,
    p.Title AS post_title,
    p.TextContent AS post_desc,
    p.UploadTime AS post_upload_time,
    GROUP_CONCAT(DISTINCT t.Name SEPARATOR ', ') AS tags,
    (
        SELECT COALESCE(SUM(v.Value), 0)
        FROM VOTE v
        WHERE v.VotedOnID = p.ID AND v.Type = 'Post'
    ) AS vote_count,
    pl.URL AS post_link,
    (
        SELECT v.Value
        FROM VOTE v
        WHERE v.VotedOnID = p.ID AND v.Type = 'Post' AND v.Owner = ?
        LIMIT 1
    ) AS user_vote
FROM
    POST p
LEFT JOIN POST_TAG pt ON p.ID = pt.PostID
LEFT JOIN TAG t ON pt.TagID = t.ID
LEFT JOIN POST_LINK pl ON p.ID = pl.PostID
WHERE
    p.Owner = ?
GROUP BY
    p.ID, p.Title, p.TextContent, p.UploadTime, pl.URL
ORDER BY
    p.UploadTime DESC;
";

$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $logged_in_user_id, $userid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $post_id = $row['post_id'];
        $post_title = htmlspecialchars($row['post_title']);
        $post_desc = htmlspecialchars($row['post_desc']);
        $tags = htmlspecialchars($row['tags']);
        $upload_time = $row['post_upload_time'];
        $formatted_time = date('F j, Y, g:i a', strtotime($upload_time));
        $vote_count = $row['vote_count'] ?? 0;
        $post_link = $row['post_link'];
        $user_vote = $row['user_vote'];

        $image_query = "SELECT File FROM POST_IMAGE WHERE PostID = ?";
        $image_stmt = $conn->prepare($image_query);
        $image_stmt->bind_param("i", $post_id);
        $image_stmt->execute();
        $image_result = $image_stmt->get_result();

        $images = [];
        if ($image_result->num_rows > 0) {
            while ($image_row = $image_result->fetch_assoc()) {
                $images[] = $image_row['File'];
            }
        }

        echo '<div id="post-' . $post_id . '" class="post" style="position: relative;">';

        $post_class = '';
        $link_href = '';
        if (!empty($images)) {
            $post_class = 'image-post';
            $link_href = '../homepage/pic-post-ex.php?id=' . $post_id;
        } elseif (!empty($post_link)) {
            $post_class = 'link-post';
            $link_href = '../homepage/text-post-ex.php?id=' . $post_id;
        } else {
            $post_class = 'text-post';
            $link_href = '../homepage/text-post-ex.php?id=' . $post_id;
        }

        echo '
        <div class="post-content ' . $post_class . '">
        <div class="post-header">
        <h2 id="post-title-' . $post_id . '" class="post-title" contenteditable="false">' . $post_title . '</h2>
        </div>';

        if (!empty($tags)) {
            echo '<div class="filters"><p class="filter">' . $tags . '</p></div>';
        }

        echo '
        <div class="menu-wrapper" style="position: absolute; top: 10px; right: 10px;">
        <button class="three-dots-btn">•••</button>
        <div class="menu-popup" style="display: none;">';
        if ($logged_in_user_id == $userid) {
            echo '
            <button class="menu-item" onclick="enableEditMode(' . $post_id . ')">Edit</button>
            <button class="menu-item" onclick="deletePost(' . $post_id . ')">Delete</button>';
        } else {
            echo '<button class="menu-item">Report</button>';
        }
        echo '
        </div>
        </div>';

        if (!empty($images)) {
            echo '
            <div class="image-carousel">
            <div class="carousel-inner">';
            foreach ($images as $image) {
                $image_data = base64_encode($image);
                echo '<img src="data:image/jpeg;base64,' . $image_data . '" alt="Post Image">';
            }
            echo '</div>';
            if (count($images) > 1) {
                echo '
                <button class="carousel-control prev">&#10094;</button>
                <button class="carousel-control next">&#10095;</button>';
            }
            echo '</div>';
        }
        echo '<p id="post-desc-' . $post_id . '" class="post-desc" contenteditable="false">' . $post_desc . '</p>';
        if (!empty($post_link)) {
            echo '<p class="post-link"><a class="link-in-post" href="' . $post_link . '" target="_blank">' . $post_link . '</a></p>';
        }

        echo '
        <div class="edit-controls" id="edit-controls-' . $post_id . '" style="display: none; margin-top: 10px;">
        <button onclick="savePostChanges(' . $post_id . ')">Save</button>
        <button onclick="cancelEdit(' . $post_id . ')">Cancel</button>
        </div>';

        echo '
        <div class="post-footer" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="post-voting" style="display: flex; align-items: center;">
        <button class="vote-btn upvote' . ($user_vote == 1 ? ' active' : '') . '" data-post-id="' . $post_id . '"><i class="fa-solid fa-arrow-up"></i></button>
        <span class="vote-count">' . $vote_count . '</span>
        <button class="vote-btn downvote' . ($user_vote == -1 ? ' active' : '') . '" data-post-id="' . $post_id . '"><i class="fa-solid fa-arrow-down"></i></button>
        <button class="comment" onclick="togglePostCommentBox(this)"><i class="fa-solid fa-comment"></i></button>
        </div>
        <div class="post-date" style="font-size: 0.9em; color: gray;">
        ' . $formatted_time . '
        </div>
        </div>
        </div>
        </div>';
    }
} else {
    echo "No posts available for this user.";
}

$stmt->close();


?>

<script>
    function deletePost(post_id) {
        if (confirm("Are you sure you want to delete this post?")) {
            const postData = new FormData();
            postData.append('post_id', post_id);
            postData.append('user_id', <?php echo $logged_in_user_id; ?>);

            fetch('../../private/delete-post.php', {
                method: 'POST',
                body: postData
            })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    if (data === "Post deleted successfully.") {
                        document.getElementById('post-' + post_id).remove();
                    }
                })
                .catch(error => {
                    alert('Error deleting post: ' + error);
                });
        }
    }

</script>
