<?php

$host = ""; // Provide your own host name
$user = "";
$password = "";
$database = ""; // Use newattendance by creating databased called upon name of it.

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>