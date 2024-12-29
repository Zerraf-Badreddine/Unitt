<?php
session_start();
include_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentId = $_POST['comment_id'];
    $voteType = $_POST['vote_type']; 
    $userId = $_SESSION['USERID']; 

    if (!isset($commentId) || !isset($voteType) || !isset($userId)) {
        echo json_encode(['success' => false, 'message' => 'Missing data']);
        exit;
    }

    $voteValue = $voteType === 'upvote' ? 1 : ($voteType === 'downvote' ? -1 : null);

    if ($voteValue === null) {
        echo json_encode(['success' => false, 'message' => 'Invalid vote type']);
        exit;
    }

    $checkVoteQuery = "SELECT Value FROM VOTE WHERE VotedOnID = ? AND Type = 'Comment' AND Owner = ?";
    $stmt = $conn->prepare($checkVoteQuery);
    $stmt->bind_param("ii", $commentId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $existingVote = $result->fetch_assoc();

    if ($existingVote) {
        if ($existingVote['Value'] === $voteValue) {
            $deleteVoteQuery = "DELETE FROM VOTE WHERE VotedOnID = ? AND Type = 'Comment' AND Owner = ?";
            $stmt = $conn->prepare($deleteVoteQuery);
            $stmt->bind_param("ii", $commentId, $userId);
            $stmt->execute();

            echo json_encode(['success' => true, 'new_vote_count' => getVoteCount($commentId)]);
            exit;
        } else {
            $updateVoteQuery = "UPDATE VOTE SET Value = ? WHERE VotedOnID = ? AND Type = 'Comment' AND Owner = ?";
            $stmt = $conn->prepare($updateVoteQuery);
            $stmt->bind_param("iii", $voteValue, $commentId, $userId);
            $stmt->execute();

            echo json_encode(['success' => true, 'new_vote_count' => getVoteCount($commentId)]);
            exit;
        }
    } else {
        $insertVoteQuery = "INSERT INTO VOTE (Type, Value, VotedOnID, Owner) VALUES ('Comment', ?, ?, ?)";
        $stmt = $conn->prepare($insertVoteQuery);
        $stmt->bind_param("iii", $voteValue, $commentId, $userId);
        $stmt->execute();

        echo json_encode(['success' => true, 'new_vote_count' => getVoteCount($commentId)]);
        exit;
    }
}

function getVoteCount($commentId)
{
    global $conn;
    $voteCountQuery = "SELECT SUM(Value) AS total_votes FROM VOTE WHERE VotedOnID = ? AND Type = 'Comment'";
    $stmt = $conn->prepare($voteCountQuery);
    $stmt->bind_param("i", $commentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total_votes'] ?? 0;
}
?>

