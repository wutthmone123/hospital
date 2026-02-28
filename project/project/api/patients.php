<?php
include "db.php";
include "response.php";

$result = $conn->query("SELECT * FROM patient");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

jsonResponse("success", "Patient list", $data);
?>
