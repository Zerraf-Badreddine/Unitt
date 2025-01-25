<?php
session_start();
require 'db_connection.php';

$receiverId = $_SESSION['USERID'];
$sql = "DELETE FROM NOTIFICATIONS WHERE Receiver = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $receiverId);

$response = ['success' => false];
if ($stmt->execute()) {
    $response['success'] = true;
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>

