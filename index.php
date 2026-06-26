<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM `ادارة بيانات الطلاب`");
?>
<!DOCTYPE html>
<html dir="rtl"><head><style>
    body { background: #0f0f1a; color: #e0e0e0; font-family: sans-serif; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; border: 1px solid #444; }
    th, td { padding: 12px; border: 1px solid #444; text-align: center; }
    a { color: #ce93d8; text-decoration: none; }
</style></head>
<body>
    <h1>نظام إدارة الطلاب</h1>
    <a href="search.php">البحث عن طالب</a>
    <table>
        <tr><th>الرقم</th><th>الاسم</th><th>البريد الإلكتروني</th><th>التخصص</th><th>العمليات</th></tr>
        <?php while ($row = $stmt->fetch()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['major'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">تعديل</a> | 
                <a href="delete.php?id=<?= $row['id'] ?>" style="color:#f44336">حذف</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body></html>