<?php
include "db.php";

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Update status to approved
    $sql = "UPDATE applications SET status = 'approved' WHERE user_id = $user_id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?msg=approved_success");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
