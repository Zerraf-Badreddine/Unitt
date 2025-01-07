<?php

require_once '../conn.php';
require_once './shared_func.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("POST request received."); // Debug: Log POST request

    $data = json_decode(file_get_contents('php://input'), true);
    error_log("Parsed data: " . print_r($data, true)); // Debug: Log parsed input data

    if (!isset($data['action'], $data['reportId'], $data['reporterId'], $data['violatorId'])) {
        error_log("Invalid request data: Missing required fields."); // Debug: Log missing fields
        echo json_encode(["success" => false, "message" => "Invalid request."]);
        exit;
    }

    $action = $data['action'];
    $reportId = $data['reportId'];
    $reporterId = $data['reporterId'];
    $violatorId = $data['violatorId'];
    $reason = $data['banReason'] ?? ''; // Correct field for ban reason
    $duration = $data['banDuration'] ?? null; // Correct field for ban duration

    error_log("Action: $action, Report ID: $reportId, Reporter ID: $reporterId, Violator ID: $violatorId, Reason: $reason, Duration: $duration"); // Debug: Log all fields

    switch ($action) {
        case 'noViolation':
            error_log("No Violation action triggered."); // Debug: Log action
            handleNoViolation($reportId, $reporterId);
            break;

        case 'warning':
            error_log("Warning action triggered."); // Debug: Log action
            handleWarning($reportId, $reporterId, $violatorId);
            break;

        case 'ban':
            error_log("Ban action triggered."); // Debug: Log action
            handleBan($reportId, $reporterId, $violatorId, $reason, $duration); // Pass reason and duration
            break;

        default:
            error_log("Invalid action: $action"); // Debug: Log invalid action
            echo json_encode(["success" => false, "message" => "Invalid action."]);
            break;
    }
    exit;
}

function fetchReports()
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed.");
        return [];
    }

    try {
        $query = "
            SELECT 
                r.ID AS report_id,
                r.type AS report_type,
                r.reporter AS reporter_id,
                CONCAT(reporter.FNAME, ' ', reporter.LNAME) AS reporter_name,
                reporter.REGISTER_EMAIL AS reporter_email,
                r.reporteduserid AS violator_id,
                CONCAT(violator.FNAME, ' ', violator.LNAME) AS violator_name,
                violator.REGISTER_EMAIL AS violator_email,
                r.reportedcontentid AS content_id,
                r.reason AS report_reason,
                r.reporttime AS report_time
            FROM REPORT r
            LEFT JOIN USER reporter ON r.reporter = reporter.USERID
            LEFT JOIN USER violator ON r.reporteduserid = violator.USERID
            WHERE r.isHandled = 0 -- Filter for unhandled reports
            ORDER BY r.reporttime DESC";

        $stmt = $conn->prepare($query);
        $stmt->execute();
        $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Debugging: Log query results
        error_log("Fetched reports (isHandled = 0): " . print_r($reports, true));

        return $reports;
    } catch (PDOException $e) {
        error_log("Failed to fetch reports: " . $e->getMessage());
        return [];
    }
}

function fetchHandledReports()
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed.");
        return [];
    }

    try {
        $query = "
            SELECT 
                hr.report_id,
                r.type AS report_type,
                r.reporter AS reporter_id,
                CONCAT(reporter.FNAME, ' ', reporter.LNAME) AS reporter_name,
                reporter.REGISTER_EMAIL AS reporter_email,
                r.reporteduserid AS violator_id,
                CONCAT(violator.FNAME, ' ', violator.LNAME) AS violator_name,
                violator.REGISTER_EMAIL AS violator_email,
                r.reportedcontentid AS content_id,
                r.reporttime AS report_time,
                hr.handled_date,
                hr.handling_action,
                hr.admin_id,
                CONCAT(admin.FNAME, ' ', admin.LNAME) AS admin_name,
                admin.REGISTER_EMAIL AS admin_email
            FROM handled_reports hr
            INNER JOIN REPORT r ON hr.report_id = r.ID
            LEFT JOIN USER reporter ON r.reporter = reporter.USERID
            LEFT JOIN USER violator ON r.reporteduserid = violator.USERID
            LEFT JOIN USER admin ON hr.admin_id = admin.USERID
            ORDER BY hr.handled_date DESC";

        $stmt = $conn->prepare($query);
        $stmt->execute();
        $handledReports = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Debugging: Log query results
        error_log("Fetched handled reports: " . print_r($handledReports, true));

        return $handledReports;
    } catch (PDOException $e) {
        error_log("Failed to fetch handled reports: " . $e->getMessage());
        return [];
    }
}

