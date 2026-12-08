# Workshop V2 — พื้นฐาน PHP

URL ฐาน `http://localhost/IT25305_W05_materials/starter/` ตามด้วยชื่อไฟล์ที่ระบุ บันทึก Ctrl+S แล้ว Refresh ทุกครั้ง

สำรองไฟล์ก่อนแทนที่ หากทำไม่ทัน ขอ Checkpoint จากผู้สอน

## W01 — เตรียมสภาพแวดล้อมการพัฒนา

XAMPP Control Panel + VS Code + Browser

### ทำตามขั้นตอน

- เปิด XAMPP Control Panel
- กด Start ที่ Apache
- เปิด Browser: http://localhost/
- เปิด VS Code

### สถานะที่ต้องตรวจ

| Module | Port | Status |
| --- | --- | --- |
| Apache | 80, 443 | Running |
| MySQL | — | ไม่ต้องเปิด |

พอร์ตเป็นค่าตัวอย่าง หากเปลี่ยนพอร์ตให้ใช้ URL ตามจริง

**ตรวจผล:** เปิด localhost ได้โดยไม่พบ Connection Error

## W02 — ตรวจสอบ Web Server

เปิด Browser แล้วพิมพ์ http://localhost/

### เมื่อ Apache ทำงาน

- เปิดหน้า localhost ได้
- ใช้ HTTP ไม่ใช่ file:///
- ไม่ต้องเปิด MySQL

### เมื่อเปิดไม่ได้

- ตรวจสถานะ Running ใน XAMPP
- อ่าน Error Log ของ Apache
- ตรวจพอร์ตที่ใช้งานจริง

หากพอร์ตชน ให้แจ้งผู้สอนก่อนปรับการตั้งค่า

**ตรวจผล:** หาก Apache ใช้พอร์ต 8080 ให้เปิด http://localhost:8080/

## W03 — เตรียม Starter Code

แตก IT25305_W05_Student_V2.zip ลง C:\xampp\htdocs

### ทำตามขั้นตอน

- แตก ZIP ให้ได้โฟลเดอร์ IT25305_W05_materials
- VS Code → File → Open Folder
- เลือกโฟลเดอร์โปรเจกต์

### ตำแหน่งที่ถูกต้อง

```php
C:\xampp\htdocs\
  IT25305_W05_materials\
    starter\index.php
    README.md
    WORKSHOP.md
```

ตรวจว่าโฟลเดอร์ไม่ซ้อนกัน

**ตรวจผล:** สำรองงานเดิมก่อนคัดลอกชุดใหม่

## W04 — สำรวจโครงสร้างโปรเจกต์

เปิด Explorer ใน VS Code

### ไฟล์ PHP

| ไฟล์ | หน้าที่ |
| --- | --- |
| hello.php | เริ่มต้น PHP |
| variables.php | ตัวแปรและคำนวณ |
| conditions.php | เงื่อนไข |
| arrays.php / loops.php | ข้อมูลและวนซ้ำ |
| products.php | ตารางสินค้า |
| functions.php / index.php | ฟังก์ชันและระบบหลัก |

### ไฟล์ที่เตรียมไว้

```php
starter/
  assets/style.css
  templates/variables_html.php
```

CSS จัดรูปแบบหน้าเว็บ

Template เตรียม HTML สำหรับแสดงข้อมูลสินค้า

**ตรวจผล:** แก้ไฟล์ใน starter เท่านั้น; ไม่ต้องเขียน CSS ใหม่

## W05 — ทดสอบ Starter Code

FILE: starter/index.php

### ทำตามขั้นตอน

บันทึกไฟล์ แล้วเปิด URL ต่อไปนี้

```php
http://localhost/IT25305_W05_materials/starter/index.php
```

ถ้าพบ 404 ให้ตรวจชื่อโฟลเดอร์และชื่อไฟล์

### ผลลัพธ์ที่คาดหวัง

ระบบจัดการสินค้า

ข้อมูลเริ่มต้น: จำนวนตัวอย่าง 3 รายการ

ข้อมูลอยู่ใน PHP Array ยังไม่เชื่อมฐานข้อมูล

