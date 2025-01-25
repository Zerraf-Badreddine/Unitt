<?php
session_start();

header('Content-Type: application/json');

$response = array('loggedIn' => false);

if (isset($_SESSION['USERID'])) {
    $response['loggedIn'] = true;
}

echo json_encode($response);
?>