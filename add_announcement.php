<?php
include 'db.php'; // your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcement = trim($_POST['announcement']);

    if (!empty($announcement)) {
        $sql = "INSERT INTO announcements (message, created_at) VALUES (?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $announcement);

        if ($stmt->execute()) {
            echo "<script>alert('Announcement posted successfully!'); window.location.href='admin_dashboard.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Please enter an announcement!";
    }
}
?>