**ตรวจผล:** Starter มีข้อมูล 3 รายการ แต่ยังไม่มีตารางหรือผลรวม

## W06 — สร้างโปรแกรม PHP แรก

FILE: starter/hello.php

### แทนที่โค้ดทั้งหมด

```php
<?php
$message = 'Hello PHP';
echo $message;
```

### ทดสอบ

- เปิด hello.php ใน VS Code
- Ctrl + S เพื่อบันทึก
- เปิด URL ด้านล่าง

```php
http://localhost/IT25305_W05_materials/starter/hello.php
```

**ตรวจผล:** ผลลัพธ์: Hello PHP; ทดลองเปลี่ยนข้อความแล้ว Refresh

## W07 — เขียน PHP ร่วมกับ HTML

FILE: starter/hello.php | แทนที่ทั้งไฟล์: เขียนส่วน 1 ต่อด้วยส่วน 2

### ส่วนที่ 1: PHP และ head

```php
<?php
$message = 'สวัสดีจาก PHP';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>PHP Hello</title>
</head>
```

### ส่วนที่ 2: body และผลลัพธ์

```php
<body>
    <h1><?= htmlspecialchars(
        $message, ENT_QUOTES, 'UTF-8'
    ) ?></h1>
</body>
</html>
```

ผลใน Browser: สวัสดีจาก PHP

```php
<h1>สวัสดีจาก PHP</h1>
```

**ตรวจผล:** ต่อโค้ดทั้งสองส่วนในไฟล์เดียว บันทึกแล้ว Refresh: สวัสดีจาก PHP

## W08 — ตรวจสอบ PHP Source และ HTML Response

FILE: starter/hello.php | เปิด Browser แล้วกด Ctrl + U

### VS Code: ส่วนที่ประมวลผล

```php
<?= htmlspecialchars(
    $message, ENT_QUOTES, 'UTF-8'
) ?>
```

PHP ทำงานก่อนส่งผลกลับ

### Browser: เนื้อหาที่ได้รับ

```php
<h1>สวัสดีจาก PHP</h1>
```

- ตรวจข้อความภาษาไทย
- หากข้อความผิดให้บันทึก UTF-8
- หากไม่เห็นผลใหม่ให้ Refresh

**ตรวจผล:** CP01: เปิด localhost และ hello.php ได้; View Source ไม่พบคำสั่ง PHP ต้นฉบับ

## W09 — กำหนดตัวแปรข้อมูลสินค้า

FILE: starter/variables.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
declare(strict_types=1);
$productName = 'คีย์บอร์ด';
$price = 650.00;
$stock = 8;
$isAvailable = $stock > 0;
```

### ค่าที่กำหนด

| ตัวแปร | ค่า |
| --- | --- |
| $productName | คีย์บอร์ด |
| $price | 650.00 |
| $stock | 8 |
| $isAvailable | true |

Boolean ได้จากนิพจน์ $stock > 0

**ตรวจผล:** ยังไม่มี echo จึงยังไม่แสดงข้อมูล

## W10 — ตรวจสอบชนิดข้อมูลด้วย var_dump()

FILE: starter/variables.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
declare(strict_types=1);
$productName = 'คีย์บอร์ด';
$price = 650.00;
$stock = 8;
$isAvailable = $stock > 0;
echo '<pre>';
var_dump($productName);
var_dump($price);
var_dump($stock);
var_dump($isAvailable);
echo '</pre>';
```

### ผลที่คาดหวัง

| ตัวแปร | ค่า | ชนิด |
| --- | --- | --- |
| $productName | คีย์บอร์ด | string |
| $price | 650.00 | float |
| $stock | 8 | int |
| $isAvailable | true | bool |

var_dump() อาจแสดง float(650) แม้เขียน 650.00

**ตรวจผล:** เปิด variables.php ผ่าน localhost; สังเกต string, float, int, bool

## W11 — คำนวณมูลค่าสินค้า

