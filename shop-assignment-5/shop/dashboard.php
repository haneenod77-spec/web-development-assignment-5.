<?php
session_start();
include "db.php";

// فقط المدير يدخل لوحة التحكم
if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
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
        .box a {
            display: block;
            padding: 12px;
            margin: 12px 0;
            background-color: #6a1b9a;
            color: #fff;
            text-decoration: none;
        }
        .box a.logout {
            background-color: #c2185b;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>لوحة التحكم</h2>
        <p>مرحباً: <strong><?php echo $_SESSION["username"]; ?></strong></p>

        <a href="add_product.php">انقر لإضافة منتج</a>
        <a href="users_page.php">انقر لإدارة المستخدمين</a>
        <a href="shop_page.php">انقر لعرض المنتجات</a>
        <a href="auth_page.php?logout=1" class="logout">تسجيل خروج</a>
    </div>

</body>
</html>
