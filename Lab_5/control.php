<?php
require_once __DIR__ . '/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main-div{
            width: 100vh;
        }

        .button-div {
            display: flex;
            flex-direction: column;
            gap: 15px;

            direction: rtl;
        }

        .button-div a {
            display: block;
            width: 100%;
            box-sizing: border-box;
            border: 2px solid #24b4fb;
            background-color: #24b4fb;
            border-radius: 0.9em;
            padding: 0.8em 1.2em 0.8em 1em;
            font-size: 16px;
            color: white;
            text-align: center;
            text-decoration: none;
        }

        .button-div a:hover {
            background-color: #0071e2;
        }
       

        button:hover {
            background-color: #0071e2;
        }
        #buttonOut{
            margin-top: 100px;
            display: block;
            text-decoration: none;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="main-div">
        <div class="control-panel">
            <h1>لوحة التحكم</h1>
            <p>مرحبًا، <?= htmlspecialchars(current_user_name(), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="button-div">
            <?php if (is_admin()): ?>
                <a href="AddProduct.php">انقر لإضافة منتج</a>
                <a href="userMange.php">انقر لإدارة المستخدمين</a>
            <?php endif; ?>
            <a href="products.php">انقر لعرض المنتجات</a>
        </div>
        <a href="logout.php" id="buttonOut">تسجيل الخروج</a>
    </div>
</body>

</html>
