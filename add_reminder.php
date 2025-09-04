
<?php
// add_reminder.php
include 'db.php'; // database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reminder = trim($_POST['reminder']);

    if (!empty($reminder)) {
        // Insert into reminders table
        $stmt = $conn->prepare("INSERT INTO reminders (message, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $reminder);

        if ($stmt->execute()) {
            // Redirect back to admin dashboard with success
            header("Location: admin_dashboard.php?success=Reminder posted successfully");
            exit();
        } else {
            echo "Error saving reminder: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Reminder cannot be empty.";
    }
}

$conn->close();
?>