function fetchUserReportsStats()
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed.");
        return [];
    }

    try {
        $query = "
            SELECT 
                USERID AS user_id,
                CONCAT(FNAME, ' ', LNAME) AS full_name,
                REGISTER_EMAIL AS email,
                PROFILE_PIC AS profile_pic,
                USER_ROLE AS role,
                REPORTS_MADE AS reports_made,
                REPORTS_RECEIVED AS reports_received,
                WARNINGS as warnings
            FROM USER
            WHERE REPORTS_MADE > 0 OR REPORTS_RECEIVED > 0
            ORDER BY REPORTS_MADE DESC, REPORTS_RECEIVED DESC";

        $stmt = $conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Debugging: Log query results
        error_log("Fetched users reports stats: " . print_r($users, true));

        return $users;
    } catch (PDOException $e) {
        error_log("Failed to fetch user reports stats: " . $e->getMessage());
        return [];
    }
}

function insertNotification($type, $sender, $receiver)
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed for notifications.");
        return false;
    }

    try {
        $stmt = $conn->prepare("
            INSERT INTO NOTIFICATIONS (type, sender, receiver, notificationtime)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$type, $sender, $receiver, date('Y-m-d H:i:s')]);
        return true;
    } catch (PDOException $e) {
        error_log("Failed to insert notification: " . $e->getMessage());
        return false;
    }
}

function handleNoViolation($reportId, $reporterId)
{
    $adminId = $_SESSION['user_id'];
    $conn = getDbConnection();

    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $conn->beginTransaction();

        // Mark the report as handled
        $stmt = $conn->prepare("UPDATE REPORT SET isHandled = 1 WHERE ID = ?");
        $stmt->execute([$reportId]);

        // Increment REPORTS_MADE for reporter
        $stmt = $conn->prepare("UPDATE USER SET REPORTS_MADE = REPORTS_MADE + 1 WHERE USERID = ?");
        $stmt->execute([$reporterId]);

        // Log the handled report directly here
        $handledDate = date("Y-m-d H:i:s");
        $stmt = $conn->prepare("
            INSERT INTO handled_reports (report_id, admin_id, handled_date, handling_action)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$reportId, $adminId, $handledDate, 'noViolation']);

        $conn->commit();

        // Notify the reporter via email
        $subject = "Report Update: No Violation Found";
        $htmlContent = "Thank you for your report. After reviewing the content, we found no violation.";
        sendEmail(getUserEmail($reporterId), $subject, $htmlContent);

        echo json_encode(["success" => true, "message" => "No violation action completed."]);
    } catch (PDOException $e) {
        $conn->rollBack();
        echo json_encode(["success" => false, "message" => "Failed to handle report: " . $e->getMessage()]);
    }
}

function handleWarning($reportId, $reporterId, $violatorId)
{
    $adminId = $_SESSION['user_id'];
    $conn = getDbConnection();

    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $conn->beginTransaction();

        // Mark the report as handled
        $stmt = $conn->prepare("UPDATE REPORT SET isHandled = 1 WHERE ID = ?");
        $stmt->execute([$reportId]);

        // Increment REPORTS_MADE for reporter
        $stmt = $conn->prepare("UPDATE USER SET REPORTS_MADE = REPORTS_MADE + 1 WHERE USERID = ?");
        $stmt->execute([$reporterId]);

        // Increment REPORTS_RECEIVED for violator
        $stmt = $conn->prepare("UPDATE USER SET REPORTS_RECEIVED = REPORTS_RECEIVED + 1 WHERE USERID = ?");
        $stmt->execute([$violatorId]);

        // Increment WARNINGS for violator
        $stmt = $conn->prepare("UPDATE USER SET WARNINGS = WARNINGS + 1 WHERE USERID = ?");
        $stmt->execute([$violatorId]);

        // Log the handled report
        $handledDate = date("Y-m-d H:i:s");
        $stmt = $conn->prepare("
            INSERT INTO handled_reports (report_id, admin_id, handled_date, handling_action)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$reportId, $adminId, $handledDate, 'warning']);

        $conn->commit();

        // Notify the violator via email
        $subject = "Warning Issued: Violation Found";
        $htmlContent = "Your account has been issued a warning for violating our terms. Please review the guidelines.";
        sendEmail(getUserEmail($violatorId), $subject, $htmlContent);

        // Notify the reporter via email
        $subject = "Report Update: Violation Found";
        $htmlContent = "Thank you for your report. We have reviewed the content and issued a warning to the violator.";
        sendEmail(getUserEmail($reporterId), $subject, $htmlContent);

        echo json_encode(["success" => true, "message" => "Warning action completed."]);
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Error in handleWarning: " . $e->getMessage()); // Debugging
        echo json_encode(["success" => false, "message" => "Failed to handle report: " . $e->getMessage()]);
    }
}

