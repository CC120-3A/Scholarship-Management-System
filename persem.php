<?php
include 'db_connect.php';

$semester = isset($_GET['sem']) ? $_GET['sem'] : '';

if ($semester) {
    $sql = "SELECT * FROM applications WHERE status = 'approved' AND sem = '$semester' ORDER BY last_name ASC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Approved Applicants Per Semester</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #ddd; }
        .print-btn { margin-top: 20px; }
        form { margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<h2>Approved Applicants Per Semester</h2>

<form method="GET" action="">
    <label>Select Semester:</label>
    <select name="sem" required>
        <option value="">--Choose Semester--</option>
        <option value="1st Semester" <?php if($semester=="1st Semester") echo "selected"; ?>>1st Semester</option>
        <option value="2nd Semester" <?php if($semester=="2nd Semester") echo "selected"; ?>>2nd Semester</option>
    </select>
    <button type="submit">View</button>
</form>

<?php if ($semester): ?>
<table>
    <tr>
        <th>#</th>
        <th>Last Name</th>
        <th>First Name</th>
        <th>Gender</th>
        <th>Semester</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        $no = 1;
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['last_name']}</td>
                    <td>{$row['first_name']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['sem']}</td>
                  </tr>";
            $no++;
        }
    } else {
        echo "<tr><td colspan='5'>No approved applicants found for $semester.</td></tr>";
    }
    ?>
</table>

<button onclick="window.print()" class="print-btn">Print</button>
<?php endif; ?>

</body>
</html>
