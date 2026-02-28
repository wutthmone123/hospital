<?php
header('Content-Type: application/json; charset=utf-8');
include "db.php";

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

// Data တွေကို လက်ခံမယ် (Localhost စမ်းလို့ရအောင် $_GET ပါ ထည့်ပေးထားပါတယ်)
$name     = $_POST['name']     ?? $_GET['name']     ?? $input['name']     ?? '';
$email    = $_POST['email']    ?? $_GET['email']    ?? $input['email']    ?? '';
$password = $_POST['password'] ?? $_GET['password'] ?? $input['password'] ?? '';
$role     = $_POST['role']     ?? $_GET['role']     ?? $input['role']     ?? 'p'; // 'p' သို့မဟုတ် 'd' (Default က patient)

if (!$name || !$email || !$password) {
    echo json_encode([
        "status" => "error",
        "message" => "All fields (name, email, password) are required",
        "data" => []
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// ၁။ webuser table ထဲမှာ ဒီ email ရှိနှင့်ပြီးသားလား အရင်စစ်မယ်
$checkEmail = $conn->prepare("SELECT * FROM webuser WHERE email = ?");
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
if ($checkEmail->get_result()->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already exists", "data" => []]);
    exit;
}

// ၂။ webuser table ထဲကို အရင်ထည့်မယ် (ဒါမှ Login ဝင်လို့ရမှာပါ)
$stmt1 = $conn->prepare("INSERT INTO webuser (email, usertype) VALUES (?, ?)");
$stmt1->bind_param("ss", $email, $role);
$stmt1->execute();

// ၃။ Role အလိုက် သက်ဆိုင်ရာ Table ထဲ ထည့်မယ်
if ($role === 'd') {
    // Doctor အနေနဲ့ register လုပ်ခြင်း
    $sql = "INSERT INTO doctor (docemail, docname, docpassword) VALUES (?, ?, ?)";
    $role_name = "Doctor";
} else {
    // Patient အနေနဲ့ register လုပ်ခြင်း
    $sql = "INSERT INTO patient (pemail, pname, ppassword) VALUES (?, ?, ?)";
    $role_name = "Patient";
}

$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("sss", $email, $name, $password); // သင့် screenshot အရ password ကို plain text ပဲ ထည့်ထားပါတယ်

if ($stmt2->execute()) {
    $last_id = $stmt2->insert_id;
    
    echo json_encode([
        "status" => "success",
        "message" => "$role_name registered successfully",
        "data" => [
            [
                "id"    => (string)$last_id,
                "name"  => $name,
                "email" => $email,
                "role"  => $role_name
            ]
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed", "data" => []]);
}

$conn->close();
?>