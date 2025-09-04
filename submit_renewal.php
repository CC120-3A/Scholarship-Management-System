<?php
include 'db.php'; // DB connection
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get logged-in user ID
    $user_id = $_SESSION['id'];

    // Allowed file types
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

    // File inputs
    $photo = $_FILES['photo'];
    $grades = $_FILES['grades'];

    // Check file types
    if (!in_array($photo['type'], $allowed_types) || !in_array($grades['type'], $allowed_types)) {
        die("❌ Only JPG, JPEG, and PNG files are allowed.");
    }

    // Upload directory
    $target_dir = "uploads/";

    // Create unique names for each file (to avoid overwrite)
    $photo_name = uniqid() . "_" . basename($photo['name']);
    $grades_name = uniqid() . "_" . basename($grades['name']);

    $photo_path = $target_dir . $photo_name;
    $grades_path = $target_dir . $grades_name;

    // Move uploaded files
    if (move_uploaded_file($photo['tmp_name'], $photo_path) && move_uploaded_file($grades['tmp_name'], $grades_path)) {
        
        // Save into renewals table
        $sql = "INSERT INTO renewals (user_id, photo_filename, grades_filename, status) 
                VALUES ('$user_id', '$photo_name', '$grades_name', 'pending')";
        
        if ($conn->query($sql)) {
            header("Location: scholar_dashboard.php?success=1");
            exit();
        } else {
            echo "❌ Database error: " . $conn->error;
        }

    } else {
        echo "❌ Failed to upload files.";
    }
}
?>
