<?php
require_once '../conn.php';
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['idUnivReq'], $data['action'])) {
        echo json_encode(["success" => false, "message" => "Invalid request data."]);
        exit;
    }

    $idUnivReq = $data['idUnivReq'];
    $action = $data['action'];

    if (!in_array($action, ['accepted', 'refused'])) {
        echo json_encode(["success" => false, "message" => "Invalid action specified."]);
        exit;
    }

    handleContribution($idUnivReq, $action);
    exit;
}

function handleContribution($idUnivReq, $action)
{
    $conn = getDbConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $conn->beginTransaction();

        // Get admin ID from session
        $adminId = $_SESSION['user_id'];

        // Set current date and time
        $handledDate = date("Y-m-d H:i:s");

        // Update the contribution's status, admin ID, and handled date
        $stmt = $conn->prepare("
            UPDATE contributions 
            SET is_handled = ?, admin_id = ?, handled_date = ?
            WHERE ID_univ_req = ?
        ");
        $stmt->execute([$action, $adminId, $handledDate, $idUnivReq]);

        $conn->commit();
        echo json_encode(["success" => true, "message" => ucfirst($action) . " action completed."]);
    } catch (Exception $e) {
        $conn->rollBack();
        error_log("Error handling contribution: " . $e->getMessage());
        echo json_encode(["success" => false, "message" => "Failed to handle contribution: " . $e->getMessage()]);
    }
}

function fetchPendingContributions()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $query = "
        SELECT 
            c.ID_univ_req, 
            c.user_id, 
            CONCAT(u.FNAME, ' ', u.LNAME) AS user_name,
            u.REGISTER_EMAIL, 
            u.USER_ROLE,
            u.profile_pic,
            un.university_name, 
            y.year_name, 
            m.module_name, 
            c.title, 
            c.content_type, 
            c.uploaded_file, 
            c.description, 
            c.submission_date
        FROM contributions c
        INNER JOIN USER u ON c.user_id = u.USERID
        INNER JOIN UNIVERSITY un ON c.university_id = un.university_id
        INNER JOIN year y ON c.year_id = y.ID_year AND y.university_id = un.university_id
        INNER JOIN modules_uh m ON c.module_id = m.ID_module AND m.year_id = y.ID_year
        WHERE c.is_handled = 'pending'
        ORDER BY c.submission_date DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchHandledContributions()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $query = "
        SELECT 
            c.ID_univ_req, 
            c.user_id, 
            CONCAT(u.FNAME, ' ', u.LNAME) AS user_name,
            u.REGISTER_EMAIL, 
            u.USER_ROLE,
            u.profile_pic,
            un.university_name, 
            y.year_name, 
            m.module_name, 
            c.title, 
            c.content_type, 
            c.uploaded_file, 
            c.description, 
            c.submission_date, 
            c.is_handled, 
            c.handled_date, 
            c.admin_id
        FROM contributions c
        INNER JOIN USER u ON c.user_id = u.USERID
        INNER JOIN UNIVERSITY un ON c.university_id = un.university_id
        INNER JOIN year y ON c.year_id = y.ID_year AND y.university_id = un.university_id
        INNER JOIN modules_uh m ON c.module_id = m.ID_module AND m.year_id = y.ID_year
        WHERE c.is_handled IN ('accepted', 'refused')
        ORDER BY c.handled_date DESC
        LIMIT 5";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniVerse Requests</title>
    <link rel="stylesheet" href="../assets/css/main/universe_requests.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">

</head>

