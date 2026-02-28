<?php
header('Content-Type: application/json; charset=utf-8');
include "db.php";

// Patients အကုန်လုံးကို ဆွဲထုတ်မယ်
$sql = "SELECT * FROM patient";
$result = $conn->query($sql);

$patients = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
    echo json_encode([
        "status" => "success",
        "message" => "Patient list",
        "data" => $patients
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); 
    echo json_encode([
        "status" => "error",
        "message" => "No patients found"
    ]);
}
?>