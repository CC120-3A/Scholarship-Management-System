<?php
include "db.php";

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Update status to rejected
    $sql = "UPDATE applications SET status = 'rejected' WHERE user_id = $user_id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?msg=rejected_success");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
