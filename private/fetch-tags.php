<?php
require './db_connection.php';

$tag = isset($_GET['tag']) ? $_GET['tag'] : '';

if (!empty($tag)) {
    $stmt = $conn->prepare("SELECT Name FROM TAG WHERE Name LIKE ? ORDER BY Name ASC");
    $searchTerm = "%" . $tag . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();

    $result = $stmt->get_result();
    $tags = [];

    while ($row = $result->fetch_assoc()) {
        $tags[] = $row['Name'];
    }

    echo json_encode($tags);
} else {
    echo json_encode([]);
}

$stmt->close();
$conn->close();
?>

