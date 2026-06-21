<?php
/**
 * Database Configuration
 */
$GEMINI_API_KEY = "AIzaSyA4rLiB7a3h87S_W4_9W2jZTjtlTL4QVPk"
ini_set('display_errors', 1);

$host = "sql307.infinityfree.com";
$user = "if0_41621028";
$pass = "kartik10730";
$db = "if0_41621028_Task_Manager";

// Suppress errors temporarily
mysqli_report(MYSQLI_REPORT_OFF);

// Try to connect to MySQL
$conn = new mysqli($host, $user, $pass, $db);

// Check for connection error
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}
?>