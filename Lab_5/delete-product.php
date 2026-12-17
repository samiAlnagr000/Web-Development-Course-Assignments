<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('رقم المنتج غير صحيح.');
}

$statement = $pdo->prepare('SELECT product_image FROM products WHERE id = :id');
$statement->execute([':id' => $id]);
$product = $statement->fetch();

if (!$product) {
    exit('المنتج غير موجود.');
}

$delete = $pdo->prepare('DELETE FROM products WHERE id = :id');
$delete->execute([':id' => $id]);

if (!empty($product['product_image'])) {
    $imagePath = __DIR__ . '/' . $product['product_image'];
    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

header('Location: products.php');
exit;
