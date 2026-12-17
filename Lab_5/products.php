<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_login();

$statement = $pdo->query('SELECT * FROM products ORDER BY id DESC');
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
    <title>عرض المنتجات</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            align-items: flex-start;
            padding: 30px;
            box-sizing: border-box;
        }

        .products-page {
            width: min(1100px, 100%);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0;
        }

        .add-link {
            display: inline-block;
            width: auto;
            text-decoration: none;
            text-align: center;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }

        .product-card {
            border: 1px solid #24b4fb;
            border-radius: 12px;
            padding: 15px;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .product-image {
            width: 100%;
            height: 180px;
            object-fit: contain;
            border-radius: 8px;
            background-color: #f2f2f2;
            margin-bottom: 12px;
        }

        .no-image {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
        }

        .product-card h2 {
            font-size: 20px;
            margin: 8px 0 15px;
        }

        .product-info {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eeeeee;
            padding: 8px 0;
        }

        .product-info:last-child {
            border-bottom: 0;
        }

        .empty-message {
            text-align: center;
            border: 1px dashed #777;
            padding: 30px;
        }

        .product-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }

        .product-actions a {
            flex: 1;
            padding: 8px;
            border-radius: 6px;
            color: #ffffff;
            text-align: center;
            text-decoration: none;
        }

        .edit-button {
            background-color: #198754;
        }

        .delete-button {
            background-color: #dc3545;
        }
    </style>
</head>

<body>
    <main class="products-page">
        <div class="page-header">
            <h1>المنتجات</h1>
            <a class="add-link" href="AddProduct.php">إضافة منتج جديد</a>
        </div>

        <?php if (count($products) === 0): ?>
            <div class="empty-message">لا توجد منتجات مسجلة حتى الآن.</div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <?php if (!empty($product['product_image'])): ?>
                            <img
                                class="product-image"
                                src="<?= e($product['product_image']) ?>"
                                alt="<?= e($product['product_name']) ?>">
                        <?php else: ?>
                            <div class="product-image no-image">لا توجد صورة</div>
                        <?php endif; ?>

                        <h2><?= e($product['product_name']) ?></h2>

                        <div class="product-info">
                            <span>السعر</span>
                            <strong><?= e((string) $product['product_price']) ?></strong>
                        </div>

                        <div class="product-info">
                            <span>كوبون الخصم</span>
                            <strong><?= e((string) $product['discount_coupon']) ?></strong>
                        </div>

                        <div class="product-info">
                            <span>المبلغ المتبقي</span>
                            <strong><?= e((string) $product['remaining_amount']) ?></strong>
                        </div>

                        <?php if (is_admin()): ?>
                            <div class="product-actions">
                                <a class="edit-button" href="edit-product.php?id=<?= (int) $product['id'] ?>">تعديل</a>
                                <a class="delete-button"
                                   href="delete-product.php?id=<?= (int) $product['id'] ?>"
                                   onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">حذف</a>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>
