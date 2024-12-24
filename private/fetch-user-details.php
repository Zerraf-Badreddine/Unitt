<?php
session_start();
include 'db_connection.php';

$firstName = isset($_GET['fname']) ? $_GET['fname'] : '';
$lastName = isset($_GET['lname']) ? $_GET['lname'] : '';

if (!empty($firstName) && !empty($lastName)) {
    $query = "
        SELECT 
            CONCAT(u.fname, ' ', u.lname) AS name,
            u.Bio AS bio,
            u.ProfilePicture AS profile_picture,
            univ.Name AS university_name
        FROM 
            USER u
        LEFT JOIN 
            UNIVERSITY univ ON u.UniversityID = univ.ID
        WHERE 
            u.fname = ? AND u.lname = ?
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $firstName, $lastName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'name' => $user['name'],
            'university' => $user['university_name'] ?? 'Not specified',
            'bio' => $user['bio'] ?? 'No bio available',
            'profile_picture' => $user['profile_picture'],
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid user name']);
}

$conn->close();
