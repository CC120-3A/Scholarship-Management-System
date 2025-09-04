<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "scholarship";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if (!isset($_GET['id'])) {
    echo "No applicant selected.";
    exit;
}

$user_id = $_GET['id'];

// Fetch applicant info from users table
$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id LIMIT 1");
if ($user_result->num_rows == 0) {
    echo "User not found.";
    exit;
}
$user = $user_result->fetch_assoc();

// Fetch application info from applications table
$app_result = $conn->query("SELECT * FROM applications WHERE user_id = $user_id LIMIT 1");
if ($app_result->num_rows == 0) {
    echo "No application form found for this applicant.";
    exit;
}
$app = $app_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Application</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { background: white; padding: 30px; max-width: 800px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 8px; border: 1px solid #ccc; }
        th { text-align: left; padding: 8px; background: #007BFF; color: white; border: 1px solid #ccc; }
    </style>
</head>
<body>

<div class="container">
    
 <a href="admin_dashboard.php" style="text-decoration:none; color:#007BFF; font-size:18px; font-weight:bold;">
        ← Back
    </a>
    <h2>Applicant Information</h2>
    <table>
        <tr><th>Full Name</th><td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($user['email']) ?></td></tr>
        <tr><th>Age</th><td><?= htmlspecialchars($app['age']) ?></td></tr>
        <tr><th>Gender</th><td><?= htmlspecialchars($app['gender']) ?></td></tr>
        <tr><th>Contact Number</th><td><?= htmlspecialchars($app['contact_number']) ?></td></tr>
        <tr><th>Address</th><td><?= htmlspecialchars($app['address']) ?></td></tr>
        <tr><th>School</th><td><?= htmlspecialchars($app['school']) ?></td></tr>
        <tr><th>Course</th><td><?= htmlspecialchars($app['course']) ?></td></tr>
        <tr><th>Year Level</th><td><?= htmlspecialchars($app['year_level']) ?></td></tr>
        <tr><th>Semester</th><td><?= htmlspecialchars($app['semester']) ?></td></tr>
      <tr><th>Application Date</th><td><?= htmlspecialchars($app['application_date']) ?></td></tr>
        <tr><th>GPA</th><td><?= htmlspecialchars($app['gpa']) ?></td></tr>
        <tr><th>Reason for Applying</th><td><?= htmlspecialchars($app['reason']) ?></td></tr>
        <tr><th>Father's Name</th><td><?= htmlspecialchars($app['father_name']) ?></td></tr>
        <tr><th>Father's Occupation</th><td><?= htmlspecialchars($app['father_occupation']) ?></td></tr>
        <tr><th>Mother's Name</th><td><?= htmlspecialchars($app['mother_name']) ?></td></tr>
        <tr><th>Mother's Occupation</th><td><?= htmlspecialchars($app['mother_occupation']) ?></td></tr>
    </table>
</div>

</body>
</html>
