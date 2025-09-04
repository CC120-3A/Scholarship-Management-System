<?php
$servername = "localhost"; // usually localhost
$username   = "root";      // default XAMPP user
$password   = "";          // default XAMPP has no password
$dbname     = "scholarship"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
