<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "scholarship";

$conn = new mysqli($host, $user, $pass, $db);

// Update user status to pending (application submitted)
$stmt = $conn->prepare("UPDATE users SET status = 'pending' WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id']);
if ($stmt->execute()) {
    header("Location: applicant_dashboard.php");
} else {
    echo "Error: " . $stmt->error;
}
