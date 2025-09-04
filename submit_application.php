<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "scholarship";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$user_id = $_SESSION['id'];

// Cast numeric values properly
$age = isset($_POST['age']) ? (int) $_POST['age'] : 0;
$gpa = isset($_POST['gpa']) ? (float) $_POST['gpa'] : 0.0;

// Get all other submitted values
$school = $_POST['school'] ?? '';
$address = $_POST['address'] ?? '';
$gender = $_POST['gender'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';
$course = $_POST['course'] ?? '';
$year_level = $_POST['year_level'] ?? '';
$semester = $_POST['semester'] ?? '';
$application_date = date("d-m-Y");
$reason = $_POST['reason'] ?? '';
$father_name = $_POST['father_name'] ?? '';
$father_occupation = $_POST['father_occupation'] ?? '';
$mother_name = $_POST['mother_name'] ?? '';
$mother_occupation = $_POST['mother_occupation'] ?? '';

// Insert application into database
$stmt = $conn->prepare("INSERT INTO applications 
(user_id, school, address, age, gender, contact_number, course, year_level, semester,application_date, gpa, reason, father_name, father_occupation, mother_name, mother_occupation, status) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param(
   "ississsssssdssss",
    $user_id,
    $school,
    $address,
    $age,
    $gender,
    $contact_number,
    $course,
    $year_level,
    $semester,
    $application_date,  // this is a string
    $gpa,
    $reason,
    $father_name,
    $father_occupation,
    $mother_name,
    $mother_occupation
);


if ($stmt->execute()) {
    // Update user status to pending
    $update = $conn->prepare("UPDATE users SET status='pending' WHERE id=?");
    $update->bind_param("i", $user_id);
    $update->execute();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Application Submitted</title>
    </head>
    <body>
        <h2>Wait for the admin to review your application. Thank you!</h2>
        <a href="applicant_db.php">← Back to Dashboard</a>
    </body>
    </html>
    <?php
} else {
    echo "Error submitting application: " . $stmt->error;
}
?>
