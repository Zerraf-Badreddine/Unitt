<div class="sidebar">
    <div class="pinned-section">
        <h2>Pinned UniVerses</h2>
        <?php
        include_once '../../private/db_connection.php';

        if (!isset($_SESSION['USERID'])) {
            echo "Please log in to view your pinned universities.";
            exit;
        }

        $userId = $_SESSION['USERID'];
        $query = "SELECT PINNED_UNIVERSITIES FROM USER WHERE USERID = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if (!$user) {
            echo "User not found or no pinned universities.";
            exit;
        }
        // if empty array of pinned universes (will change later)
        $pinnedUniversities = json_decode($user['PINNED_UNIVERSITIES'], true);
        if (empty($pinnedUniversities)) {
            echo "No pinned universities.";
            exit;
        }
        $universityQuery = "SELECT UNIVERSITY_ID, UNIVERSITY_NAME, UNIVERSITY_LOGO, UNIVERSITY_FULL_NAME FROM UNIVERSITY WHERE UNIVERSITY_ID IN (" . implode(",", $pinnedUniversities) . ")";
        $universityResult = $conn->query($universityQuery);

        if ($universityResult->num_rows > 0) {
            while ($university = $universityResult->fetch_assoc()) {
                $universityName = $university['UNIVERSITY_NAME'];
                $universityLogo = 'data:image/png;base64,' . base64_encode($university['UNIVERSITY_LOGO']);  // Convert blob to base64 image
                $universityFullName = $university['UNIVERSITY_FULL_NAME'];
                echo '
        <a href="../UniHub/unihub.php?university_name=' . urlencode($universityName) . '" class="universe-link">
            <img src="' . $universityLogo . '" alt="' . $universityName . '" title="' . $universityFullName . '">
        </a>';
            }
        } else {
            echo "No pinned universities found in the database."; // might be changed later too
        }
        ?>

        <a href="#" class="all-pinned-button">View All Pinned</a>
    </div>

    <div class="explore-section">
        <h2>Explore</h2>
        <ul class="universe-list">
            <li><a href="#">USTHB-MI</a></li>
            <li><a href="#">NHSM</a></li>
            <li><a href="#">ENSSA</a></li>
            <a href="../UniHub/unihub.php" class="explore-button">Explore More</a>
        </ul>
        <div class="hide">
            <i class="fa-solid fa-plus"></i>
        </div>
    </div>
</div>