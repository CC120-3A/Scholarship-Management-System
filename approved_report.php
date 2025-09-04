<?php
include 'db.php'; // your DB connection file

// Fetch approved applicants grouped by school
$sql = "SELECT a.school, u.last_name, u.first_name, u.email, a.gender, a.status 
        FROM applications a
        JOIN users u ON a.user_id = u.id
        WHERE a.status = 'approved'
        ORDER BY a.school ASC, u.last_name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Approved Scholars per School</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .buttons { margin-top: 20px; }
        .buttons button {
            padding: 10px 15px;
            margin-right: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .print { background-color: #4CAF50; color: white; }
        .back { background-color: #008CBA; color: white; }
    </style>
</head>
<body>
    <h1>Approved Scholars Report</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        $currentSchool = "";
        $count = 1;

        while ($row = $result->fetch_assoc()) {
            // Check if we moved to a new school
            if ($currentSchool !== $row['school']) {
                // Close previous table if not first
                if ($currentSchool !== "") {
                    echo "</table>";
                }

                // Print new school header
                $currentSchool = $row['school'];
                echo "<h2>School: " . htmlspecialchars($currentSchool) . "</h2>";
                echo "<table>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Status</th>
                        </tr>";
                $count = 1;
            }

            // Print row
            $fullName = $row['last_name'] . ", " . $row['first_name'];
            echo "<tr>
                    <td>{$count}</td>
                    <td>{$fullName}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
            $count++;
        }

        echo "</table>"; // close last table
    } else {
        echo "<p>No approved scholars found.</p>";
    }
    ?>

    <div class="buttons">
        <button class="back" onclick="window.location.href='admin_dashboard.php'">← Back</button>
        <button class="print" onclick="window.print()">🖨 Print</button>
    </div>
</body>
</html>
