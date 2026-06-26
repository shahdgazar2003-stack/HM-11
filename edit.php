<?php
require 'db.php';

// جلب بيانات الطالب بناءً على الـ ID المرسل في الرابط
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

// التحقق من إرسال النموذج (الضغط على زر الحفظ)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE students SET name = ?, email = ?, major = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$_POST['name'], $_POST['email'], $_POST['major'], $id]);
    header("Location: index.php"); // العودة للصفحة الرئيسية بعد الحفظ
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        /* أضيفي هنا نفس كود التنسيق (Dark Theme) الذي استخدمناه في index.php */
    </style>
</head>
<body>
    <h1>تعديل بيانات الطالب</h1>
    <form method="POST">
        <input type="text" name="name" value="<?= $student['name'] ?>" required>
        <input type="email" name="email" value="<?= $student['email'] ?>" required>
        <input type="text" name="major" value="<?= $student['major'] ?>" required>
        <button type="submit">حفظ التعديلات</button>
    </form>
</body>
</html>