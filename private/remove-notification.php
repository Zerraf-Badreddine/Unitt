<?php
include 'db_connection.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$notificationId = $data['id'];

$sql = "DELETE FROM NOTIFICATIONS WHERE ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $notificationId);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$conn->close();
?>