function handleBan($reportId, $reporterId, $violatorId, $banReason, $banDuration)
{
    $adminId = $_SESSION['user_id'];
    $conn = getDbConnection();

    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("UPDATE REPORT SET isHandled = 1 WHERE ID = ?");
        $stmt->execute([$reportId]);

        $stmt = $conn->prepare("UPDATE USER SET REPORTS_MADE = REPORTS_MADE + 1 WHERE USERID = ?");
        $stmt->execute([$reporterId]);

        $stmt = $conn->prepare("UPDATE USER SET REPORTS_RECEIVED = REPORTS_RECEIVED + 1 WHERE USERID = ?");
        $stmt->execute([$violatorId]);

        $banEndDate = $banDuration ? date('Y-m-d H:i:s', strtotime("+$banDuration hours")) : null;

        $stmt = $conn->prepare("UPDATE USER SET IS_DEL_BAN = 2 WHERE USERID = ?");
        $stmt->execute([$violatorId]);

        $stmt = $conn->prepare("INSERT INTO banned_users (USER, note, ban_end_date)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE note = ?, ban_end_date = ?");
        $stmt->execute([$violatorId, $banReason, $banEndDate, $banReason, $banEndDate]);

        $handledDate = date("Y-m-d H:i:s");
        $stmt = $conn->prepare("
            INSERT INTO handled_reports (report_id, admin_id, handled_date, handling_action)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$reportId, $adminId, $handledDate, 'ban']);

        $conn->commit();

        // Notify the reporter via email
        $subject = "Report Update: User Banned";
        $htmlContent = "Thank you for your report. The violator has been banned.";
        sendEmail(getUserEmail($reporterId), $subject, $htmlContent);

        echo json_encode(["success" => true, "message" => "Ban action completed."]);
    } catch (Exception $e) {
        $conn->rollBack();
        error_log("Failed to handle report: " . $e->getMessage());
        echo json_encode(["success" => false, "message" => "Failed to handle report: " . $e->getMessage()]);
    }
}

function getUserEmail($userId)
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Failed to fetch user email: Database connection error.");
        return null;
    }

    try {
        $stmt = $conn->prepare("SELECT REGISTER_EMAIL FROM USER WHERE USERID = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Failed to fetch user email: " . $e->getMessage());
        return null;
    }
}

