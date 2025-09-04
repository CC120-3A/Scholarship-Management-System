<?php
// update_status.php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];       // applicant's user_id (from hidden input)
    $status = $_POST['status']; // approved or rejected

    // Update applications table
    $sql = "UPDATE applications SET status = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        // ✅ Redirect back to admin dashboard after updating
        header("Location: admin_dashboard.php?msg=success");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
