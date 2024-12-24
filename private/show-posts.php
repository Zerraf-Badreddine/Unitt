<?php
include 'db_connection.php';

$query = "
    SELECT
        p.ID AS post_id,
        p.Title AS post_title,
        p.TextContent AS post_desc,
        p.UploadTime AS post_upload_time,
        p.VoteCount AS post_vote_count,
        GROUP_CONCAT(t.Name SEPARATOR ', ') AS tags,
        CONCAT(u.fname, ' ', u.lname) AS post_owner,
        u.USERID AS userid,
        u.bio AS user_bio,
        u.university_id AS university_id,
        un.university_name AS university_name,
        pl.URL AS post_link
    FROM
        POST p
    LEFT JOIN POST_TAG pt ON p.ID = pt.PostID
    LEFT JOIN TAG t ON pt.TagID = t.ID
    LEFT JOIN USER u ON p.Owner = u.USERID
    LEFT JOIN UNIVERSITY un ON u.university_id = un.university_ID
    LEFT JOIN POST_LINK pl ON p.ID = pl.PostID
    GROUP BY
        p.ID, pl.URL
    ORDER BY
        p.UploadTime DESC;
";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $post_id = $row['post_id'];
        $post_title = htmlspecialchars($row['post_title']);
        $post_desc = htmlspecialchars($row['post_desc']);
        $tags = htmlspecialchars($row['tags']);
        $vote_count = $row['post_vote_count'];
        $upload_time = $row['post_upload_time'];
        $post_owner = htmlspecialchars($row['post_owner']);
        $post_owner_id = $row['userid'];
        $user_bio = htmlspecialchars($row['user_bio']);
        $university_name = htmlspecialchars($row['university_name']);
        $post_link = $row['post_link'];
        $formatted_time = date('F j, Y, g:i a', strtotime($upload_time));
        $image_query = "SELECT File FROM POST_IMAGE WHERE PostID = $post_id";
        $image_result = $conn->query($image_query);
        $images = [];
        if ($image_result->num_rows > 0) {
            while ($image_row = $image_result->fetch_assoc()) {
                $images[] = $image_row['File'];
            }
        }

        echo '<div class="post" data-post-id="' . $post_id . '">';

        if (!empty($images) && !empty($post_link)) {
            echo '
            <div class="post-content image-link-post">
                <div class="cont-usr-menu">
                    <div class="username" data-user-name="' . $post_owner . '" onmouseover="showCard(event)" onmouseout="hideCard()">
                        <a href="../profile/Profile.php?userid=' . $post_owner_id . '">' . $post_owner . '</a>
                    </div>

                    <div id="user-card" class="user-card" style="display: none;">
                        <img id="profile-picture" src="../assets/img/default_user.jpg" alt="Profile Picture" class="profile-picture">
                        <div class="user-details">
                            <p id="user-name_hover" class="user-name_hover">' . $post_owner . '</p>
                            <p id="user-school" class="user-school">' . $university_name . '</p>
                            <p id="user-bio" class="user-bio">' . $user_bio . '</p>
                        </div>
                    </div>
                    <div class="menu-wrapper">
                        <button class="three-dots-btn">•••</button>
                        <div class="menu-popup">
                            <button class="menu-item">Report</button>
                        </div>
                    </div>
                </div>
                <a href="../homepage/text-post-ex.php?id=' . $post_id . '">
                    <div class="post-header">
                        <h2>' . $post_title . '</h2>
                    </div>';
            if (!empty($tags)) {
                echo '
                    <div class="filters">
                        <p class="filter">' . $tags . '</p>
                    </div>';
            }
            echo '
                </a>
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
            echo '  </div>
                    <p class="post-desc">' . $post_desc . '</p>
                    <p class="post-link"><a href="' . $post_link . '" target="_blank">' . $post_link . '</a></p>
            </div>';
        } else if (!empty($images)) {
            echo '
            <div class="post-content image-post">
                <div class="cont-usr-menu">
                    <div class="username" data-user-name="' . $post_owner . '" onmouseover="showCard(event)" onmouseout="hideCard()">
                        <a href="../profile/Profile.php?userid=' . $post_owner_id . '">' . $post_owner . '</a>
                    </div>

                    <div id="user-card" class="user-card" style="display: none;">
                        <img id="profile-picture" src="../assets/img/default_user.jpg" alt="Profile Picture" class="profile-picture">
                        <div class="user-details">
                            <p id="user-name_hover" class="user-name_hover">' . $post_owner . '</p>
                            <p id="user-school" class="user-school">' . $university_name . '</p>
                            <p id="user-bio" class="user-bio">' . $user_bio . '</p>
                        </div>
                    </div>
                    <div class="menu-wrapper">
                        <button class="three-dots-btn">•••</button>
                        <div class="menu-popup">
                            <button class="menu-item">Report</button>
                        </div>
                    </div>
                </div>
                <a href="../homepage/pic-post-ex.php?id=' . $post_id . '">
                    <div class="post-header">
                        <h2>' . $post_title . '</h2>
                    </div>';
            if (!empty($tags)) {
                echo '
                    <div class="filters">
                        <p class="filter">' . $tags . '</p>
                    </div>';
            }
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
            echo '  </div>
                    <p class="post-desc">' . $post_desc . '</p>
                </a>
            </div>';
        } else if (!empty($post_link)) {
            echo '
            <div class="post-content link-post">
                <div class="cont-usr-menu">
                    <div class="username" data-user-name="' . $post_owner . '" onmouseover="showCard(event)" onmouseout="hideCard()">
                        <a href="../profile/Profile.php?userid=' . $post_owner_id . '">' . $post_owner . '</a>
                    </div>
        
                    <div id="user-card" class="user-card" style="display: none;">
                        <img id="profile-picture" src="../assets/img/default_user.jpg" alt="Profile Picture" class="profile-picture">
                        <div class="user-details">
                            <p id="user-name_hover" class="user-name_hover">' . $post_owner . '</p>
                            <p id="user-school" class="user-school">' . $university_name . '</p>
                            <p id="user-bio" class="user-bio">' . $user_bio . '</p>
                        </div>
                    </div>
                    <div class="menu-wrapper">
                        <button class="three-dots-btn">•••</button>
                        <div class="menu-popup">
                            <button class="menu-item">Report</button>
                        </div>
                    </div>
                </div>
                <a href="../homepage/text-post-ex.php?id=' . $post_id . '">
                    <div class="post-header">
                        <h2>' . $post_title . '</h2>
                    </div>';
            if (!empty($tags)) {
                echo '
                    <div class="filters">
                        <p class="filter">' . $tags . '</p>
                    </div>';
            }
            echo '
                    <p class="post-desc">' . $post_desc . '</p>
                    <p class="post-link"><a href="' . $post_link . '" target="_blank">' . $post_link . '</a></p>
            </div>';
        } else {
            echo '
            <div class="post-content text-post">
                <div class="cont-usr-menu">
                    <div class="username" data-user-name="' . $post_owner . '" onmouseover="showCard(event)" onmouseout="hideCard()">
                        <a href="../profile/Profile.php?userid=' . $post_owner_id . '">' . $post_owner . '</a>
                    </div>

                    <div id="user-card" class="user-card" style="display: none;">
                        <img id="profile-picture" src="../assets/img/default_user.jpg" alt="Profile Picture" class="profile-picture">
                        <div class="user-details">
                            <p id="user-name_hover" class="user-name_hover">' . $post_owner . '</p>
                            <p id="user-school" class="user-school">' . $university_name . '</p>
                            <p id="user-bio" class="user-bio">' . $user_bio . '</p>
                        </div>
                    </div>
                    <div class="menu-wrapper">
                        <button class="three-dots-btn">•••</button>
                        <div class="menu-popup">
                            <button class="menu-item">Report</button>
                        </div>
                    </div>
                </div>
                <a href="../homepage/text-post-ex.php?id=' . $post_id . '">
                    <div class="post-header">
                        <h2>' . $post_title . '</h2>
                    </div>';
            if (!empty($tags)) {
                echo '
                    <div class="filters">
                        <p class="filter">' . $tags . '</p>
                    </div>';
            }
            echo '
                    <p class="post-desc">' . $post_desc . '</p>
                </a>
            </div>';
        }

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

