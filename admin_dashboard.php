<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

include "db.php"; // database connection

// Applicants (pending)
$applicants = $conn->query("SELECT u.*, a.school, a.gender, a.status 
                            FROM users u 
                            JOIN applications a ON u.id = a.user_id
                            WHERE u.role = 'applicant' AND a.status = 'pending'
                            ORDER BY u.id ASC");

// Approved applicants
$approved   = $conn->query("SELECT u.*, a.school, a.gender 
                            FROM users u 
                            JOIN applications a ON u.id = a.user_id
                            WHERE a.status = 'approved'
                            ORDER BY u.id ASC");

// Rejected applicants
$rejected   = $conn->query("SELECT u.*, a.school, a.gender, a.reason 
                            FROM users u 
                            JOIN applications a ON u.id = a.user_id
                            WHERE a.status = 'rejected'
                            ORDER BY u.id ASC");

// Renewed scholars (separate table `renewed_scholars`)
$renewed   = $conn->query("SELECT * FROM renewed_scholars ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #eef1f5; }
        .header { background: linear-gradient(90deg, #007BFF, #0056b3); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0px 2px 5px rgba(0,0,0,0.2); }
        .container { display: flex; height: calc(100vh - 60px); }
        .sidebar { width: 20%; background: #ffffff; border-right: 1px solid #ccc; padding: 15px; box-shadow: 2px 0px 5px rgba(0,0,0,0.1); }
        .sidebar button { width: 100%; padding: 12px; margin-bottom: 10px; background: #007BFF; color: white; border: none; cursor: pointer; border-radius: 6px; font-size: 15px; transition: background 0.3s ease; }
        .sidebar button:hover { background: #0056b3; }
        .content { flex: 1; padding: 20px; overflow-y: auto; background: #fdfdfd; }
        #defaultImage { height: 100%; display: flex; align-items: center; justify-content: center; }
        #defaultImage img { max-width: 80%; max-height: 80%; object-fit: contain; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); }
        .section { display: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0px 2px 8px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { padding: 6px 12px; border: none; color: white; cursor: pointer; border-radius: 4px; text-decoration: none; display: inline-block; font-size: 14px; }
        .approve { background: #28a745; }
        .reject { background: #dc3545; }
        .view { background: #17a2b8; }
        .btn:hover { opacity: 0.85; }
    </style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <a href="logout.php" style="color:white; text-decoration:none; font-weight:bold;">Logout</a>
</div>

<div class="container">
    <div class="sidebar">
        <button onclick="showSection('applicants')">Applicants</button>
        <button onclick="showSection('approved')">Approved Applicants</button>
        <button onclick="showSection('rejected')">Rejected Applicants</button>
        <button onclick="showSection('renewed')">Renewed Scholars</button>
        <button onclick="showSection('announcement')">Add Announcement</button>
        <button onclick="showSection('reminder')">Add Reminder</button>
        <button onclick="generateReport()">Generate Report</button>
    </div>

    <div class="content">
        <!-- Default Picture -->
        <div id="defaultImage">
            <img src="SKL.jpeg" alt="Admin Picture">
        </div>

        <!-- Applicants Section -->
        <div id="applicants" class="section">
            <h3>Applicant List</h3>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>School</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php $count = 1; while ($row = $applicants->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= $row['last_name'] . ', ' . $row['first_name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['school'] ?></td>
                    <td><?= $row['gender'] ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                    <td>
                        <a href="view_application.php?id=<?= $row['id'] ?>" class="btn view" target="_blank">View</a>
                        <form action="update_status.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button class="btn approve" type="submit" name="status" value="approved">Accept</button>
                            <button class="btn reject" type="submit" name="status" value="rejected">Reject</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- Approved Applicants Section -->
        <div id="approved" class="section">
            <h3>Approved Applicants</h3>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Full Name</th>
                    <th>School</th>
                    <th>Gender</th>
                </tr>
                <?php $count = 1; while ($row = $approved->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= $row['last_name'] . ', ' . $row['first_name'] ?></td>
                    <td><?= $row['school'] ?></td>
                    <td><?= $row['gender'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- Rejected Applicants Section -->
        <div id="rejected" class="section">
            <h3>Rejected Applicants</h3>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Full Name</th>
                    <th>School</th>
                    <th>Gender</th>
                   
                </tr>
                <?php $count = 1; while ($row = $rejected->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= $row['last_name'] . ', ' . $row['first_name'] ?></td>
                    <td><?= $row['school'] ?></td>
                    <td><?= $row['gender'] ?></td>
                   
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

  <!-- Renewed Scholars Section -->
<div id="renewed" class="section">
    <h3>Renewed Scholars</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Full Name</th>
            <th>Assessment</th>
            <th>Grades</th>
            <th>Remarks</th>
            <th>Status</th>
            <th>Submitted At</th>
        </tr>
        <?php 
        $sql = "SELECT r.*, u.first_name, u.last_name 
                FROM renewals r
                JOIN users u ON r.user_id = u.id
                ORDER BY r.submitted_at DESC";
        $renewed = $conn->query($sql);

        $count = 1; 
        while ($row = $renewed->fetch_assoc()): 
            $fullName = $row['last_name'] . ", " . $row['first_name'];
        ?>
        <tr>
            <td><?= $count++ ?></td>
            <td><?= htmlspecialchars($fullName) ?></td>
            
            <!-- Show assessment image -->
            <td>
                <img src="uploads/<?= htmlspecialchars($row['photo_filename']) ?>" width="100">
            </td>
            
            <!-- Show grades image -->
            <td>
                <img src="uploads/<?= htmlspecialchars($row['grades_filename']) ?>" width="100">
            </td>

            <!-- Show remarks -->
            <td><?= nl2br(htmlspecialchars($row['remarks'])) ?></td>

            <!-- Show status -->
            <td><?= ucfirst($row['status']) ?></td>

            <!-- Show submitted date -->
            <td><?= $row['submitted_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Announcement Section -->
<div id="announcement" class="section">
    <h3>Announcements for Scholars</h3>

    <?php
    // Fetch announcements from DB
    $result = $conn->query("SELECT id, message, created_at FROM announcements ORDER BY created_at DESC");

    if ($result->num_rows > 0) {
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>
                    📢 " . htmlspecialchars($row['message']) . " 
                    <small>(" . $row['created_at'] . ")</small>
                    <form action='delete_announcement.php' method='POST' style='display:inline; margin-left:10px;'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit' class='btn reject' style='padding:2px 6px;'>Delete</button>
                    </form>
                  </li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No announcements yet.</p>";
    }
    ?>

    <br>
    <h3>Add Announcement</h3>
    <form action="add_announcement.php" method="POST">
        <textarea name="announcement" rows="5" style="width:100%;" placeholder="Type your announcement..." required></textarea>
        <br><br>
        <button class="btn approve" type="submit">Post Announcement</button>
    </form>
</div>


        <!-- Reminder Section -->
<div id="reminder" class="section">
    <h3>Reminders for Pending Applicants</h3>

    <?php
    include 'db.php'; // make sure connection is included

    // Fetch reminders from database
    $result = $conn->query("SELECT id, message, created_at FROM reminders ORDER BY created_at DESC");

    if ($result->num_rows > 0) {
        echo "<ul style='list-style:none; padding:0;'>";
        while ($row = $result->fetch_assoc()) {
            echo "<li style='margin-bottom:10px; padding:8px; border:1px solid #ccc; border-radius:5px;'>
                    📌 " . htmlspecialchars($row['message']) . " 
                    <small style='color:gray;'>(Posted: " . $row['created_at'] . ")</small>
                    <form action='delete_reminder.php' method='POST' style='display:inline; margin-left:10px;'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit' class='btn reject' style='background:red; color:white; border:none; padding:3px 8px; border-radius:4px; cursor:pointer;'>Delete</button>
                    </form>
                  </li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No reminders yet.</p>";
    }
    ?>

    <hr style="margin:20px 0;">

    <!-- Add Reminder Form -->
    <h3>Add New Reminder</h3>
    <form action="add_reminder.php" method="POST">
        <textarea name="reminder" rows="5" style="width:100%;" placeholder="Type your reminder..." required></textarea>
        <br><br>
        <button class="btn approve" type="submit">Post Reminder</button>
    </form>
</div>


<!-- Modal for report selection -->
<div id="reportModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:white; padding:20px; border-radius:8px; width:300px; text-align:center;">
        <h3>Select Report Type</h3>
        <button onclick="loadReport('allapproved.php')" style="margin:5px; padding:10px; width:100%;">All Approved Scholars</button>
        <button onclick="loadReport('allrejected.php')" style="margin:5px; padding:10px; width:100%;">All Rejected Applicants</button>
        <button onclick="loadReport('approved_report.php')" style="margin:5px; padding:10px; width:100%;">Approved Scholars Per School</button>
        <button onclick="loadReport('perSemester.php')" style="margin:5px; padding:10px; width:100%;">Approved Scholars Per Semester</button>
        <br><br>
        <button onclick="closeModal()" style="background:#dc3545; color:white; padding:8px 12px;">Close</button>
    </div>
</div>

<script>
    window.onload = function() {
        document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
        document.getElementById('defaultImage').style.display = 'flex';
    };

    function showSection(id) {
        document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
        document.getElementById('defaultImage').style.display = 'none';
        document.getElementById(id).style.display = 'block';
    }

    function generateReport() {
        document.getElementById('reportModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('reportModal').style.display = 'none';
    }

    function loadReport(page) {
        closeModal();
        window.open(page, "_blank");
    }
</script>

</body>
</html>
