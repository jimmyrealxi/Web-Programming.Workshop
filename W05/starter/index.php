<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างที่ใช้ภาษา PHP</p>
    <?php
        echo "<p>วันนี้วันที่ : " , date("d/m/Y"). "</p>";

        $productsName = "กาแฟเย็น";
        $productsprice = 50;

        echo "<p>ชื่อสินค้า : $productsName</p>";
        echo "<p>ราคาสินค้า : $productsprice บาท</p>";

        $name = 'fff';
        echo '$name';
        echo '<br>';
        echo "$name";
        echo '<br>';
        echo 'Product: ' . $name;
        echo "<p></p>";

        $value = 100;
        var_dump($value);
        echo '<br>';
        $value = 99.50;
        var_dump($value);
        echo '<br>';
        $value = 'PHP';
        var_dump($value);
        echo gettype("");
        echo "<p></p>";
        var_dump(5 == '5');
        echo "<p></p>";
        var_dump(5 === '5');
        $products = ['Keyboard', 'Mouse'];

        $products[] = 'Monitor';
        $products[1] = 'Wireless Mouse';

        echo '<pre>';
        print_r($products);
        echo '</pre>';

        showTitle("ยินดีต้อนรับ");
        showTitle("โปรโมชั่น");
        showTitle("สินค้าขายดีประจำเดือน");
        echo showTitle2("ข่าว");
        echo showTitle2("ติดต่อเรา");

        function showTitle(string $title)
        {
            echo "<h1>$title</h1>";
        }
        function showTitle2(string $title):string
        {
           return "<h1>$title</h1>";
        }
        echo "<hr>";
        echo "<p>อุณหภูมิในหน่วยเซลเซียส: 25°C</p>";
        echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: " . celciusToFahrenheit(25) . "°F</p>";
        echo "<hr>";
        echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: 77°F</p>";
        echo "<p>อุณหภูมิในหน่วยเซลเซียส: " . fahrenheitToCelcius(77) . "°C</p>";

        function celciusToFahrenheit(float $celsius):float {
            return ($celsius * 9/5) + 32;
        }
        function fahrenheitToCelcius(float $fahrenheit):float {
            return ($fahrenheit - 32) * 5/9;
        }

    ?>
</body>
</html>