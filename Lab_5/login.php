<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

start_user_session();

if (!empty($_SESSION['user_id'])) {
    header('Location: control.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'يرجى إدخال اسم المستخدم وكلمة المرور.';
    } else {
        $statement = $pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $statement->execute([':username' => $username]);
        $user = $statement->fetch();

        $validPassword = false;
        $legacyPassword = false;

        if ($user) {
            $validPassword = password_verify($password, $user['password']);

            // دعم المستخدم التجريبي القديم الذي أُضيف قبل تفعيل تشفير كلمات المرور.
            if (!$validPassword && hash_equals((string) $user['password'], $password)) {
                $validPassword = true;
                $legacyPassword = true;
            }
        }

        if ($validPassword) {
            if ($legacyPassword) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
                $update->execute([
                    ':password' => $newHash,
                    ':id' => $user['id'],
                ]);
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['account_type'] = $user['account_type'];

            if ($user['account_type'] === 'admin') {
                header('Location: control.php');
            } else {
                header('Location: shop-products.php');
            }
            exit;
        }

        $message = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 320px;
            direction: rtl;
        }

        .login-form input {
            height: 35px;
            box-sizing: border-box;
        }

        .error {
            padding: 10px;
            text-align: center;
            background-color: #ffd1d1;
            color: #9b0000;
        }
    </style>
</head>
<body>
    <form class="login-form" method="post">
        <h1>تسجيل الدخول</h1>

        <?php if ($message !== ''): ?>
            <div class="error"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <label for="username">اسم المستخدم</label>
        <input id="username" type="text" name="username" required autofocus>

        <label for="password">كلمة المرور</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">دخول</button>
    </form>
</body>
</html>
