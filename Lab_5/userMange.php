<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = trim($_POST['userName'] ?? '');
    $userPass = $_POST['userPass'] ?? '';
    $accountType = $_POST['accountType'] ?? 'endUser';

    if ($userName === '' || $userPass === '') {
        $message = 'يرجى إدخال اسم المستخدم وكلمة السر.';
        $messageType = 'error';
    } elseif (strlen($userPass) < 6) {
        $message = 'يجب أن تكون كلمة السر 6 أحرف على الأقل.';
        $messageType = 'error';
    } elseif (!in_array($accountType, ['admin', 'endUser'], true)) {
        $message = 'نوع الحساب غير صحيح.';
        $messageType = 'error';
    } else {
        try {
            $passwordHash = password_hash($userPass, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (username, password, account_type)
                                     VALUES (:username, :password, :account_type)');
            $insert->execute([
                ':username' => $userName,
                ':password' => $passwordHash,
                ':account_type' => $accountType,
            ]);

            $message = 'تمت إضافة المستخدم بنجاح.';
            $messageType = 'success';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $message = 'اسم المستخدم موجود مسبقًا.';
            } else {
                $message = 'حدث خطأ أثناء إضافة المستخدم.';
            }
            $messageType = 'error';
        }
    }
}

$statement = $pdo->query('SELECT id, username, account_type, created_at FROM users ORDER BY id DESC');
$users = $statement->fetchAll();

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
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { align-items: flex-start; padding: 30px; box-sizing: border-box; }
        .users-page { width: min(900px, 100%); }
        .user-form { display: flex; flex-direction: column; gap: 15px; border: 1px solid #24b4fb; padding: 20px; margin-bottom: 30px; direction: rtl; }
        .form-group { display: grid; grid-template-columns: 120px 250px; align-items: center; gap: 10px; }
        .form-group input, .form-group select { width: 100%; height: 35px; box-sizing: border-box; }
        .message { padding: 10px; margin-bottom: 15px; text-align: center; }
        .success { background-color: #c8f7c5; color: #176b1a; }
        .error { background-color: #ffd1d1; color: #9b0000; }
        table { width: 100%; border-collapse: collapse; background-color: #ffffff; }
        th, td { border: 1px solid #24b4fb; padding: 10px; text-align: center; }
        th { background-color: #24b4fb; color: #ffffff; }
        .delete-button { display: inline-block; background-color: #dc3545; color: #ffffff; padding: 6px 12px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
    <main class="users-page">
        <h1>إدارة المستخدمين</h1>

        <?php if ($message !== ''): ?>
            <div class="message <?= e($messageType) ?>"><?= e($message) ?></div>
        <?php endif; ?>

        <form class="user-form" method="post">
            <h2>إضافة مستخدم</h2>

            <div class="form-group">
                <label for="userName">اسم المستخدم</label>
                <input id="userName" type="text" name="userName" required>
            </div>

            <div class="form-group">
                <label for="userPass">كلمة السر</label>
                <input id="userPass" type="password" name="userPass" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="accountType">نوع الحساب</label>
                <select id="accountType" name="accountType" required>
                    <option value="admin">Admin</option>
                    <option value="endUser">End User</option>
                </select>
            </div>

            <button type="submit">حفظ المستخدم</button>
        </form>

        <h2>المستخدمون المسجلون</h2>

        <?php if (count($users) === 0): ?>
            <p>لا يوجد مستخدمون.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>الرقم</th>
                        <th>اسم المستخدم</th>
                        <th>نوع الحساب</th>
                        <th>تاريخ الإضافة</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= (int) $user['id'] ?></td>
                            <td><?= e($user['username']) ?></td>
                            <td><?= e($user['account_type']) ?></td>
                            <td><?= e($user['created_at']) ?></td>
                            <td>
                                <a class="delete-button"
                                   href="delete-user.php?id=<?= (int) $user['id'] ?>"
                                   onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