FILE: starter/variables.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
declare(strict_types=1);
$productName = 'คีย์บอร์ด';
$price = 650.00;
$stock = 8;
$isAvailable = $stock > 0;
$totalValue = $price * $stock;
echo number_format($totalValue, 2);
```

### คำนวณและทดสอบ

ราคา 650.00 บาท × จำนวน 8 ชิ้น

มูลค่าคงคลัง = 5,200.00 บาท

บันทึกแล้ว Refresh variables.php

**ตรวจผล:** ผลลัพธ์: 5,200.00

## W12 — ทดสอบการคำนวณหลายกรณี

FILE: starter/variables.php | เปลี่ยนเฉพาะ $price และ $stock

### ขั้นตอนทดสอบ

```php
$price = 700.00;
$stock = 3;
```

- แก้สองบรรทัดในส่วนกำหนดค่า
- Ctrl + S แล้ว Refresh
- คำนวณและเทียบผล

### ผลที่คาดหวัง

| ราคา | จำนวน | มูลค่า |
| --- | --- | --- |
| 650 | 8 | 5,200.00 |
| 700 | 3 | 2,100.00 |
| 290 | 0 | 0.00 |

ใช้ข้อมูลไม่ติดลบ

**ตรวจผล:** คืนราคา 650.00 และ stock 8 ก่อนทำ W13

## W13 — เตรียม HTML Template

คัดลอก starter/templates/variables_html.php ทับ starter/variables.php

### ขั้นตอน

- คัดลอกไฟล์ Template
- นำมาวางใน starter และเปลี่ยนชื่อเป็น variables.php
- ยืนยันการแทนที่หลังสำรองไฟล์เดิม

### ส่วน PHP ที่เตรียมไว้

```php
<?php
declare(strict_types=1);
$productName = '';
$price = 0.0;
$stock = 0;
$isAvailable = false;
$totalValue = 0.0;
// TODO W14: แทนที่ค่าตั้งต้นด้วยโค้ดที่เขียนใน W11
?>
```

คง HTML ด้านล่างทั้งหมด

**ตรวจผล:** ยังเป็นค่าเริ่มต้น 0; จะเปลี่ยนข้อมูลใน W14

## W14 — แสดงผลข้อมูลสินค้าบนหน้าเว็บ

FILE: starter/variables.php | แทนที่ค่าตั้งต้นใน Template จาก W13

### ขั้นตอนลดเวลาพิมพ์ HTML

- คัดลอก templates/variables_html.php ทับ variables.php
- แทนที่ค่าตั้งต้นใน PHP ด้วยโค้ดด้านล่าง

```php
$productName = 'คีย์บอร์ด';
$price = 650.00;
$stock = 8;
$isAvailable = $stock > 0;
$totalValue = $price * $stock;
```

### ผลใน Browser

ข้อมูลสินค้า: คีย์บอร์ด

ราคา 650.00 บาท | คงเหลือ 8 ชิ้น

มูลค่าคงคลัง 5,200.00 บาท | มีสินค้า: ใช่

โค้ด HTML เต็มมีใน starter/templates/variables_html.php

**ตรวจผล:** เปลี่ยนราคา 700.00 และ stock 3 → 2,100.00 บาท

## W15 — กำหนดกฎสถานะสินค้า

เตรียมเงื่อนไขก่อนเขียน conditions.php

### Business Rule

| Stock | สถานะ |
| --- | --- |
| 0 | สินค้าหมด |
| 1–4 | สินค้าใกล้หมด |
| ตั้งแต่ 5 | พร้อมจำหน่าย |

### ลำดับการตรวจ

- ตรวจ $stock === 0
- ถ้าไม่จริง ตรวจ $stock < 5
- ถ้าไม่จริง ใช้ else

สมมติ stock เป็นจำนวนเต็มไม่ติดลบ

**ตรวจผล:** ตรวจ 0 ก่อนตรวจ < 5 เพื่อไม่ให้สินค้าหมดถูกจัดเป็นใกล้หมด

## W16 — เขียนเงื่อนไขตรวจสอบสถานะสินค้า

FILE: starter/conditions.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
declare(strict_types=1);
$stock = 8;
if ($stock === 0) {
    $status = 'สินค้าหมด';
} elseif ($stock < 5) {
    $status = 'สินค้าใกล้หมด';
} else {
    $status = 'พร้อมจำหน่าย';
}
echo $status;
```

