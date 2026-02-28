
<?php
header('Content-Type: application/json; charset=utf-8');
include "db.php";

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

$email = $_POST['email'] ?? $_GET['email'] ?? $input['email'] ?? '';
$password = $_POST['password'] ?? $_GET['password'] ?? $input['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Email and password required", "data" => []]);
    exit;
}

// ၁။ webuser table မှာ အရင်စစ်ပြီး ဘယ်သူလဲဆိုတာ သိအောင်လုပ်မယ် (usertype ကိုကြည့်မယ်)
$sql = "SELECT * FROM webuser WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$webuser = $res->fetch_assoc();

if ($webuser) {
    $utype = $webuser['usertype']; // 'p' ဆိုရင် patient, 'd' ဆိုရင် doctor

    if ($utype == 'p') {
        $query = "SELECT * FROM patient WHERE pemail=? AND ppassword=?";
    } elseif ($utype == 'd') {
        $query = "SELECT * FROM doctor WHERE docemail=? AND docpassword=?";
    } else {
        echo json_encode(["status" => "error", "message" => "Admin login not allowed here", "data" => []]);
        exit;
    }

    // ၂။ သက်ဆိုင်ရာ Table (Doctor သို့မဟုတ် Patient) ထဲမှာ Data သွားဆွဲမယ်
    $stmt2 = $conn->prepare($query);
    $stmt2->bind_param("ss", $email, $password);
    $stmt2->execute();
    $result = $stmt2->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Password တွေကို JSON ထဲမှာ ဖျောက်ခဲ့မယ်
        unset($user['ppassword']);
        unset($user['docpassword']);

        $api_key = bin2hex(random_bytes(16));

        echo json_encode([
            "status" => "success",
            "message" => ($utype == 'p' ? "Patient" : "Doctor") . " login successful",
            "api_key" => $api_key,
            "user_type" => $utype,
            "data" => [$user]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}

// ၃။ ဘာမှမတွေ့ရင် Error ပြမယ်
echo json_encode(["status" => "error", "message" => "Invalid email or password", "data" => []]);

$conn->close();
?>
$stmt->close();
$conn->close();
?>