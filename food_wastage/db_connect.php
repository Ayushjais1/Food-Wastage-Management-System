<?php
// Database configuration
$servername = "localhost";      // usually localhost
$username = "root";             // your MySQL username
$password = "";                 // your MySQL password
$database = "fwms";             // database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// Optional: set character set
mysqli_set_charset($conn, "utf8");
?>