### กฎทางธุรกิจ

| stock | สถานะ |
| --- | --- |
| 0 | สินค้าหมด |
| 1–4 | สินค้าใกล้หมด |
| 5 ขึ้นไป | พร้อมจำหน่าย |

เปิด conditions.php: พร้อมจำหน่าย

**ตรวจผล:** สมมติ stock เป็นจำนวนเต็มไม่ติดลบ

## W17 — ทดสอบเงื่อนไขหลายกรณี

FILE: starter/conditions.php | เปลี่ยน $stock ทีละค่า

### ทำตามขั้นตอน

- แก้ $stock ทีละค่า
- บันทึก Ctrl + S แล้ว Refresh
- เปรียบเทียบผลกับตาราง

ทดสอบขอบเขต 4 และ 5

### ค่าทดสอบ

| stock | ผลที่คาดหวัง |
| --- | --- |
| 0 | สินค้าหมด |
| 1 | สินค้าใกล้หมด |
| 3 | สินค้าใกล้หมด |
| 4 | สินค้าใกล้หมด |
| 5 | พร้อมจำหน่าย |
| 8 | พร้อมจำหน่าย |

**ตรวจผล:** CP02: คำนวณและแสดงข้อมูลถูกต้อง; สถานะผ่านทุกกรณี

## W18 — สร้าง Indexed Array

FILE: starter/arrays.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
$productNames = [
    'คีย์บอร์ด',
    'เมาส์',
    'จอภาพ'
];
echo count($productNames);
```

### ข้อมูลใน Array

| Index | Value |
| --- | --- |
| 0 | คีย์บอร์ด |
| 1 | เมาส์ |
| 2 | จอภาพ |

count() คืนจำนวนสมาชิก ไม่ใช่ Index สุดท้าย

**ตรวจผล:** เปิด arrays.php: จำนวนสมาชิก 3

## W19 — เข้าถึงสมาชิกด้วย Index

FILE: starter/arrays.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
$productNames = ['คีย์บอร์ด', 'เมาส์', 'จอภาพ'];
echo $productNames[0];
echo '<br>';
echo $productNames[1];
echo '<br>';
echo count($productNames);
```

### ผลใน Browser

คีย์บอร์ด

เมาส์

3 (จำนวนสมาชิก)

**ตรวจผล:** ลองเปลี่ยน Index จาก 0 เป็น 2

## W20 — สร้าง Associative Array

FILE: starter/arrays.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
$product = [
    'id' => 1, 'name' => 'คีย์บอร์ด',
    'price' => 650.00, 'stock' => 8
];
echo $product['name'];
echo '<br>';
echo number_format($product['price'], 2);
echo '<br>';
echo $product['stock'];
```

### ผลใน Browser

คีย์บอร์ด

650.00

8

**ตรวจผล:** เข้าถึงข้อมูลด้วย Key เช่น name, price และ stock

## W21 — สำรวจ Nested Array

FILE: starter/products.php | มี Array และ HTML พร้อมแล้ว

### ข้อมูลใน Starter

```php
$products = [
    ['id' => 1, 'name' => 'คีย์บอร์ด', 'price' => 650.00, 'stock' => 8],
    ['id' => 2, 'name' => 'เมาส์', 'price' => 290.00, 'stock' => 0],
    ['id' => 3, 'name' => 'จอภาพ', 'price' => 4200.00, 'stock' => 4],
];
```

### ทำตามขั้นตอน

- เปิด products.php และอ่านข้อมูล Array
- เพิ่มคำสั่งก่อน Closing Tag ?>
- บันทึกและเปิด products.php

```php
echo count($products);
```

ผลลัพธ์: 3

**ตรวจผล:** เปิด products.php: แสดงจำนวนสมาชิก 3; ตารางยังไม่มีข้อมูล

## W22 — เขียน for Loop

FILE: starter/loops.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
$productNames = ['คีย์บอร์ด', 'เมาส์', 'จอภาพ'];
echo '<h2>For Loop</h2>';
for ($i = 0; $i < count($productNames); $i++) {
    echo '<p>' . $productNames[$i] . '</p>';
}
```

### ติดตามตัวนับ

