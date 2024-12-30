<?php
require './db_connection.php';
session_start();

header('Content-Type: application/json');

$logged_in_user_id = $_SESSION['USERID'];

$data = json_decode(file_get_contents('php://input'), true);
$post_id = $data['postId'];
$title = htmlspecialchars($data['title']);
$desc = htmlspecialchars($data['desc']);

$query = "SELECT Owner FROM POST WHERE ID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $post_id);
$stmt->execute();
$stmt->bind_result($owner_id);
$stmt->fetch();
$stmt->close();

if ($owner_id != $logged_in_user_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$update_query = "UPDATE POST SET Title = ?, TextContent = ?, Updatetime = NOW() WHERE ID = ?";
$stmt = $conn->prepare($update_query);
$stmt->bind_param('ssi', $title, $desc, $post_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}

$stmt->close();
$conn->close();
?>

