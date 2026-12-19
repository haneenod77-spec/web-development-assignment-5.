<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}

$current_user = $_SESSION["username"];
$is_admin = false;
if ($_SESSION["account_type"] == "admin") {
    $is_admin = true;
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
    <title>واجهة عرض منتجات المحل</title>
    <style>
        body {
            background-color: #f4f0fa;
            margin: 30px;
        }
        .top-bar {
            width: 80%;
            margin: 0 auto 20px auto;
            text-align: left;
        }
        h2 {
            text-align: center;
            color: #6a1b9a;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #d1c4e9;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #6a1b9a;
            color: #fff;
        }
        img {
            width: 60px;
            height: 60px;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        مرحباً: <strong><?php echo $current_user; ?></strong> |
        <?php if ($is_admin == true) { ?>
            <a href="dashboard.php">لوحة التحكم</a> |
            <a href="products_page.php">واجهة المنتجات (تعديل وحذف)</a> |
        <?php } ?>
        <a href="auth_page.php?logout=1">تسجيل خروج</a>
    </div>

    <h2>منتجات المحل</h2>

    <table>
        <thead>
            <tr>
                <th>صورة المنتج</th>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0) {
                for ($i = 0; $i < $count; $i++) { ?>
                <?php
                $p_name = $products[$i]["product_name"];
                $p_price = $products[$i]["price"];
                $p_coupon = $products[$i]["coupon"];
                $p_remaining = $products[$i]["remaining"];
                $p_image = $products[$i]["image_path"];
                ?>
                <tr>
                    <td>
                        <?php if ($p_image != "") { ?>
                            <img src="<?php echo $p_image; ?>">
                        <?php } else { ?>
                            لا توجد صورة
                        <?php } ?>
                    </td>
                    <td><?php echo $p_name; ?></td>
                    <td><?php echo $p_price; ?></td>
                    <td><?php echo $p_coupon; ?></td>
                    <td><?php echo $p_remaining; ?></td>
                </tr>
            <?php } } else { ?>
                <tr>
                    <td colspan="5">لا توجد منتجات حالياً</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>