| $i | ชื่อสินค้า |
| --- | --- |
| 0 | คีย์บอร์ด |
| 1 | เมาส์ |
| 2 | จอภาพ |

เมื่อ $i = 3 เงื่อนไขเป็นเท็จ

**ตรวจผล:** เปิด loops.php: For Loop และชื่อสินค้า 3 รายการ

## W23 — เขียน while Loop

FILE: starter/loops.php | เพิ่มต่อท้าย W22 ภายใน PHP เดิม

### โค้ดที่เพิ่มทั้งหมด

```php
echo '<h2>While Loop</h2>';
$i = 0;
while ($i < count($productNames)) {
    echo '<p>' . $productNames[$i] . '</p>';
    $i++;
}
```

### ตรวจการทำงาน

- กำหนด $i = 0 ใหม่ก่อน while
- ตรวจเงื่อนไขก่อนเข้าลูป
- เพิ่ม $i++ ทุกรอบ

หากลืม $i++ อาจเกิด Infinite Loop

**ตรวจผล:** บันทึกและ Refresh: เพิ่มหัวข้อ While Loop พร้อมชื่อสินค้า 3 รายการ

## W24 — เขียน foreach Loop

FILE: starter/loops.php | เพิ่มต่อท้าย W23 ภายใน PHP เดิม

### โค้ดที่เพิ่มทั้งหมด

```php
echo '<h2>Foreach Loop</h2>';
foreach ($productNames as $productName) {
    echo '<p>' . $productName . '</p>';
}
```

### ผลลัพธ์

คีย์บอร์ด

เมาส์

จอภาพ

foreach เข้าถึงสมาชิกโดยไม่ใช้ตัวนับเอง

**ตรวจผล:** บันทึกและ Refresh: เพิ่มหัวข้อ Foreach Loop

## W25 — เปรียบเทียบผลลัพธ์ทั้งสามลูป

FILE: starter/loops.php | เปิดหน้าเว็บและตรวจผล

### ผลที่คาดหวัง

| For Loop | While Loop | Foreach Loop |
| --- | --- | --- |
| คีย์บอร์ด | คีย์บอร์ด | คีย์บอร์ด |
| เมาส์ | เมาส์ | เมาส์ |
| จอภาพ | จอภาพ | จอภาพ |

### ตรวจสอบความแตกต่าง

- for จัดการตัวนับในหัวลูป
- while ต้องปรับตัวนับในกลุ่มคำสั่ง
- foreach เข้าถึงสมาชิกโดยตรง

ทั้งสามแบบใช้ข้อมูลต้นทางเดียวกัน

**ตรวจผล:** แต่ละหัวข้อมีชื่อสินค้า 3 รายการ รวม 9 บรรทัดข้อมูล

## W26 — สร้างตาราง HTML ด้วย foreach

FILE: starter/products.php | ลบ echo count($products); จาก W21

### แทนที่ TODO ภายใน tbody

```php
<?php foreach ($products as $product): ?>
<tr>
  <td><?= $product['id'] ?></td>
  <td><?= htmlspecialchars(
      $product['name'], ENT_QUOTES, 'UTF-8'
  ) ?></td>
  <td><?= number_format($product['price'], 2) ?></td>
  <td><?= $product['stock'] ?></td>
</tr>
<?php endforeach; ?>
```

### ตำแหน่งและผลลัพธ์

```php
<tbody>
    <!-- TODO W26 -->
</tbody>
```

Starter เตรียม HTML และ CSS แล้ว

เปิด products.php แล้วเห็นตาราง 3 แถว

**ตรวจผล:** หนึ่งสมาชิกต่อหนึ่งแถว ไม่ต้องเขียน tr ซ้ำ

## W27 — ทดสอบการเพิ่มข้อมูลสินค้า

FILE: starter/products.php | เพิ่มก่อน Closing Tag ?>

### เพิ่มสินค้า

```php
$products[] = [
    'id' => 4,
    'name' => 'หูฟัง',
    'price' => 990.00,
    'stock' => 5
];
```

บันทึกและ Refresh products.php

### ผลลัพธ์ 4 รายการ

