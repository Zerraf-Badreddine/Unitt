<?php
require 'db_connection.php';

$userId = $_SESSION['USERID'] ?? null;
$filter = $_GET['filter'] ?? 'relevant'; 

if ($userId) {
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
        ) AS vote_count,
        COALESCE(SUM(up.Weight), 0) AS tag_priority
    FROM
        POST p
    LEFT JOIN POST_TAG pt ON p.ID = pt.PostID
    LEFT JOIN TAG t ON pt.TagID = t.ID
    LEFT JOIN USER u ON p.Owner = u.USERID
    LEFT JOIN UNIVERSITY un ON u.university_id = un.university_ID
    LEFT JOIN POST_LINK pl ON p.ID = pl.PostID
    LEFT JOIN UserPreferences up ON up.TagID = t.ID AND up.UserID = ?
    GROUP BY
        p.ID, p.Title, p.TextContent, p.UploadTime, u.USERID, u.fname, u.lname, 
        u.bio, u.university_id, un.university_name, pl.URL
    ";

    if ($filter === 'new') {
        $query .= " ORDER BY p.UploadTime DESC";
    } elseif ($filter === 'top') {
        $query .= " ORDER BY vote_count DESC";
    } else { 
        $query .= " ORDER BY tag_priority DESC, p.UploadTime DESC";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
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
    GROUP BY
        p.ID, p.Title, p.TextContent, p.UploadTime, u.USERID, u.fname, u.lname, 
        u.bio, u.university_id, un.university_name, pl.URL
    ";

    if ($filter === 'new') {
        $query .= " ORDER BY p.UploadTime DESC";
    } elseif ($filter === 'top') {
        $query .= " ORDER BY vote_count DESC";
    } else { 
        $query .= " ORDER BY p.UploadTime DESC";
    }

    $result = $conn->query($query);
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $post_id = $row['post_id'];
        $post_title = htmlspecialchars($row['post_title']);
        $post_desc = htmlspecialchars($row['post_desc']);
        $tags = htmlspecialchars($row['tags']);
        $upload_time = $row['post_upload_time'];
        $post_owner = htmlspecialchars($row['post_owner']);
        $post_owner_id = $row['userid'];
        $user_bio = htmlspecialchars($row['user_bio']);
        $university_name = htmlspecialchars($row['university_name']);
        $post_link = $row['post_link'];
        $formatted_time = date('F j, Y, g:i a', strtotime($upload_time));
        $vote_count = $row['vote_count'] ?? 0;


        $image_query = "SELECT File FROM POST_IMAGE WHERE PostID = $post_id";
        $image_result = $conn->query($image_query);
        $images = [];
        if ($image_result->num_rows > 0) {
            while ($image_row = $image_result->fetch_assoc()) {
                $images[] = $image_row['File'];
            }
        }

        echo '<div class="post" data-post-id="' . $post_id . '">';

        $post_class = '';
        $link_href = '../posts/post.php?id=' . $post_id;
        if (!empty($images)) {
            $post_class = 'image-post';
        } elseif (!empty($post_link)) {
            $post_class = 'link-post';
        } else {
            $post_class = 'text-post';
        }

        echo '
        <div class="post-content ' . $post_class . '">
            <div class="cont-usr-menu">
                <div class="username" data-user-id="' . $post_owner_id . '" onmouseover="showCard(event, this)" onmouseout="hideCard()">
                    <a href="../profile/Profile.php?userid=' . $post_owner_id . '">' . $post_owner . '</a>
                </div>
                <div class="user-card" id="user-card-' . $post_owner_id . '" style="display: none;">
                    <div class="user-details">
                        <p id="user-name_hover" class="user-name_hover">' . $post_owner . '</p>
                        <p id="user-school" class="user-school">' . $university_name . '</p>
                        <p id="user-bio" class="user-bio">' . $user_bio . '</p>
                    </div>
                </div>
                <div class="menu-wrapper">
                    <button class="three-dots-btn">•••</button>
                    <div class="menu-popup">
                        <button class="menu-item" onclick="openReportModal(' . $post_id . ')">Report</button>
                    </div>
                    <div id="reportModal" class="modal" style="display: none;">
                        <div class="modal-content">
                            <span class="close-btn" onclick="closeReportModal()">&times;</span>
                            <h2>Report Post</h2>
                            <form action="../../private/report-post.php" method="POST">
                                <input type="hidden" name="post_id" id="reportPostId" value="">
                                <label for="reason">Reason:</label>
                                <textarea name="reason" id="reason" rows="4" required></textarea>
                                <button type="submit">Submit Report</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>';

        echo '<a href="' . $link_href . '">
            <div class="post-header">
                <h2>' . $post_title . '</h2>
            </div>';

        if (!empty($tags)) {
            echo '<div class="filters"><p class="filter">' . $tags . '</p></div>';
        }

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

        echo '<p class="post-desc">' . $post_desc . '</p>';
        if (!empty($post_link)) {
            echo '<p class="post-link"><a class="link-in-post" href="' . $post_link . '" target="_blank">' . $post_link . '</a></p>';
        }

        echo '</a></div>';

        echo '
        <div class="post-footer" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="post-voting" style="display: flex; align-items: center;">
                <button class="vote-btn upvote"><i class="fa-solid fa-arrow-up"></i></button>
                <span class="vote-count">' . $vote_count . '</span>
                <button class="vote-btn downvote"><i class="fa-solid fa-arrow-down"></i></button>
                <button class="comment" onclick="togglePostCommentBox(this)"><i class="fa-solid fa-comment"></i></button>
            </div>
            <div class="post-date" style="font-size: 0.9em; color: gray;">
                ' . $formatted_time . '
            </div>
        </div>
        </div>';
    }
} else {
    echo "No posts available.";
}
?>

