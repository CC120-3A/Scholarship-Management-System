<?php
// delete_reminder.php
include 'db.php'; // database connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // make sure ID is an integer

    $stmt = $conn->prepare("DELETE FROM reminders WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?success=Reminder deleted successfully");
        exit();
    } else {
        echo "Error deleting reminder: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
