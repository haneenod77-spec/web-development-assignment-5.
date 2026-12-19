<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $account_type = $_POST["account_type"];

    if ($username != "" && $password != "") {
        $checkStmt = $pdo->query("SELECT user_id FROM users WHERE username = '$username'");
        $foundUser = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($foundUser) {
            $msg = "اسم المستخدم مستخدم مسبقاً اختر اسماً آخر";
        } else {
            $insertUserSql = "INSERT INTO users (username, password, account_type) VALUES ('$username', '$password', '$account_type')";
            if ($pdo->exec($insertUserSql) !== false) {
                // ندخل بالحساب الجديد ونتوجه حسب نوع الحساب
                $_SESSION["username"] = $username;
                $_SESSION["account_type"] = $account_type;

                if ($account_type == "admin") {
                    header("Location: dashboard.php");
                } else {
                    header("Location: shop_page.php");
                }
                exit;
            } else {
                $msg = "حدث خطأ أثناء إنشاء الحساب";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <style>
        body {
            background-color: #f4f0fa;
            margin: 30px;
        }
        .box {
            width: 420px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border: 1px solid #d1c4e9;
            text-align: center;
        }
        .box input, .box select {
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
        <h3>إدارة المستخدمين</h3>

        <form method="POST" action="users_page.php" autocomplete="off">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" autocomplete="new-password" required>

            <select name="account_type">
                <option value="admin">admin</option>
                <option value="enduser">enduser</option>
            </select>
            <br>
            <button type="submit">حفظ</button>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>

        <br>
        <a href="dashboard.php">رجوع للوحة التحكم</a>
    </div>

</body>
</html>
