<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    $name = "ประสิทธิ์  สะภา" ;
    $class =" ปวช.2" ;
    $branch ="สารสนเทศ" ;
    $age ="16" ;
    echo "<h1>1. ชื่อ-นามสกุล</h1><p>" ;
    echo "สวัสดี ฉันชื่อ นาย".$name. " อยู่ระดับชั้น". $class."<p>สาขา".$branch." และมีอายุ ".$age;
    echo "<h1>2. เว็บคำนวณส่วนลด</h1><p>" ;

    $price = 1500 ;
    $discount= 15; 
    $divide = 100 ;
    $Netprice = $price * $discount / $divide ;

    echo "<br>";
    echo "ราคาสินค้า".$price ."บาท <p>" ;
    echo "ส่วนลด:".$Netprice ."บาท <p>";
    echo "ราคาสุทธิ".$price -  $Netprice ."บาท <p>" ;
      
    ?>
    
    
</body>
</html>