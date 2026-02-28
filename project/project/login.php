<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$_SESSION["date"] = date('Y-m-d');

// Database ချိတ်ဆက်မှု
include("connection.php"); 

$error = '<label for="promter" class="form-label">&nbsp;</label>';

// --- API အပိုင်း (JSON နဲ့ ပို့လာရင် စစ်ဆေးဖို့) ---
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

// UI Form ကလာရင် $_POST၊ API ကလာရင် $input ထဲကယူမယ်
$email = $_POST['useremail'] ?? $input['email'] ?? '';
$password = $_POST['userpassword'] ?? $input['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "SELECT * FROM webuser WHERE email=?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $utype = $row['usertype'];

        // User Type အလိုက် Table ရွေးချယ်ခြင်း
        $table = ($utype == 'p') ? 'patient' : (($utype == 'a') ? 'admin' : 'doctor');
        $email_field = ($utype == 'p') ? 'pemail' : (($utype == 'a') ? 'aemail' : 'docemail');
        $pass_field = ($utype == 'p') ? 'ppassword' : (($utype == 'a') ? 'apassword' : 'docpassword');

        $checker_sql = "SELECT * FROM $table WHERE $email_field=? AND $pass_field=?";
        $stmt2 = $database->prepare($checker_sql);
        $stmt2->bind_param("ss", $email, $password);
        $stmt2->execute();
        $res = $stmt2->get_result();

        if ($res->num_rows == 1) {
            $user_data = $res->fetch_assoc();

            // --- အကယ်၍ API ကနေ လှမ်းခေါ်တာဆိုရင် JSON ထုတ်ပေးမယ် ---
            if (isset($input['email']) || $_SERVER['HTTP_ACCEPT'] == 'application/json') {
                header('Content-Type: application/json');
                unset($user_data[$pass_field]); // Password ဖယ်ထုတ်
                echo json_encode([
                    "status" => "success",
                    "message" => "Login successful",
                    "data" => [$user_data]
                ], JSON_PRETTY_PRINT);
                exit;
            }

            // --- ပုံမှန် Web Login ဆိုရင် Dashboard သွားမယ် ---
            $_SESSION['user'] = $email;
            $_SESSION['usertype'] = $utype;

            $redirects = ['p' => 'patient/index.php', 'a' => 'admin/index.php', 'd' => 'doctor/index.php'];
            header('location: ' . $redirects[$utype]);
            exit;

        } else {
            $error_msg = 'Wrong credentials: Invalid email or password';
        }
    } else {
        $error_msg = 'We cant found any acount for this email.';
    }

    // Error ဖြစ်ရင် JSON သို့မဟုတ် HTML ပြန်မယ်
    if (isset($input['email']) || $_SERVER['HTTP_ACCEPT'] == 'application/json') {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => $error_msg, "data" => []]);
        exit;
    } else {
        $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . $error_msg . '</label>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
    <title>Login</title>
</head>
<body>
    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td><p class="header-text">Welcome Back!</p></td>
            </tr>
            <tr>
                <td><p class="sub-text">Login with your details</p></td>
            </tr>
            <tr>
                <form action="" method="POST">
                <td class="label-td">
                    <label for="useremail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="email" name="useremail" class="input-text" placeholder="Email Address" required>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <label for="userpassword" class="form-label">Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="Password" name="userpassword" class="input-text" placeholder="Password" required>
                </td>
            </tr>
            <tr>
                <td><br><?php echo $error ?></td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="Login" class="login-btn btn-primary btn">
                </td>
            </tr>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Don't have an account? </label>
                    <a href="signup.php" class="hover-link1 non-style-link">Sign Up</a>
                    <br><br><br>
                </td>
            </tr>
            </form>
        </table>
    </div>
    </center>
</body>
</html>