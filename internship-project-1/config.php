<?php
/**
 * Database Configuration File
 * Establishes PDO connection to MySQL database and starts session
 */

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "internship_tracking_1";

try {
    // Create PDO connection with error handling
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Display connection error and stop execution
    die("Connection failed: " . $e->getMessage());
}

// Start session for user authentication
session_start();
?>