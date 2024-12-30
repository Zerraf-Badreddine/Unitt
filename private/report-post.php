<?php
require 'db_connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['post_id'], $_POST['reason'], $_SESSION['USERID'])) {
        $post_id = intval($_POST['post_id']);
        $reason = $_POST['reason'];
        $reporter_id = intval($_SESSION['USERID']);

        $post_query = "SELECT Owner FROM POST WHERE ID = ?";
        $stmt = $conn->prepare($post_query);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $post_result = $stmt->get_result();

        if ($post_result->num_rows === 1) {
            $post_data = $post_result->fetch_assoc();
            $reported_user_id = $post_data['Owner'];

            $report_query = "
                INSERT INTO REPORT (Type, Reason, ReportedContentID, ReportedUserID, Reporter)
                VALUES ('Post', ?, ?, ?, ?)";
            $stmt = $conn->prepare($report_query);
            $stmt->bind_param("siii", $reason, $post_id, $reported_user_id, $reporter_id);

            if ($stmt->execute()) {
                header("Location: ../public/homepage/homepage.php");
                exit();
            } else {
                echo "Failed to submit the report. Please try again.";
            }
        } else {
            echo "Invalid post ID.";
        }
    } else {
        echo "Invalid input or session data.";
    }
} else {
    echo "Invalid request method.";
}
?>

