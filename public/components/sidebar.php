<div class="sidebar">
    <div class="pinned-section">
        <h2>Pinned UniHubs</h2>
        <?php
        include_once '../../private/db_connection.php';

        if (!isset($_SESSION['USERID'])) {
            echo "<p>Please log in to view your pinned universities.</p>";
        } else {
            $userId = $_SESSION['USERID'];
            $query = "SELECT PINNED_UNIVERSITIES FROM USER WHERE USERID = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if (!$user) {
                echo "<p>User not found or no pinned universities.</p>";
            } else {
                $pinnedUniversities = json_decode($user['PINNED_UNIVERSITIES'], true);
                if (empty($pinnedUniversities)) {
                    echo "<p>No pinned universities.</p>";
                } else {
                    $universityQuery = "SELECT UNIVERSITY_ID, UNIVERSITY_NAME, UNIVERSITY_LOGO, UNIVERSITY_FULL_NAME FROM UNIVERSITY WHERE UNIVERSITY_ID IN (" . implode(",", $pinnedUniversities) . ")";
                    $universityResult = $conn->query($universityQuery);

                    if ($universityResult->num_rows > 0) {
                        while ($university = $universityResult->fetch_assoc()) {
                            $universityName = $university['UNIVERSITY_NAME'];
                            $universityLogo = 'data:image/png;base64,' . base64_encode($university['UNIVERSITY_LOGO']);
                            $universityFullName = $university['UNIVERSITY_FULL_NAME'];
                            echo '
            <a href="../UniHub/unihub.php?university_name=' . urlencode($universityName) . '" class="universe-link">
                <div class="image-container">
                <img src="' . $universityLogo . '" alt="' . $universityName . '" title="' . $universityFullName . '">
                </div>
            </a>';
                        }
                    } else {
                        echo "<p>No pinned universities found in the database.</p>";
                    }
                }
            }
        }
        ?>
    </div>

    <div class="explore-section">
        <h2>Explore</h2>
        <ul class="universe-list">
            <li><a href="../UniHub/unihub.php?university_name=ENSIA">ENSIA</a></li>
            <li><a href="../UniHub/unihub.php?university_name=ESI">ESI</a></li>
            <li><a href="../UniHub/unihub.php?university_name=ESTIN">ESTIN</a></li>
            <a href="../UniHub/unihub.php" class="explore-button">Explore More</a>
        </ul>
        <div class="hide">
            <i class="fa-solid fa-plus"></i>
        </div>
    </div>
</div>