<div class="container">
    <?php include("../components/sidebar.php"); ?>
    <main class="content">
        <header>
            <h1 class="txt title">
                <i class="fa-solid fa-folder-plus"></i>
                <span>UniVerse Requests</span>
            </h1>
        </header>

        <section class="requests-list">
            <div class="search-filter">
                <input type="text" placeholder="Search users..." class="search-bar">
                <div class="filters">
                    <button class="btn filter-btn active">All</button>
                    <button class="btn filter-btn">Students</button>
                    <button class="btn filter-btn">Teachers</button>
                    <input type="date">
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th colspan="8">
                                <h3>
                                    <i class="fa-solid fa-folder-plus"></i>
                                    <span>Contribute Requests</span>
                                </h3>
                            </th>
                        </tr>
                        <tr>
                            <th>User Info</th>
                            <th>Role</th>
                            <th>University</th>
                            <th>Year/Semester</th>
                            <th>Module</th>
                            <th>Date</th>
                            <th id="overview-btn">Overview</th>
                            <th>Action</th>
                    </thead>
                    <?php $pendingContributions = fetchPendingContributions(); ?>
                    <tbody>
                        <?php foreach ($pendingContributions as $contribution): ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic"
                                            src="data:image/jpeg;base64,<?= base64_encode($contribution['profile_pic']); ?>"
                                            alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name"><?= htmlspecialchars($contribution['user_name']); ?></a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:<?= htmlspecialchars($contribution['REGISTER_EMAIL']); ?>">Send
                                                    Mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role"><?= htmlspecialchars($contribution['USER_ROLE']); ?></div>
                                </td>
                                <td>
                                    <div class="school"><?= htmlspecialchars($contribution['university_name']); ?></div>
                                </td>
                                <td>
                                    <div class="y-s"><?= htmlspecialchars($contribution['year_name']); ?></div>
                                </td>
                                <td class="module">
                                    <?= htmlspecialchars($contribution['module_name']); ?>
                                </td>
                                <td>
                                    <div class="date">
                                        <span><?= htmlspecialchars($contribution['submission_date']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="overview">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Overview</span>
                                    </div>
                                    <div class="overlay">
                                        <div class="popup">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            <div class="title"><?= htmlspecialchars($contribution['title']); ?></div>
                                            <div class="description"><?= htmlspecialchars($contribution['description']); ?>
                                            </div>
                                            <div class="file">
                                                <iframe
                                                    src="data:application/pdf;base64,<?= base64_encode($contribution['uploaded_file']); ?>"
                                                    width="100%" height="500px"></iframe>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn accept"
                                            data-id="<?= htmlspecialchars($contribution['ID_univ_req']); ?>"
                                            data-action="accepted">
                                            Accept
                                        </button>
                                        <button class="btn refuse"
                                            data-id="<?= htmlspecialchars($contribution['ID_univ_req']); ?>"
                                            data-action="refused">
                                            Refuse
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>

        </section>


        <section class="handeled-requests-list">
            <div class="search-filter">
                <input type="text" placeholder="Search users..." class="search-bar">
                <div class="filters">
                    <button class="btn filter-btn active">All</button>
                    <button class="btn filter-btn">Students</button>
                    <button class="btn filter-btn">Teachers</button>
                    <input type="date">
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th colspan="8">
                                <h3>
                                    <i class="fa-solid fa-folder-plus"></i>
                                    <span>Handeled Requests</span>
                                </h3>
                            </th>
                        </tr>
                        <tr>
                            <th>User Info</th>
                            <th>Role</th>
                            <th>University</th>
                            <th>Year/Semester</th>
                            <th>Module</th>
                            <th id="overview-btn">Overview</th>
                            <th>Action</th>
                            <th>Admin</th>
                            <th>Date</th>
                    </thead>
                    <tbody>
                        <?php
                        $handledContributions = fetchHandledContributions();
                        if (!empty($handledContributions)):
                            foreach ($handledContributions as $contribution):
                                ?>
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <img class="profile-pic"
                                                src="data:image/jpeg;base64,<?= base64_encode($contribution['profile_pic']); ?>"
                                                alt="User Image">
                                            <div class="info">
                                                <div class="info-name">
                                                    <a target="_blank" href="../../public/profile/Profile.php" class="name">
                                                        <?= htmlspecialchars($contribution['user_name']); ?>
                                                    </a>
                                                </div>
                                                <div class="email">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?= htmlspecialchars($contribution['REGISTER_EMAIL']); ?>">send
                                                        mail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="role <?= strtolower(htmlspecialchars($contribution['USER_ROLE'])); ?>">
                                            <?= htmlspecialchars($contribution['USER_ROLE']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="school"><?= htmlspecialchars($contribution['university_name']); ?></div>
                                    </td>
                                    <td>
                                        <div class="y-s"><?= htmlspecialchars($contribution['year_name']); ?></div>
                                    </td>
                                    <td class="module">
                                        <?= htmlspecialchars($contribution['module_name']); ?>
                                    </td>
                                    <td>
                                        <div class="overview">
                                            <i class="fa-solid fa-eye"></i>
                                            <span>Overview</span>
                                        </div>
                                        <div class="overlay">
                                            <div class="popup">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                <div class="title"><?= htmlspecialchars($contribution['title']); ?></div>
                                                <div class="description"><?= htmlspecialchars($contribution['description']); ?>
                                                </div>
                                                <div class="file">
                                                    <iframe
                                                        src="data:application/pdf;base64,<?= base64_encode($contribution['uploaded_file']); ?>"
                                                        width="100%" height="500px"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="actions <?= htmlspecialchars($contribution['is_handled']); ?>">
                                            <?php if ($contribution['is_handled'] === 'refused'): ?>
                                                <i class="fa-regular fa-circle-xmark"></i> <span>Rejected</span>
                                            <?php else: ?>
                                                <i class="fa-regular fa-circle-check"></i> <span>Accepted</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="admin"><?= htmlspecialchars($contribution['admin_id']); ?></div>
                                    </td>

                                    <td>
                                        <div class="date">
                                            <span><?= htmlspecialchars(date("m/d/Y H:i", strtotime($contribution['handled_date']))); ?></span>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            endforeach;
                        else:
                            ?>
                            <tr>
                                <td colspan="9">No handled contributions found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>

            </div>

        </section>

    </main>
</div>
<script src="../assets/js/sidebar.js"></script>
<script src="../assets/js/filter.js"></script>
<script src="../assets/js/main/contributions.js"></script>
<script>
    const overviewButtons = document.querySelectorAll(".overview");
    const overlays = document.querySelectorAll(".overlay");

    overviewButtons.forEach((btn, index) => {
        const overlay = overlays[index];
        const closeBtn = overlay.querySelector(".fa-circle-xmark");

        btn.addEventListener("click", () => {
            overlay.style.display = "flex";
        });

        closeBtn.addEventListener("click", () => {
            overlay.style.display = "none";
        });
    });
</script>

</body>

</html>