<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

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
    } elseif (!isset($_FILES['productImage']) || $_FILES['productImage']['error'] !== UPLOAD_ERR_OK) {
        $message = 'يرجى اختيار صورة للمنتج.';
        $messageType = 'error';
    } else {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $originalName = $_FILES['productImage']['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $fileSize = $_FILES['productImage']['size'];

        if (!in_array($extension, $allowedExtensions, true)) {
            $message = 'نوع الصورة غير مسموح. اختر JPG أو PNG أو GIF أو WEBP.';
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
            $imagePath = $uploadDirectory . '/' . $imageName;
            $imageDatabasePath = 'uploads/' . $imageName;

            if (move_uploaded_file($_FILES['productImage']['tmp_name'], $imagePath)) {
                $sql = 'INSERT INTO products
                        (product_name, product_price, discount_coupon, remaining_amount, product_image)
                        VALUES (:product_name, :product_price, :discount_coupon, :remaining_amount, :product_image)';

                $statement = $pdo->prepare($sql);
                $statement->execute([
                    ':product_name' => $productName,
                    ':product_price' => $productPrice,
                    ':discount_coupon' => $discountCoupon,
                    ':remaining_amount' => $remainingAmount,
                    ':product_image' => $imageDatabasePath,
                ]);

                $message = 'تم حفظ المنتج بنجاح.';
                $messageType = 'success';
            } else {
                $message = 'حدث خطأ أثناء رفع صورة المنتج.';
                $messageType = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة منتج</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .product-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            direction: rtl;
        }

        .form-group {
            display: grid;
            grid-template-columns: 100px 220px;
            align-items: center;
            gap: 10px;
        }

        .form-group input {
            width: 100%;
            height: 35px;
            box-sizing: border-box;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success {
            background-color: #c8f7c5;
            color: #176b1a;
        }

        .error {
            background-color: #ffd1d1;
            color: #9b0000;
        }
    </style>
</head>

<body>
    <form class="product-form" action="" method="post" enctype="multipart/form-data">
        <?php if ($message !== ''): ?>
            <div class="message <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="productName">اسم المنتج</label>
            <input id="productName" type="text" name="productName" required>
        </div>

        <div class="form-group">
            <label for="productPrice">سعر المنتج</label>
            <input id="productPrice" type="number" name="productPrice" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="discountCoupon">كوبون الخصم</label>
            <input id="discountCoupon" type="number" name="discountCoupon" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="remainingAmount">المبلغ المتبقي</label>
            <input id="remainingAmount" type="number" name="remainingAmount" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label for="productImage">صورة المنتج</label>
            <input id="productImage" type="file" name="productImage" accept="image/*" required>
        </div>

        <button type="submit">حفظ المنتج</button>
    </form>
</body>

</html>
