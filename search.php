<?php
require 'db.php';
$s = isset($_GET['search']) ? $_GET['search'] : '';
$stmt = $pdo->prepare("SELECT * FROM `ادارة بيانات الطلاب` WHERE name LIKE ?");
$stmt->execute(['%' . $s . '%']);
?>
<!DOCTYPE html>
<html dir="rtl"><head><style>
    body { background: #0f0f1a; color: #fff; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; border: 1px solid #444; }
    th, td { padding: 12px; border: 1px solid #444; text-align: center; }
</style></head>
<body>
    <h1>البحث</h1>
    <form method="GET"><input type="text" name="search" value="<?= $s ?>"> <button>بحث</button></form>
    <table>
        <tr><th>الاسم</th><th>التخصص</th></tr>
        <?php while ($row = $stmt->fetch()): ?>
        <tr><td><?= $row['name'] ?></td><td><?= $row['major'] ?></td></tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php">العودة</a>
</body></html>