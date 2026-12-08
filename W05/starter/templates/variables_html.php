<?php
declare(strict_types=1);
$productName = '';
$price = 0.0;
$stock = 0;
$isAvailable = false;
$totalValue = 0.0;
// TODO W14: แทนที่ค่าตั้งต้นด้วยโค้ดที่เขียนใน W11
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables and Data Types</title>
</head>
<body>
    <h1>ข้อมูลสินค้า</h1>
    <p>ชื่อ: <?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?></p>
    <p>ราคา: <?= number_format($price, 2) ?> บาท</p>
    <p>คงเหลือ: <?= $stock ?> ชิ้น</p>
    <p>มูลค่าในคลัง: <?= number_format($totalValue, 2) ?> บาท</p>
    <p>มีสินค้า: <?= $isAvailable ? 'ใช่' : 'ไม่ใช่' ?></p>
</body>
</html>
