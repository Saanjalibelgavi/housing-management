<?php
$conn = new mysqli("localhost", "root", "", "housing_society");

if ($conn->connect_error) {
    die("Database Connection Failed");
}

mysqli_set_charset($conn, "utf8mb4");
session_start();
?>