| สินค้า | ราคา | คงเหลือ |
| --- | --- | --- |
| คีย์บอร์ด | 650.00 | 8 |
| เมาส์ | 290.00 | 0 |
| จอภาพ | 4,200.00 | 4 |
| หูฟัง | 990.00 | 5 |

ไม่ต้องเพิ่ม tr ด้วยตนเอง

**ตรวจผล:** เพิ่มหูฟังแล้วตารางมี 4 แถว; ไม่ต้องเพิ่ม tr

## W28 — ตรวจสอบผลและแก้ปัญหา

FILE: starter/products.php | ตรวจ Array และตาราง

### หากผลไม่ถูกต้อง

| ปัญหา | ตรวจสอบ |
| --- | --- |
| Undefined Array Key | ชื่อ Key / Index |
| ตารางไม่มีแถว | foreach ใน tbody |
| จำนวนแถวผิด | จำนวนสมาชิกใน Array |

### ทดสอบก่อนจบ

- ตรวจตารางมี 4 รายการหลัง W27
- คืนข้อมูลเดิม 3 รายการใน products.php
- บันทึกและ Refresh อีกครั้ง

ถ้าทำไม่ทัน ขอ CP03 จากผู้สอน

**ตรวจผล:** CP03: เข้าใจ Index, Key และ Loop; เพิ่มสมาชิกแล้วตารางเพิ่มแถวเอง

## W29 — สร้างฟังก์ชันคำนวณมูลค่า

FILE: starter/functions.php | แทนที่โค้ดทั้งหมด

### โค้ดเต็ม

```php
<?php
declare(strict_types=1);
function calculateInventoryValue(float $price, int $stock): float
{
    return $price * $stock;
}
```

### หน้าที่ของฟังก์ชัน

- รับราคา float และจำนวน int
- คำนวณราคา × จำนวน
- คืนผลเป็น float ด้วย return

จะเรียกใช้ใน W30

**ตรวจผล:** ยังไม่เรียกฟังก์ชัน จึงยังไม่แสดงผล

## W30 — เรียกใช้และตรวจ Return Value

FILE: starter/functions.php | เพิ่มต่อท้าย W29

### โค้ดที่เพิ่มทั้งหมด

```php
$price = 4200.00;
$stock = 4;
$value = calculateInventoryValue($price, $stock);
echo number_format($value, 2);
```

### ลำดับการทำงาน

Arguments: 4200.00 และ 4

Return Value: 16800.0

number_format() จัดรูปแบบเป็น 16,800.00

**ตรวจผล:** เปิด functions.php: 16,800.00

## W31 — สร้างฟังก์ชันตรวจสอบสถานะสินค้า

FILE: starter/functions.php | เพิ่มฟังก์ชันก่อน $price และเพิ่ม echo ท้ายไฟล์

### เพิ่มฟังก์ชัน

```php
function getStockStatus(int $stock): string
{
    if ($stock === 0) {
        return 'สินค้าหมด';
    }
    if ($stock < 5) {
        return 'สินค้าใกล้หมด';
    }
    return 'พร้อมจำหน่าย';
}
```

### เพิ่มท้ายโปรแกรม

```php
echo '<p>';
echo getStockStatus($stock);
echo '</p>';
```

return ทำให้การทำงานของฟังก์ชันสิ้นสุดลง

**ตรวจผล:** ผลเพิ่มเติม: สินค้าใกล้หมด

## W32 — ทดสอบการนำฟังก์ชันกลับมาใช้ซ้ำ

FILE: starter/functions.php | เปลี่ยนราคาและจำนวนคงเหลือ

### กรณีทดสอบ

| ราคา | stock | มูลค่า | สถานะ |
| --- | --- | --- | --- |
| 650 | 8 | 5,200 | พร้อมจำหน่าย |
| 290 | 0 | 0 | สินค้าหมด |
| 4200 | 4 | 16,800 | สินค้าใกล้หมด |
| 1000 | 2 | 2,000 | สินค้าใกล้หมด |

### วิธีทดสอบ

- แก้ราคาและ stock ทีละกรณี
- บันทึกและ Refresh functions.php
- เปรียบเทียบผลกับตาราง

