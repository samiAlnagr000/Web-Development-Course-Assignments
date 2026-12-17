<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    exit('رقم المنتج غير صحيح.');
}

$statement = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$statement->execute([':id' => $id]);
$product = $statement->fetch();

if (!$product) {
    exit('المنتج غير موجود.');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = trim($_POST['productName'] ?? '');
    $productPrice = trim($_POST['productPrice'] ?? '');
    $discountCoupon = trim($_POST['discountCoupon'] ?? '');
    $remainingAmount = trim($_POST['remainingAmount'] ?? '');

    if ($productName === '' || $productPrice === '' || $discountCoupon === '' || $remainingAmount === '') {
        $message = 'يرجى تعبئة جميع الحقول.';
        $messageType = 'error';
    } elseif (!is_numeric($productPrice) || !is_numeric($discountCoupon) || !is_numeric($remainingAmount)) {
        $message = 'يجب أن تكون حقول السعر والخصم والمبلغ المتبقي أرقامًا.';
        $messageType = 'error';
    } else {
        $imageDatabasePath = $product['product_image'];
        $newImageUploaded = isset($_FILES['productImage']) && $_FILES['productImage']['error'] !== UPLOAD_ERR_NO_FILE;

        if ($newImageUploaded && $_FILES['productImage']['error'] !== UPLOAD_ERR_OK) {
            $message = 'حدث خطأ أثناء رفع الصورة الجديدة.';
            $messageType = 'error';
        } else {
            if ($newImageUploaded) {
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $extension = strtolower(pathinfo($_FILES['productImage']['name'], PATHINFO_EXTENSION));
                $fileSize = $_FILES['productImage']['size'];

                if (!in_array($extension, $allowedExtensions, true)) {
                    $message = 'نوع الصورة غير مسموح.';
                    $messageType = 'error';
                } elseif ($fileSize > 5 * 1024 * 1024) {
                    $message = 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.';
                    $messageType = 'error';
                } else {
                    $uploadDirectory = __DIR__ . '/uploads';
                    if (!is_dir($uploadDirectory)) {
                        mkdir($uploadDirectory, 0755, true);
                    }

                    $imageName = uniqid('product_', true) . '.' . $extension;
                    $newImagePath = $uploadDirectory . '/' . $imageName;

                    if (move_uploaded_file($_FILES['productImage']['tmp_name'], $newImagePath)) {
                        if (!empty($product['product_image'])) {
                            $oldImagePath = __DIR__ . '/' . $product['product_image'];
                            if (is_file($oldImagePath)) {
                                unlink($oldImagePath);
                            }
                        }
                        $imageDatabasePath = 'uploads/' . $imageName;
                    } else {
                        $message = 'تعذر حفظ الصورة الجديدة.';
                        $messageType = 'error';
                    }
                }
            }

            if ($messageType !== 'error') {
                $update = $pdo->prepare('UPDATE products SET
                    product_name = :product_name,
                    product_price = :product_price,
                    discount_coupon = :discount_coupon,
                    remaining_amount = :remaining_amount,
                    product_image = :product_image
                    WHERE id = :id');

                $update->execute([
                    ':product_name' => $productName,
                    ':product_price' => $productPrice,
                    ':discount_coupon' => $discountCoupon,
                    ':remaining_amount' => $remainingAmount,
                    ':product_image' => $imageDatabasePath,
                    ':id' => $id,
                ]);

                header('Location: products.php');
                exit;
            }
        }
    }
}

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
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-form { display: flex; flex-direction: column; gap: 15px; direction: rtl; }
        .form-group { display: grid; grid-template-columns: 120px 220px; align-items: center; gap: 10px; }
        .form-group input { width: 100%; height: 35px; box-sizing: border-box; }
        .current-image { width: 150px; max-height: 150px; object-fit: contain; }
        .message { padding: 10px; text-align: center; }
        .error { background-color: #ffd1d1; color: #9b0000; }
        .back-link { text-align: center; }
    </style>
</head>
<body>
    <form class="edit-form" method="post" enctype="multipart/form-data">
        <h1>تعديل المنتج</h1>

        <?php if ($message !== ''): ?>
            <div class="message <?= e($messageType) ?>"><?= e($message) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="productName">اسم المنتج</label>
            <input id="productName" type="text" name="productName" value="<?= e($product['product_name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="productPrice">سعر المنتج</label>
            <input id="productPrice" type="number" name="productPrice" step="0.01" min="0" value="<?= e((string) $product['product_price']) ?>" required>
        </div>

        <div class="form-group">
            <label for="discountCoupon">كوبون الخصم</label>
            <input id="discountCoupon" type="number" name="discountCoupon" step="0.01" min="0" value="<?= e((string) $product['discount_coupon']) ?>" required>
        </div>

        <div class="form-group">
            <label for="remainingAmount">المبلغ المتبقي</label>
            <input id="remainingAmount" type="number" name="remainingAmount" step="0.01" min="0" value="<?= e((string) $product['remaining_amount']) ?>" required>
        </div>

        <?php if (!empty($product['product_image'])): ?>
            <div class="form-group">
                <span>الصورة الحالية</span>
                <img class="current-image" src="<?= e($product['product_image']) ?>" alt="<?= e($product['product_name']) ?>">
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="productImage">صورة جديدة</label>
            <input id="productImage" type="file" name="productImage" accept="image/*">
        </div>

        <button type="submit">حفظ التعديلات</button>
        <a class="back-link" href="products.php">العودة إلى المنتجات</a>
    </form>
</body>
</html>
