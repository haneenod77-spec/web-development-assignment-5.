<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

// عند إرسال الفورم (حفظ)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST["product_name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $_POST["remaining"];

    // إذا تركنا المبلغ المتبقي فارغاً نحسبه
    if ($remaining == "") {
        $remaining = $price - $coupon;
    }

    // رفع الصورة
    $image_path = "";
    if (isset($_FILES["product_image"]) && $_FILES["product_image"]["name"] != "") {
        if (!is_dir("images")) {
            mkdir("images");
        }
        $image_path = "images/" . time() . "_" . $_FILES["product_image"]["name"];
        move_uploaded_file($_FILES["product_image"]["tmp_name"], $image_path);
    }

    if ($product_name != "" && $price != "" && $coupon != "") {
        $insertSql = "INSERT INTO products (product_name, price, coupon, remaining, image_path)
                      VALUES ('$product_name', $price, $coupon, $remaining, '$image_path')";
        $pdo->exec($insertSql);

        // نرسل البيانات إلى واجهة المنتجات
        header("Location: products_page.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج</title>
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
    </style>
</head>
<body>

    <div class="box">
        <h3>إضافة منتج</h3>

        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <input type="text" name="product_name" placeholder="اسم المنتج" required>
            <input type="number" name="price" placeholder="سعر المنتج" required>
            <input type="number" name="coupon" placeholder="كوبون الخصم" required>
            <input type="number" name="remaining" placeholder="المبلغ المتبقي (يُحسب تلقائياً إن تُرك فارغاً)">
            <p>صورة المنتج:</p>
           <input type="file" name="product_image" id="product_image" accept="image/*" hidden>
<label for="product_image" style="background:#6a0dad; color:white; padding:8px 15px; border-radius:5px; cursor:pointer; display:inline-block;">
  اختر صورة المنتج
</label>
            <br>
            <button type="submit">حفظ</button>
        </form>

        <br>
        <a href="dashboard.php">رجوع للوحة التحكم</a>
    </div>

</body>
</html>
