<?php
$host = "localhost";
$user = "root"; // Change this to your DB username
$pass = "";     // Change this to your DB password
$db   = "quiz_results";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
