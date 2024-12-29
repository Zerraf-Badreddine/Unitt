<?php
define('DB_HOST', '35.234.125.76');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'yacinekerairajlwza3im');
define('DB_NAME', 'unitt_db');

function getDbConnection() {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        error_log("Connection failed: " . $e->getMessage());
        return null;
    }
}
?>