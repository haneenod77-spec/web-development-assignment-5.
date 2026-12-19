<?php
include "db.php";
//   جدول المنتجات
$sqlProductsTable = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    coupon INT NOT NULL,
    remaining INT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL
)";
$pdo->exec($sqlProductsTable);
echo "<p>تم إنشاء جدول products بنجاح.</p>";

//  جدول المستخدمين (فيه نوع الحساب)
$sqlUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    account_type VARCHAR(20) NOT NULL
)";
$pdo->exec($sqlUsersTable);
echo "<p>تم إنشاء جدول users بنجاح.</p>";

// نضيف حساب المدير
$checkStmt = $pdo->query("SELECT user_id FROM users WHERE username = 'hanin'");
$existingHanin = $checkStmt->fetch(PDO::FETCH_ASSOC);

if (!$existingHanin) {
    $pdo->exec("INSERT INTO users (username, password, account_type) VALUES ('hanin', 'hanin11', 'admin')");
    echo "<p>تم إضافة حساب المدير</p>";
}

// نحذف حساب المدير القديم
$pdo->exec("DELETE FROM users WHERE username = 'aymen'");

echo '<br><a href="auth_page.php">الانتقال إلى صفحة تسجيل الدخول</a>';
