<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "scholarship");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$type = isset($_GET['type']) ? intval($_GET['type']) : 1;

// SQL based on report type
switch ($type) {
    case 1: // All Scholars
        $title = "All Scholars";
        $sql = "SELECT * FROM users WHERE role='scholar'";
        break;
    case 2: // Approved First Semester
        $title = "Approved Scholars - First Semester";
        $sql = "SELECT u.*, a.semester FROM users u JOIN applications a ON u.id=a.user_id WHERE u.status='approved' AND a.semester='First'";
        break;
    case 3: // Approved Second Semester
        $title = "Approved Scholars - Second Semester";
        $sql = "SELECT u.*, a.semester FROM users u JOIN applications a ON u.id=a.user_id WHERE u.status='approved' AND a.semester='Second'";
        break;
    case 4: // Rejected Scholars
        $title = "Rejected Scholars";
        $sql = "SELECT u.*, a.reason FROM users u JOIN applications a ON u.id=a.user_id WHERE u.status='rejected'";
        break;
    default:
        $title = "All Scholars";
        $sql = "SELECT * FROM users WHERE role='scholar'";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?> Report</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .print-btn {
            background: #007BFF;
            color: white;
            padding: 8px 15px;
            border: none;
            cursor: pointer;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h2><?= $title ?></h2>
    <button class="print-btn" onclick="window.print()">Print</button>
    <table>
        <tr>
            <th>No.</th>
            <th>Full Name</th>
            <th>Email</th>
            <?php if ($type == 2 || $type == 3) echo "<th>Semester</th>"; ?>
            <?php if ($type == 4) echo "<th>Reason</th>"; ?>
        </tr>
        <?php
        $count = 1;
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $count++ ?></td>
            <td><?= $row['last_name'] . ', ' . $row['first_name'] ?></td>
            <td><?= $row['email'] ?></td>
            <?php if ($type == 2 || $type == 3) echo "<td>" . $row['semester'] . "</td>"; ?>
            <?php if ($type == 4) echo "<td>" . $row['reason'] . "</td>"; ?>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
