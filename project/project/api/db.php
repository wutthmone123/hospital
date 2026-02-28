<?php
$conn = new mysqli("localhost", "root", "", "appointment");

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");
header("Content-Type: application/json");
?>
