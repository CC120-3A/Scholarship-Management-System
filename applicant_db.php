<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "scholarship";

$conn = new mysqli($host, $user, $pass, $db);

// ✅ Count approved applications from applications table
$result = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'approved'");
$row = $result->fetch_assoc();
$count = $row['count'];

$slots = 100;

// ✅ Check if current applicant already applied
$check = $conn->prepare("SELECT status FROM applications WHERE user_id = ?");
$check->bind_param("i", $_SESSION['id']);
$check->execute();
$check->bind_result($status);
$check->fetch();
$check->close();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>Applicant Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url('k.jpg');
            background-repeat: no-repeat;
            background-position: calc(50% + 40px) 69px;
            background-attachment: fixed;
            background-size: 44%;
            color: white;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.6);
            padding: 20px;
        }

        .header-title {
            font-size: 24px;
            font-weight: bold;
        }

        .logout {
            text-decoration: none;
            color: #00e6ff;
            font-weight: bold;
        }

        .container {
            padding: 30px;
        }

        .buttons-column {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
            margin-top: 50px;
            margin-left: 25px;
            max-width: 500px;
        }

        .btn {
            padding: 35px;
            border: none;
            font-size: 22px;
            cursor: pointer;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .btn-apply {
            background: #007BFF;
        }

        .message {
            margin-top: 30px;
            background: rgba(255,255,255,0.2);
            padding: 20px;
            border-radius: 10px;
            width: fit-content;
        }

        /* Program Rules Box */
        .program-rules-box {
            margin-top: 10px;
            width: 70%;
            background-color: #fff;
            color: #34495e;
            border: 2px solid black;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
             margin-left: -20px;
        }

        .program-rules-box h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .program-rules-box ul {
            list-style-type: disc;
            padding-left: 20px;
            line-height: 1.8;
            font-size: 16px;
        }

        .slots-box {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(0,0,0,0.6);
            padding: 50px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 32px;
            color: #fff;
            z-index: 1000;
        }

        .announcement-box {
            position: fixed;
            top: 100px;
            right: 20px;
            width: 300px;
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(8px);
            color: white;
            z-index: 1000;
        }

        .announcement-box h3 {
            margin-top: 0;
            font-size: 18px;
            border-bottom: 1px solid #fff;
            padding-bottom: 5px;
        }

        .welcome-heading {
            text-align: center;
            margin-bottom: 10px;
            margin-top: 10px;
            max-width: 300px;
             margin-top: -50px;
        }

        .welcome-heading .welcome-text {
            font-family: 'Great Vibes', cursive;
            font-size: 48px;
            text-shadow: 1px 1px 3px black;
            margin-bottom: 5px;
            color: red;
        }

        .welcome-heading .scholarship-text {
            font-size: 46px;
            font-weight: bold;
            text-shadow: 2px 2px 6px black;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="header-title">LUMIN-AWA KALINGA</div>
    <div><a class="logout" href="logout.php">Logout</a></div>
</div>

<div class="container">
    <h2>Welcome, <?= $_SESSION['name']; ?></h2>

    <div class="welcome-heading">
        <div class="welcome-text">Welcome to</div>
        <div class="scholarship-text">PLGU SCHOLARSHIP</div>
    </div>

    <div class="buttons-column">
        <?php if ($status == 'pending'): ?>
            <div class="message">Wait for the admin to review your application.</div>
        <?php elseif ($status == 'approved'): ?>
            <div class="message">You are already approved as a scholar.</div>
        <?php elseif ($status == 'rejected'): ?>
            <div class="message">Your application was rejected.</div>
        <?php else: ?>
            <?php if ($count < $slots): ?>
                <form method="POST" action="application_form.php">
                    <button class="btn btn-apply" type="submit" name="apply">Apply for Scholarship</button>
                </form>
            <?php else: ?>
                <div class="message">Application is now closed. All slots are full.</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Program Rules below Apply button -->
        <div class="program-rules-box">
            <h2>Scholarship Program Rules</h2>
            <ul>
                <li>Open to all college students in need of financial aid.</li>
                <li>Must maintain a minimum GPA of 2.5.</li>
                <li>Application approval subject to admin review.</li>
            </ul>
        </div>
    </div>
</div>

<div class="slots-box">
    <?= ($count < $slots) ? "$count / $slots slots" : "Full"; ?>
</div>

<div class="announcement-box">
    <h3>📢 Reminders</h3>
    <?php
    $result = $conn->query("SELECT message, created_at FROM reminders ORDER BY created_at DESC LIMIT 5");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<p><strong>" . date("M d, Y", strtotime($row['created_at'])) . ":</strong> " . htmlspecialchars($row['message']) . "</p>";
        }
    } else {
        echo "<p>No reminders yet.</p>";
    }
    ?>
</div>

</body>
</html>