function logHandledReport($reportId, $adminId, $action)
{
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed for logging handled report.");
        return false;
    }

    try {
        $startTime = microtime(true); // Start timing

        $stmt = $conn->prepare("
            INSERT INTO handled_reports (report_id, admin_id, handled_date, handling_action)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $reportId,
            $adminId,
            date('Y-m-d H:i:s'),
            $action
        ]);

        $endTime = microtime(true); // End timing
        error_log("Handled report inserted in " . ($endTime - $startTime) . " seconds.");

        return true;
    } catch (PDOException $e) {
        error_log("Failed to log handled report: " . $e->getMessage());
        return false;
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="../assets/css/main/reports.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">

</head>

<body>
    <div class="container">
        <?php include("../components/sidebar.php"); ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-flag"></i>
                    <span>Reports</span>
                </h1>
            </header>
            <section class="reports-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search reports..." class="search-bar">
                    <div class="filters">
                        <select class="report-types">
                            <option value="" selected>All Reports</option>
                            <option value="report-1">Type2</option>
                            <option value="report-1">Type3</option>
                            <option value="report-1">Type4</option>
                            <option value="report-1">Type5</option>
                        </select>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="7">
                                    <h3>
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>Reports List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>Report Type</th>
                                <th>Reporter</th>
                                <th>Violater</th>
                                <th>Link</th>
                                <th>Reason</th>
                                <th>Date Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $reports = fetchReports();

                            if (!empty($reports)) {
                                foreach ($reports as $report) {
                                    $reportLink = "http://localhost/unitt/public/posts/post.php?id=" . htmlspecialchars($report['content_id']);
                                    echo "<tr>";
                                    echo "<td><p class='report-type'>" . htmlspecialchars($report['report_type']) . "</p></td>";
                                    echo "<td>
                                    <div class='user-info'>
                                        <img class='profile-pic' src='https://placehold.co/60x60' alt='User Image'>
                                        <div class='info'>
                                            <div class='info-name'>
                                                <a target='_blank' href='../../public/profile/Profile.php' class='name' data-user-id='" . htmlspecialchars($report['reporter_id']) . "'>" . htmlspecialchars($report['reporter_name']) . "</a>
                                            </div>
                                            <div class='email'>
                                                <i class='fas fa-envelope'></i>
                                                <a href='mailto:" . htmlspecialchars($report['reporter_email']) . "'>send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>";
                                    echo "<td>
      <div class='user-info'>
          <img class='profile-pic' src='https://placehold.co/60x60' alt='User Image'>
          <div class='info'>
              <div class='info-name'>
                  <a target='_blank' href='../../public/profile/Profile.php' class='name' data-user-id='" . htmlspecialchars($report['violator_id']) . "'>" . htmlspecialchars($report['violator_name']) . "</a>
              </div>
              <div class='email'>
                  <i class='fas fa-envelope'></i>
                  <a href='mailto:" . htmlspecialchars($report['violator_email']) . "'>send mail</a>
              </div>
          </div>
      </div>
  </td>";
                                    echo "<td>
        <a class='report-link' target='_blank' href='" . htmlspecialchars($reportLink) . "'>
            <i class='fa-solid fa-eye'></i>
            <span>see</span>
        </a>
      </td>";
                                    echo "<td><div class='reason' data-report-id='" . htmlspecialchars($report['report_id']) . "'>" . htmlspecialchars($report['report_reason']) . "</div></td>";
                                    echo "<td><div class='date-time'><span>" . htmlspecialchars(date("m/d/Y H:i", strtotime($report['report_time']))) . "</span></div></td>";
                                    echo "<td>
        <form class='selections' data-report-id='" . htmlspecialchars($report['report_id']) . "'>
            <div class='radio-group'>
                <input checked type='radio' id='no-violations-" . htmlspecialchars($report['report_id']) . "' name='violation' value='noViolation'>
                <label for='no-violations-" . htmlspecialchars($report['report_id']) . "'>No violations</label>
            </div>
            <div class='radio-group'>
                <input type='radio' id='warning-" . htmlspecialchars($report['report_id']) . "' name='violation' value='warning'>
                <label for='warning-" . htmlspecialchars($report['report_id']) . "'>Warning Violator</label>
            </div>
            <div class='radio-group'>
                <input type='radio' id='ban-" . htmlspecialchars($report['report_id']) . "' name='violation' value='ban'>
                <label for='ban-" . htmlspecialchars($report['report_id']) . "'>Ban violator</label>
            </div>
            <div class='btn-submit'>
                <button type='submit' class='done-btn'>Done</button>
                <span class='spinner' style='display: none;'>
                    <i class='fa fa-spinner fa-spin'></i>
                </span>
            </div>

            
        </form>
      </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7'>No reports found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                </div>

            </section>

            <section class="handeled-reports-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search reports..." class="search-bar">
                    <div class="filters">
                        <select class="report-types">
                            <option value="" selected>All Reports</option>
                            <option value="report-1">Type2</option>
                            <option value="report-1">Type3</option>
                            <option value="report-1">Type4</option>
                            <option value="report-1">Type5</option>
                        </select>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="7">
                                    <h3>
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>Handled Reports</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>Report Type</th>
                                <th>Reporter</th>
                                <th>Violator</th>
                                <th>Link</th>
                                <th>Date Time</th>
                                <th>Admin</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $handledReports = fetchHandledReports();

                            if (!empty($handledReports)) {
                                foreach ($handledReports as $report) {
                                    $reportLink = "http://localhost/unitt/public/posts/post.php?id=" . htmlspecialchars($report['content_id']);

                                    // Determine the class based on the handling action
                                    $actionClass = '';
                                    switch (strtolower($report['handling_action'])) {
                                        case 'noviolation':
                                            $actionClass = 'success';
                                            break;
                                        case 'warning':
                                            $actionClass = 'warning';
                                            break;
                                        case 'ban':
                                            $actionClass = 'danger';
                                            break;
                                    }

                                    echo "<tr>";
                                    echo "<td><p class='report-type'>" . htmlspecialchars($report['report_type']) . "</p></td>";
                                    echo "<td>
                <div class='user-info'>
                    <img class='profile-pic' src='https://placehold.co/60x60' alt='User Image'>
                    <div class='info'>
                        <div class='info-name'>
                            <a target='_blank' href='../../public/profile/Profile.php' class='name' data-user-id='" . htmlspecialchars($report['reporter_id']) . "'>" . htmlspecialchars($report['reporter_name']) . "</a>
                        </div>
                        <div class='email'>
                            <i class='fas fa-envelope'></i>
                            <a href='mailto:" . htmlspecialchars($report['reporter_email']) . "'>send mail</a>
                        </div>
                    </div>
                </div>
            </td>";
                                    echo "<td>
                <div class='user-info'>
                    <img class='profile-pic' src='https://placehold.co/60x60' alt='User Image'>
                    <div class='info'>
                        <div class='info-name'>
                            <a target='_blank' href='../../public/profile/Profile.php' class='name' data-user-id='" . htmlspecialchars($report['violator_id']) . "'>" . htmlspecialchars($report['violator_name']) . "</a>
                        </div>
                        <div class='email'>
                            <i class='fas fa-envelope'></i>
                            <a href='mailto:" . htmlspecialchars($report['violator_email']) . "'>send mail</a>
                        </div>
                    </div>
                </div>
            </td>";
                                    echo "<td>
                <a class='report-link' target='_blank' href='" . htmlspecialchars($reportLink) . "'>
                    <i class='fa-solid fa-eye'></i>
                    <span>see</span>
                </a>
            </td>";
                                    echo "<td>
                <div class='date-time'>
                    <span>" . htmlspecialchars(date("m/d/Y H:i", strtotime($report['handled_date']))) . "</span>
                </div>
            </td>";
                                    echo "<td>
                <div class='user-info'>
                    <img class='profile-pic' src='https://placehold.co/60x60' alt='User Image'>
                    <div class='info'>
                        <div class='info-name'>
                            <a target='_blank' href='../../public/profile/Profile.php' class='name' data-user-id='" . htmlspecialchars($report['admin_id']) . "'>" . htmlspecialchars($report['admin_name']) . "</a>
                        </div>
                        <div class='email'>
                            <i class='fas fa-envelope'></i>
                            <a href='mailto:" . htmlspecialchars($report['admin_email']) . "'>send mail</a>
                        </div>
                    </div>
                </div>
            </td>";
                                    echo "<td>
                <span class='admin-action " . htmlspecialchars($actionClass) . "'>" . ucfirst(htmlspecialchars($report['handling_action'])) . "</span>
            </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7'>No handled reports found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="reports-stats">
                <div class="search-filter">
                    <input type="text" placeholder="Search reports..." class="search-bar">
                    <div class="filters">
                        <button class="btn filter-btn active">All</button>
                        <button class="btn filter-btn">Made</button>
                        <button class="btn filter-btn">Received</button>
                        <button class="btn filter-btn">Warnings</button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="5">
                                    <h3>
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>Users Reports Stats</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User ID</th>
                                <th>User Info</th>
                                <th>Reports Made</th>
                                <th>Reports Recieved</th>
                                <th>Warnings</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $users = fetchUserReportsStats();

                            if (!empty($users)) {
                                foreach ($users as $user) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($user['user_id']) . "</td>";
                                    echo "<td>
                <div class='user-info'>
                    <img class='profile-pic' src='data:image/jpeg;base64," . base64_encode($user['profile_pic']) . "' alt='User Image'>
                    <div class='info'>
                        <div class='info-name'>
                            <a target='_blank' href='../../public/profile/Profile.php' class='name' data-user-id='" . htmlspecialchars($user['user_id']) . "'>" . htmlspecialchars($user['full_name']) . "</a>
                        </div>
                        <div class='email'>
                            <i class='fas fa-envelope'></i>
                            <a href='mailto:" . htmlspecialchars($user['email']) . "'>send mail</a>
                        </div>
                    </div>
                </div>
            </td>";
                                    echo "<td>
                <span class='reports-made'>" . htmlspecialchars($user['reports_made']) . "</span>
            </td>";
                                    echo "<td>
                <span class='reports-recieved'>" . htmlspecialchars($user['reports_received']) . "</span>
            </td>";
                                    echo "<td>
                <span class='warnings'>" . htmlspecialchars($user['warnings']) . "</span>
            </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>No user reports stats found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                </div>
            </section>

        </main>
    </div>

    <script src="../assets/js/sidebar.js"></script>
    <script src="../assets/js/filter.js"></script>
    <script src="../assets/js/main/reports.js"></script>
</body>

</html>