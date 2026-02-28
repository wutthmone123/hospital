<?php
include "db.php";
include "response.php";

$result = $conn->query("SELECT * FROM doctor");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

jsonResponse("success", "Doctor list", $data);
?>
