<?php
include 'db.php'; // database connection

// Fetch rejected applicants with names from users table
$sql = "SELECT a.id, u.last_name, u.first_name, u.email, a.school, a.gender, a.status 
        FROM applications a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'rejected'
        ORDER BY u.last_name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rejected Applicants Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .buttons {
            margin-top: 20px;
        }
        .buttons button {
            padding: 10px 15px;
            margin-right: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .print { background-color: #4CAF50; color: white; }
        .cancel { background-color: #f44336; color: white; }
        .back { background-color: #008CBA; color: white; }
    </style>
</head>
<body>
    <h2>Rejected Applicants Report</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>School</th>
            <th>Gender</th>
            <th>Status</th>
        </tr>
        <?php
        $count = 1;
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $fullName = $row['last_name'] . ", " . $row['first_name'];
                echo "<tr>
                        <td>{$count}</td>
                        <td>{$fullName}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['school']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
                $count++;
            }
        } else {
            echo "<tr><td colspan='6'>No rejected applicants found.</td></tr>";
        }
        ?>
    </table>

    <div class="buttons">
        <button class="back" onclick="window.location.href='admin_dashboard.php'">← Back</button>
        <button class="print" onclick="window.print()">🖨 Print</button>
        <button class="cancel" onclick="window.location.href='admin_dashboard.php'">✖ Cancel</button>
    </div>
</body>
</html>
