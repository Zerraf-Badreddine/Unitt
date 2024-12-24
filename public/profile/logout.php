<?php
session_start(); // Start the session
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session
header("Location: ../index.php"); // Redirect to the home page (or wherever you want)
exit();
?>