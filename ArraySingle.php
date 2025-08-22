<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <?php


    $numbers = Array(10,20,30,40,50,"Jirawat");
    

    echo $numbers[5] . "<br>";


    $numbers = Array(10,20,30,40,50); // อาร์เรย์ที่มี 5 ค่า 
    echo $numbers[4] . "<br>"; // แสดงค่าที่ 5 ของอาร์เรย์ (50) 0,1,2,3,4 ตำแหน่งของอาร์เรย์เริ่มที่ 0
    

    $names = Array("Jirawat", "wat", "nut", "book", "xi"); // อาร์เรย์ที่มี 5 ค่า
    print($names[0] . "<br>"); // แสดงค่าที่ 1 ของอาร์เรย์ (Jirawat) 0,1,2,3,4 ตำแหน่งของอาร์เรย์เริ่มที่ 0
    print_r($names); // แสดงค่าทั้งหมดของอาร์เรย์

    $total = $numbers[0] + $numbers[1] ."<br>";
    echo $total . "<br>"; 
    echo "The total of {$numbers[0]} and {$numbers[1]} is $total <br>";


    $n = [1,2,3,4,5,6,7,8,9,10];
    print_r($n);
    echo "<br>";


    
    ?>
</body>
</html>