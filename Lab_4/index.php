<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // استقبال اسم الطالب وحالته
    $name = $_POST["name"];
    $status = $_POST["status"];

    // معلومات الصورة
    $imageName = $_FILES["image"]["name"];
    $imageTmpName = $_FILES["image"]["tmp_name"];

    // إنشاء اسم جديد للصورة حتى لا تتكرر الأسماء
    $newImageName = time() . "_" . $imageName;

    // تحديد مكان حفظ الصورة
    $imagePath = "uploads/" . $newImageName;

    // نقل الصورة إلى مجلد uploads
    move_uploaded_file($imageTmpName, $imagePath);

    // تجهيز أمر الإدخال
    $sql = "INSERT INTO students (image, name, status)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // s = نص، s = نص، i = رقم صحيح
    $stmt->bind_param("ssi", $imagePath, $name, $status);

    // تنفيذ عملية الحفظ
    if ($stmt->execute()) {

        // إعادة تحميل الصفحة بعد الحفظ
        header("Location: index.php");
        exit;

    } else {
        echo "حدث خطأ أثناء حفظ البيانات";
    }

    $stmt->close();
}
// جلب جميع الطلاب من قاعدة البيانات
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <title>بيانات الطلاب</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            padding: 30px;
        }

        .form-container {
            width: 500px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
        }

        button {
            margin-top: 20px;
            background-color: #1976d2;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: #0d47a1;
        }
.students-container {
    width: 90%;
    margin: 30px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.student-card {
    background-color: white;
    border-radius: 10px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 0 10px #bbb;
}

.student-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
}

.student-card h2 {
    color: #333;
    margin: 15px 0;
}

.success {
    color: green;
    font-weight: bold;
}

.failed {
    color: red;
    font-weight: bold;
}
    </style>
</head>

<body>

    <div class="form-container">

        <h1>إضافة طالب</h1>

        <form method="POST" enctype="multipart/form-data">

            <label for="image">صورة الطالب</label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/*"
                required
            >

            <label for="name">اسم الطالب</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="اكتب اسم الطالب"
                required
            >

            <label for="status">حالة الطالب</label>
            <select id="status" name="status">
                <option value="1">ناجح</option>
                <option value="0">راسب</option>
            </select>

            <button type="submit">إضافة الطالب</button>

        </form>
<h1>قائمة الطلاب</h1>

<div class="students-container">

    <?php while ($student = $result->fetch_assoc()) { ?>

        <div class="student-card">

            <img
                src="<?php echo $student['image']; ?>"
                alt="صورة الطالب"
            >

            <h2>
                <?php echo $student['name']; ?>
            </h2>

            <?php if ($student['status'] == 1) { ?>

                <p class="success">ناجح</p>

            <?php } else { ?>

                <p class="failed">راسب</p>

            <?php } ?>

        </div>

    <?php } ?>

</div>

    </div>

</body>
</html>