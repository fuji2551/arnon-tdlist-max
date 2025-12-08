<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>ข้อที่1. เชียนเว็บ phpที่แสดงผลชื่อจริง นามสกุล ชั้น สาขาวิชา และอายุ</h3>
    <?php
    $name = "อานนท์ ทองผา";
    $class = "ปวช.2";
    $branch = "สารสนเทศ" ;
    $age = "17" ;
    echo "สวัสดีคับ! ผมชื่อ $name อยู่ระดับชั้น $class <br>
    สาขาวิชา $branch และมีอายุ $age";
    ?>
    <h3>ข้อที่2. เว็บคำนวณส่วนลด ของราคา 1500 บาท ลด 15% จะเป็นราราคากี่บาท</h3>
    <?php
    $p = 1500;
    $d = 0.15;
    $dp = $p * $d;
    $tt = $p - $dp;
    echo "ราคาสินค้า: $p บาท <br>
    ส่วนลด: $dp บาท   <br>
    ราคาสุทธิ: $tt บาท ";

    ?>    

    
</body>
</html>