<?php
session_start();
include 'db.php'; // your database connection

$email = $_POST['email'];
$password = $_POST['password'];

// Check user in the users table
$stmt = $conn->prepare("SELECT id, first_name, last_name, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $first_name, $last_name, $hashed_password, $role);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        $_SESSION['id'] = $id;
        $_SESSION['name'] = $first_name . ' ' . $last_name;

        // If user is applicant, check their application status
        if ($role == 'applicant') {
            $checkApp = $conn->prepare("SELECT status FROM applications WHERE user_id = ?");
            $checkApp->bind_param("i", $id);
            $checkApp->execute();
            $checkApp->store_result();

            if ($checkApp->num_rows > 0) {
                $checkApp->bind_result($status);
                $checkApp->fetch();

                if ($status == 'approved') {
                    // treat as scholar
                    $_SESSION['role'] = 'scholar';
                    header("Location: scholar_dashboard.php");
                    exit;
                } elseif ($status == 'rejected') {
                    echo "❌ Sorry your application has been rejected because your parents have a decent job. <a href='login.html'>Go back</a>";
                    exit;
                } else {
                    // still pending applicant
                    $_SESSION['role'] = 'applicant';
                    header("Location: applicant_db.php");
                    exit;
                }
            } else {
                // no application record, just applicant
                $_SESSION['role'] = 'applicant';
                header("Location: applicant_db.php");
                exit;
            }
        } elseif ($role == 'admin') {
            $_SESSION['role'] = 'admin';
            header("Location: admin_dashboard.php");
            exit;
        } else {
            // fallback
            header("Location: applicant_db.php");
            exit;
        }

    } else {
        echo "Invalid password. <a href='login.html'>Try again</a>";
    }
} else {
    echo "Email not found. <a href='login.html'>Try again</a>";
}
?>
