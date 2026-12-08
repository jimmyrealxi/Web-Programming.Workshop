<?php
declare(strict_types=1);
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
    <title>Arrays and Loops</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="container">
    <h1>รายการสินค้า</h1>
    <table>
        <thead><tr><th>รหัส</th><th>สินค้า</th><th>ราคา</th><th>คงเหลือ</th></tr></thead>
        <tbody>
            <!-- TODO W26: เพิ่ม foreach สร้างแถวสินค้า -->
        </tbody>
    </table>
</main>
</body>
</html>
