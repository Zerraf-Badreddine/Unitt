<?php
session_start();
require './db_connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'vote') {
    $post_id = $_POST['post_id'];
    $vote_value = $_POST['value'];
    $owner_id = $_SESSION['USERID'];

    $query = "SELECT Value FROM VOTE WHERE VotedOnID = ? AND Type = 'Post' AND Owner = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ii', $post_id, $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $update_query = "UPDATE VOTE SET Value = ? WHERE VotedOnID = ? AND Type = 'Post' AND Owner = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param('iii', $vote_value, $post_id, $owner_id);
        $update_stmt->execute();
    } else {
        $insert_query = "INSERT INTO VOTE (Type, Value, VotedOnID, Owner) VALUES ('Post', ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param('iii', $vote_value, $post_id, $owner_id);
        $insert_stmt->execute();
    }

    $vote_count_query = "SELECT COALESCE(SUM(Value), 0) AS vote_count FROM VOTE WHERE VotedOnID = ? AND Type = 'Post'";
    $vote_count_stmt = $conn->prepare($vote_count_query);
    $vote_count_stmt->bind_param('i', $post_id);
    $vote_count_stmt->execute();
    $vote_count_result = $vote_count_stmt->get_result();
    $vote_count = $vote_count_result->fetch_assoc()['vote_count'];

    echo json_encode(['vote_count' => $vote_count]);
}
