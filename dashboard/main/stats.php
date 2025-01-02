<?php
require_once '../conn.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics</title>
    <link rel="stylesheet" href="../assets/css/main/stats.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
</head>

<body>
    <div class="container">
        <?php
        if (!@include("../components/sidebar.php")) {
            header("Location: ../index.php");
            exit();
        }
        ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Statistics</span>
                </h1>
            </header>

            <section class="numbers">
                <?php

                function fetchStatistics($conn, $query)
                {
                    try {
                        $stmt = $conn->prepare($query);
                        $stmt->execute();
                        return $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } catch (PDOException $e) {
                        error_log("Database query failed: " . $e->getMessage());
                        return [];
                    }
                }

                $conn = getDbConnection();

                $teacher_count = 0;
                $student_count = 0;
                $total_questions = 0;
                $total_universities = 0;

                if ($conn) {
                    // Fetch number of teachers and students
                    $results = fetchStatistics($conn, "SELECT user_role, COUNT(*) as count FROM USER GROUP BY user_role");
                    foreach ($results as $row) {
                        if ($row['user_role'] === 'teacher') {
                            $teacher_count = (int) $row['count'];
                        } elseif ($row['user_role'] === 'student') {
                            $student_count = (int) $row['count'];
                        }
                    }

                    // Fetch total number of questions
                    $questions_result = fetchStatistics($conn, "SELECT COUNT(*) as total_questions FROM POST");
                    $total_questions = isset($questions_result[0]['total_questions']) ? (int) $questions_result[0]['total_questions'] : 0;

                    // Fetch total number of universities
                    $universities_result = fetchStatistics($conn, "SELECT COUNT(*) as total_universities FROM UNIVERSITY");
                    $total_universities = isset($universities_result[0]['total_universities']) ? (int) $universities_result[0]['total_universities'] : 0;
                }
                ?>

                <div class="card-number">
                    <svg fill="#716AA4" class="card-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                        <path
                            d="M192 96a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm-8 384l0-128 16 0 0 128c0 17.7 14.3 32 32 32s32-14.3 32-32l0-288 56 0 64 0 16 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-16 0 0-64 192 0 0 192-192 0 0-32-64 0 0 48c0 26.5 21.5 48 48 48l224 0c26.5 0 48-21.5 48-48l0-224c0-26.5-21.5-48-48-48L368 0c-26.5 0-48 21.5-48 48l0 80-76.9 0-65.9 0c-33.7 0-64.9 17.7-82.3 46.6l-58.3 97c-9.1 15.1-4.2 34.8 10.9 43.9s34.8 4.2 43.9-10.9L120 256.9 120 480c0 17.7 14.3 32 32 32s32-14.3 32-32z" />
                    </svg>
                    <div class="card-info">
                        <div class="card-title">
                            <p>Total Teachers</p>
                        </div>
                        <span class="teachers-number"><?php echo htmlspecialchars($teacher_count); ?></span>
                        <span class="secondary">All times</span>
                    </div>
                </div>

                <div class="card-number">
                    <svg fill="#716AA4" class="card-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                        <path
                            d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.9 20.9C57.3 229.3 48 259.8 48 291.9l0 28.1c0 28.4-10.8 57.7-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7C90.3 344.3 86 329.8 80 316.5l0-24.6c0-30.2 10.2-58.7 27.9-81.5c12.9-15.5 29.6-28 49.2-35.7l157-61.7c8.2-3.2 17.5 .8 20.7 9s-.8 17.5-9 20.7l-157 61.7c-12.4 4.9-23.3 12.4-32.2 21.6l159.6 57.6c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32zM128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6 354.5 314c-11.1 4-22.8 6-34.5 6s-23.5-2-34.5-6L143.3 262.6 128 408z" />
                    </svg>
                    <div class="card-info">
                        <div class="card-title">
                            <p>Total Students</p>
                        </div>
                        <span class="teachers-number"><?php echo htmlspecialchars($student_count); ?></span>
                        <span class="secondary">All times</span>
                    </div>
                </div>

                <div class="card-number">
                    <svg fill="#716AA4" class="card-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path
                            d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM169.8 165.3c7.9-22.3 29.1-37.3 52.8-37.3l58.3 0c34.9 0 63.1 28.3 63.1 63.1c0 22.6-12.1 43.5-31.7 54.8L280 264.4c-.2 13-10.9 23.6-24 23.6c-13.3 0-24-10.7-24-24l0-13.5c0-8.6 4.6-16.5 12.1-20.8l44.3-25.4c4.7-2.7 7.6-7.7 7.6-13.1c0-8.4-6.8-15.1-15.1-15.1l-58.3 0c-3.4 0-6.4 2.1-7.5 5.3l-.4 1.2c-4.4 12.5-18.2 19-30.6 14.6s-19-18.2-14.6-30.6l.4-1.2zM224 352a32 32 0 1 1 64 0 32 32 0 1 1 -64 0z" />
                    </svg>
                    <div class="card-info">
                        <div class="card-title">
                            <p>Total Questions</p>
                        </div>
                        <span class="teachers-number"><?php echo htmlspecialchars($total_questions); ?></span>
                        <span class="secondary">All times</span>
                    </div>
                </div>

                <div class="card-number">
                    <svg fill="#716AA4" class="card-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                        <path
                            d="M337.8 5.4C327-1.8 313-1.8 302.2 5.4L166.3 96 48 96C21.5 96 0 117.5 0 144L0 464c0 26.5 21.5 48 48 48l208 0 0-96c0-35.3 28.7-64 64-64s64 28.7 64 64l0 96 208 0c26.5 0 48-21.5 48-48l0-320c0-26.5-21.5-48-48-48L473.7 96 337.8 5.4zM96 192l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64c0-8.8 7.2-16 16-16zm400 16c0-8.8 7.2-16 16-16l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64zM96 320l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64c0-8.8 7.2-16 16-16zm400 16c0-8.8 7.2-16 16-16l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64zM232 176a88 88 0 1 1 176 0 88 88 0 1 1 -176 0zm88-48c-8.8 0-16 7.2-16 16l0 32c0 8.8 7.2 16 16 16l32 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-16 0 0-16c0-8.8-7.2-16-16-16z" />
                    </svg>
                    <div class="card-info">
                        <div class="card-title">
                            <p>Total Universities</p>
                        </div>
                        <span class="teachers-number"><?php echo htmlspecialchars($total_universities); ?></span>
                        <span class="secondary">All times</span>
                    </div>
                </div>
            </section>

            <div class="bottom-container">
                <div class="bottom-left-container">
                    <section class="new-users">
                        <h3>
                            <i class="fa-solid fa-user-plus"></i>
                            <span>New Users</span>
                        </h3>
                        <div class="new-users-container">
                            <?php
                            function timeAgo($datetime, $full = false)
                            {
                                $now = new DateTime;
                                $ago = new DateTime($datetime);
                                $diff = $now->diff($ago);

                                $diff->w = floor($diff->d / 7);
                                $diff->d -= $diff->w * 7;

                                $string = [
                                    'y' => 'year',
                                    'm' => 'month',
                                    'w' => 'week',
                                    'd' => 'day',
                                    'h' => 'hour',
                                    'i' => 'minute',
                                    's' => 'second',
                                ];
                                foreach ($string as $k => &$v) {
                                    if ($diff->$k) {
                                        $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
                                    } else {
                                        unset($string[$k]);
                                    }
                                }

                                if (!$full)
                                    $string = array_slice($string, 0, 1);
                                return $string ? implode(', ', $string) . ' ago' : 'just now';
                            }

                            $conn = getDbConnection();
                            if (!$conn) {
                                echo '<div class="error">Failed to connect to the database.</div>';
                                exit;
                            }

                            $query = "SELECT FNAME, LNAME, JOIN_DATE FROM USER ORDER BY JOIN_DATE DESC LIMIT 4";

                            try {
                                $stmt = $conn->query($query);
                                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if ($users) {
                                    foreach ($users as $row) {
                                        $fname = $row['FNAME'];
                                        $lname = $row['LNAME'];
                                        $join_date = $row['JOIN_DATE'];
                                        $time_ago = timeAgo($join_date);
                                        $username = strtolower(str_replace(' ', '', $fname . $lname));
                                        $stmtPic = $conn->prepare("SELECT PROFILE_PIC FROM USER WHERE USERNAME = :username");
                                        $stmtPic->bindParam(':username', $username);
                                        $stmtPic->execute();
                                        $profilePic = $stmtPic->fetch(PDO::FETCH_ASSOC);
                                        echo '<div class="user">';
                                        if ($profilePic && $profilePic['PROFILE_PIC']) {
                                            $profilePicBase64 = base64_encode($profilePic['PROFILE_PIC']);
                                            echo '<img src="data:image/jpeg;base64,' . $profilePicBase64 . '" alt="User-img">';
                                        } else {
                                            echo '<img src="https://placehold.co/60x60" alt="User-img">';
                                        }

                                        echo '<p class="user-name">' . htmlspecialchars($fname . ' ' . $lname) . '</p>';
                                        echo '<span class="duration">' . htmlspecialchars($time_ago) . '</span>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<div>No recent users found.</div>';
                                }
                            } catch (PDOException $e) {
                                error_log("Query failed: " . $e->getMessage());
                                echo '<div class="error">An error occurred while fetching users.</div>';
                            }
                            ?>
                        </div>
                    </section>


                    <section class="recent-operations">
                        <table>
                            <thead>
                                <th>
                                    <h3>
                                        <i class="fas fa-history"></i>
                                        <span>Recent</span>
                                    </h3>
                                </th>
                                <tr>
                                    <th>Admin ID</th>
                                    <th>Admin Info</th>
                                    <th>User ID</th>
                                    <th>User Info</th>
                                    <th>Operation</th>
                                    <th>Details</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="recent-op">
                                <?php
                                // Fetch recent operations from the database
                                try {
                                    $conn = getDbConnection();
                                    $query = "
                    SELECT 
                        ro.admin_id, 
                        (SELECT CONCAT(FNAME, ' ', LNAME) FROM USER WHERE USERID = ro.admin_id) AS admin_name,
                        ro.target_user_id, 
                        (SELECT CONCAT(FNAME, ' ', LNAME) FROM USER WHERE USERID = ro.target_user_id) AS target_user_name,
                        ro.op_type, 
                        ro.op_details, 
                        ro.op_date
                    FROM recent_operations ro
                    ORDER BY ro.op_date DESC
                    LIMIT 10"; // Limit to 10 recent operations for performance

                                    $stmt = $conn->prepare($query);
                                    $stmt->execute();
                                    $recentOperations = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    if ($recentOperations) {
                                        foreach ($recentOperations as $operation) {
                                            $class = ""; // Default class
                                            if ($operation['op_type'] === 'ban') {
                                                $class = 'pending'; // Yellow color for ban
                                            } elseif ($operation['op_type'] === 'unban' || $operation['op_type'] === 'set_admin') {
                                                $class = 'accepted'; // Green color
                                            } elseif ($operation['op_type'] === 'remove_admin') {
                                                $class = 'rejected'; // Red color
                                            }

                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($operation['admin_id']) . "</td>";
                                            echo "<td>" . htmlspecialchars($operation['admin_name']) . "</td>";
                                            echo "<td>" . htmlspecialchars($operation['target_user_id']) . "</td>";
                                            echo "<td>" . htmlspecialchars($operation['target_user_name']) . "</td>";
                                            echo "<td class='$class'>" . ucfirst(htmlspecialchars($operation['op_type'])) . "</td>";
                                            echo "<td>" . htmlspecialchars($operation['op_details']) . "</td>";
                                            echo "<td>" . htmlspecialchars(date("Y-m-d H:i:s", strtotime($operation['op_date']))) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>No recent operations found.</td></tr>";
                                    }
                                } catch (PDOException $e) {
                                    error_log("Failed to fetch recent operations: " . $e->getMessage());
                                    echo "<tr><td colspan='7'>An error occurred while fetching recent operations.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                        <a id="show-all-btn" href="#">Show All</a>
                    </section>
                </div>

                <div class="bottom-right-container">
                    <section class="reminder">
                        <div class="header">
                            <div class="title">
                                <i class="fa-solid fa-bell"></i>
                                <h3>Remiders</h3>
                            </div>
                            <div class="icons">
                                <i class="fa-solid fa-sort-down" id="sort-icon" data-sort="asc"></i>
                                <i class="fa-solid fa-plus" id="add-reminder"></i>
                            </div>
                        </div>
                        <div class="content reminders-container">

                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main/stats.js"></script>
    <script src="../assets/js/sidebar.js"></script>
</body>

</html>