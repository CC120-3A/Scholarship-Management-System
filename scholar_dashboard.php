<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'scholar') {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "scholarship";

$conn = new mysqli($host, $user, $pass, $db);

// Get user last name, first name (from users) and status (from applications)
$id = $_SESSION['id'];

$userQuery = $conn->prepare("
    SELECT u.last_name, u.first_name, a.status
    FROM users u
    JOIN applications a ON u.id = a.user_id
    WHERE u.id = ?
");
$userQuery->bind_param("i", $id);
$userQuery->execute();
$userQuery->bind_result($last_name, $first_name, $status);
$userQuery->fetch();
$userQuery->close();


// Get latest announcement
$annResult = $conn->query("SELECT message FROM announcements ORDER BY created_at DESC LIMIT 1");
$announcement = $annResult->fetch_assoc()['message'] ?? "No announcements yet.";

// Get renewal history
$renewQuery = $conn->prepare("SELECT submitted_at, status FROM renewals WHERE user_id = ? ORDER BY submitted_at DESC");
$renewQuery->bind_param("i", $id);
$renewQuery->execute();
$renewQuery->store_result();
$renewQuery->bind_result($submitted_at, $renew_status);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Scholar Dashboard</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        background: #f3f6f9;
        padding: 20px;
    }
    h1 {
        background: #00695c;
        color: white;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
    }
    .info, .announcement, .renewals {
        margin-top: 20px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 10px #ccc;
    }
    .btn {
        margin-top: 10px;
        padding: 10px 20px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }
    table {
        width: 100%;
        margin-top: 10px;
        border-collapse: collapse;
    }
    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }
  </style>
</head>
<body>

<h1>
    <img src="k.jpg" alt="Logo" 
         style="width:40px; height:40px; vertical-align:middle; margin-right:10px; border-radius:50%;">
    LUMIN-AWA KALINGA SCHOLAR 
</h1>


<div style="text-align: right;">
    <a href="logout.php" style="text-decoration:none; color:#007BFF; font-weight:bold;">Logout</a>
</div>

<div class="info">
    <h3>Welcome, <?php echo htmlspecialchars($last_name . ' ' . $first_name); ?></h3>
    <p><strong>Status:</strong> <?php echo ucfirst($status); ?></p>
</div>

<div class="announcement">
    <h3>📢 Latest Announcement</h3>
    <p><?php echo nl2br(htmlspecialchars($announcement)); ?></p>
</div>

<div class="renewals">
    <h3>🔁 Scholarship Renewal</h3>
    <a class="btn" href="renew_form.php">Renew Now</a>

    <h4>📋 Your Renewal History</h4>
    <?php if ($renewQuery->num_rows > 0): ?>
    <table>
        <tr><th>Date Submitted</th><th></th></tr>
        <?php while ($renewQuery->fetch()): ?>
            <tr>
                <td><?php echo date("F d, Y", strtotime($submitted_at)); ?></td>
               
            </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No renewal records yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
