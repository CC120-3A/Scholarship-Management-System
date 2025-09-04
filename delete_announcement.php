<?php
include 'db.php'; // database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']); // ensure it's an integer

    $sql = "DELETE FROM reminders WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php#reminder"); // go back to reminders section
        exit();
    } else {
        echo "Error deleting reminder: " . $conn->error;
    }
}
?>
