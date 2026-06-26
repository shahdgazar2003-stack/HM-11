<?php
require 'db.php';
$stmt = $pdo->prepare("DELETE FROM `ادارة بيانات الطلاب` WHERE id = ?");
$stmt->execute([$_GET['id']]);
header("Location: index.php");