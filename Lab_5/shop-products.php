<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_login();

if (is_admin()) {
    header('Location: control.php');
    exit;
}

$statement = $pdo->query('SELECT product_name, product_price, discount_coupon, remaining_amount, product_image FROM products ORDER BY id DESC');
$products = $statement->fetchAll();

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض منتجات المحل</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            align-items: flex-start;
            padding: 25px;
            box-sizing: border-box;
        }

        .shop-page {
            width: min(950px, 100%);
            margin: auto;
        }

        .shop-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .shop-header h1 {
            margin: 0;
            color: #ffffff;
            background-color: #4779c6;
            border: 2px solid #1c3b70;
            padding: 10px 25px;
            font-size: 28px;
        }

        .logout-link {
            width: auto;
            background-color: #dc3545;
            text-decoration: none;
            text-align: center;
        }

        .products-table-wrapper {
            overflow-x: auto;
            background-color: #ffffff;
            border: 2px solid #1c3b70;
            padding: 16px;
            min-height: 400px;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .products-table th,
        .products-table td {
            border: 2px solid #111111;
            padding: 10px 8px;
            text-align: center;
            font-size: 18px;
        }

        .products-table th {
            color: #d71920;
            background-color: #ffffff;
            font-weight: bold;
        }

        .products-table td {
            color: #d71920;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .no-image {
            color: #777;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #555;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <main class="shop-page">
        <div class="shop-header">
            <h1>واجهة عرض منتجات المحل</h1>
            <a class="logout-link" href="logout.php">تسجيل الخروج</a>
        </div>

        <div class="products-table-wrapper">
            <?php if (count($products) === 0): ?>
                <div class="empty-message">لا توجد منتجات متاحة حاليًا.</div>
            <?php else: ?>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>سعر المنتج</th>
                            <th>كوبون الخصم</th>
                            <th>المبلغ المتبقي</th>
                            <th>صورة المنتج</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= e($product['product_name']) ?></td>
                                <td><?= e((string) $product['product_price']) ?></td>
                                <td><?= e((string) $product['discount_coupon']) ?></td>
                                <td><?= e((string) $product['remaining_amount']) ?></td>
                                <td>
                                    <?php if (!empty($product['product_image'])): ?>
                                        <img class="product-image"
                                             src="<?= e($product['product_image']) ?>"
                                             alt="<?= e($product['product_name']) ?>">
                                    <?php else: ?>
                                        <span class="no-image">لا توجد صورة</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
