<?php
declare(strict_types=1);

$pageTitle = 'ระบบจัดการสินค้า';
$products = [
    ['id' => 1, 'name' => 'คีย์บอร์ด', 'price' => 650.00, 'stock' => 8],
    ['id' => 2, 'name' => 'เมาส์', 'price' => 290.00, 'stock' => 0],
    ['id' => 3, 'name' => 'จอภาพ', 'price' => 4200.00, 'stock' => 4],
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Starter Code: ข้อมูลสินค้าอยู่ใน PHP Array ยังไม่เชื่อมฐานข้อมูล</p>
        <section class="card">
            <h2>ข้อมูลเริ่มต้น</h2>
            <p>จำนวนตัวอย่าง: <?= count($products) ?> รายการ</p>
            <p>ทำตามเอกสาร Workshop เพื่อสร้างตารางและสรุปสินค้า</p>
        </section>
    </main>
</body>
</html>