**ตรวจผล:** CP04: ส่ง Arguments และตรวจ Return Value ทั้งสองฟังก์ชัน

## W33 — เตรียมไฟล์หลักของระบบจัดการสินค้า

FILE: starter/index.php | สำรวจ Data และ Presentation

### ส่วนที่มีอยู่แล้ว

```php
$products = [
    ['id' => 1, 'name' => 'คีย์บอร์ด', 'price' => 650.00, 'stock' => 8],
    ['id' => 2, 'name' => 'เมาส์', 'price' => 290.00, 'stock' => 0],
    ['id' => 3, 'name' => 'จอภาพ', 'price' => 4200.00, 'stock' => 4],
];
```

มี $pageTitle และ HTML/CSS พร้อมแล้ว

### สิ่งที่จะเพิ่ม

- Functions: คำนวณมูลค่าและสถานะ
- Processing: วนซ้ำคำนวณผลรวม
- Presentation: สร้างข้อมูลสรุปและตาราง

**ตรวจผล:** คงข้อมูลเริ่มต้น 3 รายการ; ไม่คัดลอกหูฟังจาก products.php

## W34 — เพิ่มฟังก์ชันในไฟล์หลัก

FILE: starter/index.php | วางหลัง declare(strict_types=1);

### ฟังก์ชันคำนวณ

```php
function calculateInventoryValue(float $price, int $stock): float
{
    return $price * $stock;
}
```

### ฟังก์ชันสถานะ

```php
function getStockStatus(int $stock): string
{
    if ($stock === 0) {
        return 'สินค้าหมด';
    }
    if ($stock < 5) {
        return 'สินค้าใกล้หมด';
    }
    return 'พร้อมจำหน่าย';
}
```

**ตรวจผล:** คัดลอกเฉพาะสองฟังก์ชัน ไม่คัดลอกคำสั่งเรียกใช้หรือ echo

## W35 — เพิ่มฟังก์ชันและคำนวณข้อมูลสรุป

FILE: starter/index.php | เพิ่มหลัง $products และก่อน ?>

### Processing

```php
$totalValue = 0.0;
$availableCount = 0;
foreach ($products as $product) {
    $totalValue += calculateInventoryValue(
        $product['price'], $product['stock']
    );
    if ($product['stock'] > 0) {
        $availableCount++;
    }
}
```

### ผลสะสมแต่ละรอบ

| รอบ | มูลค่า | สะสม | มีสินค้า |
| --- | --- | --- | --- |
| 0 | — | 0 | 0 |
| 1 | 5,200 | 5,200 | 1 |
| 2 | 0 | 5,200 | 1 |
| 3 | 16,800 | 22,000 | 2 |

totalValue = ตัวสะสม; availableCount = ตัวนับ

**ตรวจผล:** บันทึกและตรวจ Syntax; ผลรวมยังไม่แสดงจนกว่าจะทำ W36

## W36 — สร้างส่วนแสดงข้อมูลสรุป

FILE: starter/index.php | แทนที่ section.card เดิม ด้วยส่วน 1 ต่อส่วน 2

### ส่วนที่ 1: เริ่ม section และจำนวน

```php
<section class="summary">
  <div class="card">
    <strong>รายการทั้งหมด</strong>
    <p><?= count($products) ?> รายการ</p>
  </div>
  <div class="card">
    <strong>รายการที่มีสินค้า</strong>
    <p><?= $availableCount ?> รายการ</p>
  </div>
```

### ส่วนที่ 2: มูลค่าคงคลังและปิด section

```php
<div class="card">
    <strong>มูลค่าสินค้าคงคลัง</strong>
    <p><?= number_format($totalValue, 2) ?> บาท</p>
  </div>
</section>
```

บันทึกและ Refresh index.php

**ตรวจผล:** ผล: รายการทั้งหมด 3 | มีสินค้า 2 (ชนิดสินค้าที่ stock > 0) | มูลค่า 22,000.00 บาท

## W37 — เพิ่มตารางรายการสินค้า

FILE: starter/index.php | เพิ่มหลัง </section> ของ Summary

### คัดลอกตารางจาก products.php

