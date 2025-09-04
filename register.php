<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "scholarship";

// Connect to DB
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST values
$last_name = $_POST['last_name'];
$first_name = $_POST['first_name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Default role and status
$role = "applicant";
$status = null; // User has not applied yet

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "Email already registered. <a href='register.html'>Try again</a>";
} else {
    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (last_name, first_name, email, password, role, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $last_name, $first_name, $email, $password, $role, $status);
    
   if ($stmt->execute()) {
    echo "
    <div style='
        font-family: Arial, sans-serif;
        text-align: center;
        margin-top: 80px;
    '>
        <div class='loader'></div>
        <p style='font-size: 20px; color: green; margin-top: 20px;'>
            ✅ Registered successfully! Redirecting to login...
        </p>
    </div>

    <style>
        /* Circle loader animation */
        .loader {
            border: 8px solid #f3f3f3; /* Light gray */
            border-top: 8px solid #4CAF50; /* Green */
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <script>
        // Wait 3 seconds then redirect
        setTimeout(function(){
            window.location.href = 'login.html';
        }, 3000);
    </script>
    ";
} else {
    echo "Error: " . $stmt->error;
}

}
?>
