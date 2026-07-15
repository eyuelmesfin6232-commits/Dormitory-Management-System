<?php
// Database connection file
// This file is included in every page that needs database access

$server = "localhost";
$username = "root";
$password = "";
$database = "dormitory_db";

// Connect to MySQL
$conn = mysqli_connect($server, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