- เปิด products.php ที่ทำเสร็จใน W26
- เลือกตั้งแต่ <table> ถึง </table> รวมทั้งสอง Tag
- คัดลอกไปวางหลังส่วน summary

### ตำแหน่งและโครงสร้าง

```php
<section class="card">
  <h2>รายการสินค้า</h2>
  <!-- วาง table ที่คัดลอกตรงนี้ -->
</section>
```

ไม่ต้องคัดลอกส่วน PHP Array หรือ head

**ตรวจผล:** เปิด index.php: มีข้อมูลสรุปและตาราง 3 แถว ยังไม่มีสถานะ

## W38 — เพิ่มตารางและสถานะสินค้า

FILE: starter/index.php | เพิ่ม <th>สถานะ</th> และแทนที่ tbody จาก W37

### ส่วนที่ 1: เงื่อนไขสถานะและสี

```php
<?php foreach ($products as $product): ?>
<?php
$stock = $product['stock'];
$status = getStockStatus($stock);
if ($stock === 0) {
    $statusClass = 'out';
} elseif ($stock < 5) {
    $statusClass = 'low';
} else {
    $statusClass = 'available';
}
?>
```

### ส่วนที่ 2: แสดงแถวสินค้า

```php
<tr>
    <td><?= $product['id'] ?></td>
    <td><?= htmlspecialchars(
        $product['name'], ENT_QUOTES, 'UTF-8'
    ) ?></td>
    <td><?= number_format($product['price'], 2) ?></td>
    <td><?= $stock ?></td>
    <td><span class="badge <?= $statusClass ?>">
        <?= htmlspecialchars($status,
            ENT_QUOTES, 'UTF-8') ?>
    </span></td>
</tr>
<?php endforeach; ?>
```

**ตรวจผล:** ต่อโค้ดส่วน 1 และ 2 ใน tbody; CSS มี class out, low, available แล้ว

## W39 — ทดสอบระบบหลายกรณี

FILE: starter/index.php | ทดสอบทีละกรณีจากข้อมูลตั้งต้น

### กรณีทดสอบ

| กรณี | ทั้งหมด | มีสินค้า | มูลค่า |
| --- | --- | --- | --- |
| เริ่มต้น | 3 | 2 | 22,000 |
| เพิ่มหูฟัง | 4 | 3 | 26,950 |
| เมาส์ 2 ชิ้น | 3 | 3 | 22,580 |
| Stock ทุกตัว = 0 | 3 | 0 | 0 |
| Array ว่าง | 0 | 0 | 0 |

### วิธีแก้ข้อมูล

```php
$products[] = [
 'id' => 4, 'name' => 'หูฟัง',
 'price' => 990.00, 'stock' => 5
];
```

เพิ่มหลัง Array ก่อนคำนวณ; กรณีอื่นแก้ stock หรือใช้ $products = [];

เริ่มจากข้อมูลเดิมทุกกรณี

**ตรวจผล:** คืนข้อมูลตั้งต้นก่อน W40; ผลต้องตรงกับทุกแถว

## W40 — ตรวจสอบระบบขั้นสุดท้าย

FILE: starter/index.php | คืนข้อมูลเริ่มต้น 3 รายการ

### ผลที่คาดหวัง

| กรณี | รายการ | มีสินค้า | มูลค่า |
| --- | --- | --- | --- |
| เริ่มต้น | 3 | 2 | 22,000.00 |
| เพิ่มหูฟัง | 4 | 3 | 26,950.00 |
| เมาส์ 2 ชิ้น | 3 | 3 | 22,580.00 |
| stock ทุกตัว 0 | 3 | 0 | 0.00 |
| Array ว่าง | 0 | 0 | 0.00 |

### ตรวจสอบก่อนจบ

- เปิด index.php ผ่าน Apache
- ตรวจผลแต่ละกรณีแล้วคืนข้อมูลเดิม
- ตรวจ Syntax ใน Terminal

```php
C:\xampp\php\php.exe -l
  starter\index.php
```

พิมพ์คำสั่งเป็นบรรทัดเดียว

**ตรวจผล:** CP05: ตรวจ Syntax, จำนวนสินค้า, มูลค่ารวม, สถานะ และตารางครบถ้วน