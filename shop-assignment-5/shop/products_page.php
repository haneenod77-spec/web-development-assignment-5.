<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}
// هذه الواجهة للمدير فقط، والمستخدم العادي يذهب لواجهة عرض المحل
if ($_SESSION["account_type"] != "admin") {
    header("Location: shop_page.php");
    exit;
}

$current_user = $_SESSION["username"];

// الحذف
if (isset($_GET["delete_id"])) {
    $del_id = $_GET["delete_id"];
    $delSql = "DELETE FROM products WHERE product_id = $del_id";
    $pdo->exec($delSql);
    header("Location: products_page.php");
    exit;
}

$sql = "SELECT * FROM products ORDER BY product_id ASC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة المنتجات</title>
    <style>
        body {
            background-color: #f4f0fa;
            margin: 30px;
        }
        .top-bar {
            width: 90%;
            margin: 0 auto 20px auto;
            text-align: left;
        }
        .cards {
            width: 90%;
            margin: auto;
            text-align: center;
        }
        .card {
            display: inline-block;
            vertical-align: top;
            width: 200px;
            background: #fff;
            border: 1px solid #d1c4e9;
            padding: 12px;
            margin: 10px;
            text-align: center;
        }
        .card img {
            width: 120px;
            height: 120px;
        }
        .card h3 {
            color: #6a1b9a;
        }
        .btn-edit {
            color: #00695c;
            font-weight: bold;
            text-decoration: none;
            margin: 0 5px;
        }
        .btn-del {
            color: #c2185b;
            font-weight: bold;
            text-decoration: none;
            margin: 0 5px;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        مرحباً: <strong><?php echo $current_user; ?></strong> |
        <a href="dashboard.php">لوحة التحكم</a> |
        <a href="shop_page.php">عرض منتجات المحل</a> |
        <a href="auth_page.php?logout=1">تسجيل خروج</a>
    </div>

    <div class="cards">
        <?php if ($count > 0) {
            for ($i = 0; $i < $count; $i++) { ?>
            <?php
            $p_id = $products[$i]["product_id"];
            $p_name = $products[$i]["product_name"];
            $p_price = $products[$i]["price"];
            $p_coupon = $products[$i]["coupon"];
            $p_remaining = $products[$i]["remaining"];
            $p_image = $products[$i]["image_path"];
            ?>
            <div class="card">
                <?php if ($p_image != "") { ?>
                    <img src="<?php echo $p_image; ?>">
                <?php } else { ?>
                    <p>لا توجد صورة</p>
                <?php } ?>
                <h3><?php echo $p_name; ?></h3>
                <p>سعر المنتج: <?php echo $p_price; ?></p>
                <p>كوبون الخصم: <?php echo $p_coupon; ?></p>
                <p>المبلغ المتبقي: <?php echo $p_remaining; ?></p>
                <a class="btn-edit" href="edit_product.php?edit_id=<?php echo $p_id; ?>">تعديل</a>
                <a class="btn-del" href="products_page.php?delete_id=<?php echo $p_id; ?>">حذف</a>
            </div>
        <?php } } else { ?>
            <p>لا توجد منتجات حالياً</p>
        <?php } ?>
    </div>

</body>
</html>
