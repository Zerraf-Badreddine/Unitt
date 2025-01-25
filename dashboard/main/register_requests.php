<?php

require_once '../conn.php';
require_once './shared_func.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['requestId'], $data['action'])) {
        header('Content-Type: application/json');
        echo json_encode(["success" => false, "message" => "Invalid request data."]);
        exit;
    }

    $requestId = $data['requestId'];
    $action = $data['action'];

    if (!in_array($action, ['accepted', 'refused'])) {
        header('Content-Type: application/json');
        echo json_encode(["success" => false, "message" => "Invalid action specified."]);
        exit;
    }

    handleRegisterRequest($requestId, $action);
    exit;
}
function fetchPendingRegisterRequests()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $query = "
        SELECT 
            reg_req_ID, 
            f_name, 
            l_name, 
            email, 
            role, 
            school, 
            reg_date, 
            concern
        FROM register_requests
        WHERE status = 'pending'
        ORDER BY reg_date DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchHandledRegisterRequests()
{
    $conn = getDbConnection();
    if (!$conn) {
        return [];
    }

    $query = "
        SELECT 
            r.reg_req_ID, 
            r.f_name, 
            r.l_name, 
            r.email, 
            r.role, 
            r.school, 
            r.reg_date, 
            r.concern, 
            h.handled_date, 
            h.handling_action, 
            h.admin_id
        FROM register_requests r
        INNER JOIN handled_register_requests h ON r.reg_req_ID = h.request_id
        ORDER BY h.handled_date DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function handleRegisterRequest($requestId, $action)
{
    $conn = getDbConnection();
    if (!$conn) {
        header('Content-Type: application/json');
        echo json_encode(["success" => false, "message" => "Database connection error."]);
        return;
    }

    try {
        $conn->beginTransaction();

        // Update the request status
        $stmt = $conn->prepare("UPDATE register_requests SET status = ? WHERE reg_req_ID = ?");
        $stmt->execute([$action, $requestId]);

        $adminId = $_SESSION['user_id'];
        $handledDate = date("Y-m-d H:i:s");

        $stmt = $conn->prepare("
            INSERT INTO handled_register_requests (request_id, handled_date, handling_action, admin_id)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$requestId, $handledDate, $action, $adminId]);

        $conn->commit();

        $stmt = $conn->prepare("SELECT email, f_name FROM register_requests WHERE reg_req_ID = ?");
        $stmt->execute([$requestId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $subject = "Registration Request " . ucfirst($action);
            $htmlContent = getEmailTemplate($user['f_name'], $action);
            sendEmail($user['email'], $subject, $htmlContent);
        }

        header('Content-Type: application/json');
        echo json_encode(["success" => true, "message" => "Request has been " . ucfirst($action) . "."]);
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Error handling request: " . $e->getMessage());
        header('Content-Type: application/json');
        echo json_encode(["success" => false, "message" => "Failed to handle request: " . $e->getMessage()]);
    }
}


function getEmailTemplate($name, $action)
{
    $actionMessage = ($action === 'accepted')
        ? "Congratulations, your registration request has been accepted! You now have full access to our platform."
        : "We regret to inform you that your registration request has been refused. Please contact support for further assistance.";

    return "
    <html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f9;
                color: #333;
                margin: 0;
                padding: 0;
            }
            .email-container {
                max-width: 600px;
                margin: 20px auto;
                background: #ffffff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            .header {
                text-align: center;
                padding: 10px 0;
                background-color: #6c63ff;
                color: #ffffff;
                border-radius: 8px 8px 0 0;
            }
            .header h1 {
                margin: 0;
                font-size: 24px;
            }
            .content {
                padding: 20px;
                line-height: 1.6;
            }
            .content p {
                margin: 0 0 10px;
            }
            .footer {
                text-align: center;
                font-size: 14px;
                color: #888;
                margin-top: 20px;
            }
            .button {
                display: inline-block;
                background-color: #6c63ff;
                color: #ffffff;
                text-decoration: none;
                padding: 10px 20px;
                border-radius: 5px;
                margin-top: 20px;
                font-weight: bold;
            }
            .button:hover {
                background-color: #5750d3;
            }
        </style>
    </head>
    <body>
        <div class='email-container'>
            <div class='header'>
                <h1>Registration Request Update</h1>
            </div>
            <div class='content'>
                <p>Dear <strong>$name</strong>,</p>
                <p>$actionMessage</p>
                <p>Thank you for your interest in joining our platform. We are here to assist you if you have any questions or concerns.</p>
                <a href='http://localhost/Unitt/public/Contact_Us/contact.php' class='button'>Contact Support</a>
            </div>
            <div class='footer'>
                <p>&copy; " . date("Y") . " UNITT. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Requests</title>
    <link rel="stylesheet" href="../assets/css/main/register_requests.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">
</head>

<body>
    <div class="container">
        <?php include("../components/sidebar.php"); ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Registration Requests</span>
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
                                        <i class="fa-solid fa-user-plus"></i>
                                        <span>Register Requests</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>School</th>
                                <th>
                                    <span>Date</span>
                                    <button>
                                        <i class="fa-solid fa-sort-down"></i>
                                    </button>
                                </th>
                                <th>Concern</th>
                                <th>Action</th>
                        </thead>
                        <tbody>
                            <?php
                            $pendingRequests = fetchPendingRegisterRequests();
                            if (!empty($pendingRequests)):
                                foreach ($pendingRequests as $request):
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($request['f_name']); ?></td>
                                        <td><?= htmlspecialchars($request['l_name']); ?></td>
                                        <td>
                                            <a href="mailto:<?= htmlspecialchars($request['email']); ?>">
                                                <i class="fas fa-envelope"></i>
                                                <span>Send Mail</span>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="role"><?= htmlspecialchars($request['role']); ?></div>
                                        </td>
                                        <td>
                                            <div class="school"><?= htmlspecialchars($request['school']); ?></div>
                                        </td>
                                        <td>
                                            <div class="date">
                                                <span><?= htmlspecialchars(date("m/d/Y", strtotime($request['reg_date']))); ?></span>
                                            </div>
                                        </td>
                                        <td class="concern"><?= htmlspecialchars($request['concern']); ?></td>
                                        <td>
                                            <div class="actions">
                                                <button class="btn accept" data-id="<?= $request['reg_req_ID']; ?>"
                                                    data-action="accepted">
                                                    <i class="fa-regular fa-circle-check"></i>
                                                    <span>Accept</span>
                                                </button>
                                                <button class="btn refuse" data-id="<?= $request['reg_req_ID']; ?>"
                                                    data-action="refused">
                                                    <i class="fa-regular fa-circle-xmark"></i>
                                                    <span>Refuse</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                endforeach;
                            else:
                                ?>
                                <tr>
                                    <td colspan="8">No pending requests found.</td>
                                </tr>
                            <?php endif; ?>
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
                                <th colspan="9">
                                    <h3>
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                        <span>Handeled Register Requests</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>School</th>
                                <th>
                                    <span>Date</span>
                                    <button>
                                        <i class="fa-solid fa-sort-down"></i>
                                    </button>
                                </th>
                                <th>Concern</th>
                                <th>Action</th>
                                <th>Admin</th>
                        </thead>
                        <tbody>
                            <?php
                            $handledRequests = fetchHandledRegisterRequests();
                            if (!empty($handledRequests)):
                                foreach ($handledRequests as $request):
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($request['f_name']); ?></td>
                                        <td><?= htmlspecialchars($request['l_name']); ?></td>
                                        <td>
                                            <a href="mailto:<?= htmlspecialchars($request['email']); ?>">
                                                <i class="fas fa-envelope"></i>
                                                <span>Send Mail</span>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="role"><?= htmlspecialchars($request['role']); ?></div>
                                        </td>
                                        <td>
                                            <div class="school"><?= htmlspecialchars($request['school']); ?></div>
                                        </td>
                                        <td>
                                            <div class="date">
                                                <span><?= htmlspecialchars(date("m/d/Y", strtotime($request['reg_date']))); ?></span>
                                            </div>
                                        </td>
                                        <td class="concern"><?= htmlspecialchars($request['concern']); ?></td>
                                        <td>
                                            <div class="actions <?= htmlspecialchars($request['handling_action'] === 'accepted' ? 'accepted' : 'refused'); ?>">
                                                <i
                                                    class="fa-regular <?= ($request['handling_action'] === 'accepted') ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                                                <span><?= ucfirst($request['handling_action']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="admin"><?= htmlspecialchars($request['admin_id']); ?></div>
                                        </td>
                                    </tr>
                                    <?php
                                endforeach;
                            else:
                                ?>
                                <tr>
                                    <td colspan="9">No handled requests found.</td>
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
    <script src="../assets/js/main/register_requests.js"></script>

</body>

</html>