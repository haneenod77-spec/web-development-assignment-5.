<?php
session_start();
include "db.php";
if (isset($_GET["logout"])) {
    session_unset(); // من الكاش
    session_destroy(); // من السرفر
    header("Location: auth_page.php");
    exit;
}
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    if ($username != "" && $password != "") {
        $loginStmt = $pdo->query("SELECT user_id, username, password, account_type FROM users WHERE username = '$username' AND password = '$password'");
        $userRow = $loginStmt->fetch(PDO::FETCH_ASSOC);

        if ($userRow) {
            $_SESSION["username"] = $userRow["username"];
            $_SESSION["account_type"] = $userRow["account_type"];

            // حسب نوع الحساب نحدد الصفحة
            if ($userRow["account_type"] == "admin") {
                header("Location: dashboard.php");
            } else {
                header("Location: shop_page.php");
            }
            exit;
        } else {
            $msg = "اسم المستخدم أو كلمة السر غير صحيحة";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body {
            background-color: #f4f0fa;
            margin: 50px;
        }
        .box {
            width: 420px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border: 1px solid #d1c4e9;
            text-align: center;
        }
        .box input {
            width: 85%;
            padding: 9px;
            margin: 8px 0;
        }
        .box button {
            padding: 9px 20px;
            margin-top: 12px;
            cursor: pointer;
            border: none;
            color: #fff;
            background-color: #6a1b9a;
        }
        .msg {
            margin-top: 12px;
            color: #c2185b;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>تسجيل الدخول</h2>

        <form method="POST" action="auth_page.php" autocomplete="off">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" autocomplete="new-password" required>
            <br>
            <button type="submit">تسجيل دخول</button>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>
    </div>

</body>
</html>
