<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

// عند إرسال الفورم (تحديث)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_val = $_POST["edit_id"];
    $product_name = $_POST["product_name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $_POST["remaining"];

    if ($remaining == "") {
        $remaining = $price - $coupon;
    }

    // الصورة القديمة تبقى إذا لم نختر صورة جديدة
    $image_path = $_POST["old_image"];
    if (isset($_FILES["product_image"]) && $_FILES["product_image"]["name"] != "") {
        if (!is_dir("images")) {
            mkdir("images");
        }
        $image_path = "images/" . time() . "_" . $_FILES["product_image"]["name"];
        move_uploaded_file($_FILES["product_image"]["tmp_name"], $image_path);
    }

    if ($product_name != "" && $price != "" && $coupon != "") {
        $updateSql = "UPDATE products
                      SET product_name = '$product_name',
                          price = $price,
                          coupon = $coupon,
                          remaining = $remaining,
                          image_path = '$image_path'
                      WHERE product_id = $id_val";
        $pdo->exec($updateSql);

        // نحدّث البيانات في واجهة المنتجات
        header("Location: products_page.php");
        exit;
    }
}

// جلب بيانات المنتج المراد تعديله
if (!isset($_GET["edit_id"])) {
    header("Location: products_page.php");
    exit;
}
$eid = $_GET["edit_id"];
$stmtEdit = $pdo->query("SELECT * FROM products WHERE product_id = $eid");
$rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

if (!$rowEdit) {
    header("Location: products_page.php");
    exit;
}

$edit_id = $rowEdit["product_id"];
$product_name = $rowEdit["product_name"];
$price = $rowEdit["price"];
$coupon = $rowEdit["coupon"];
$remaining = $rowEdit["remaining"];
$image_path = $rowEdit["image_path"];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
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
        <h3>تعديل المنتج</h3>

        <form method="POST" action="edit_product.php?edit_id=<?php echo $edit_id; ?>" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
            <input type="hidden" name="old_image" value="<?php echo $image_path; ?>">

            <input type="text" name="product_name" placeholder="اسم المنتج" value="<?php echo $product_name; ?>" required>
            <input type="number" name="price" placeholder="سعر المنتج" value="<?php echo $price; ?>" required>
            <input type="number" name="coupon" placeholder="كوبون الخصم" value="<?php echo $coupon; ?>" required>
            <input type="number" name="remaining" placeholder="المبلغ المتبقي" value="<?php echo $remaining; ?>">
            <p>صورة المنتج (اتركها فارغة للإبقاء على الصورة الحالية):</p>
            <input type="file" name="product_image" accept="image/*">
            <br>
            <button type="submit">تحديث</button>
        </form>

        <br>
        <a href="products_page.php">إلغاء</a>
    </div>

</body>
</html>
