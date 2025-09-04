<?php
include 'db.php';  // make sure db.php connects to your database

if (isset($_GET['school'])) {
    $school = $_GET['school'];

    $sql = "SELECT * FROM applications 
            WHERE status = 'approved' AND school = ?
            ORDER BY last_name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $school);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    die("No school selected.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Approved Scholars - <?= htmlspecialchars($school) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Approved Scholars - <?= htmlspecialchars($school) ?></h2>
    <table>
        <tr>
            <th>#</th>
            <th>Last Name</th>
            <th>First Name</th>
            <th>ID Number</th>
        </tr>
        <?php 
        $i = 1;
        while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['last_name']) ?></td>
                <td><?= htmlspecialchars($row['first_name']) ?></td>
                <td><?= htmlspecialchars($row['id_number']) ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
