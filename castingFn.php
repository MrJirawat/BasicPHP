<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Casting Function Example</title>
</head>
<body>
    <center><h1>การแปลงชนิดของข้อมูล</h1></center>
    <!--การแปลงชนิดข้อมูลโดนปกติ php สามารถแปลงข้องมูลได้อัตโนมัติ แต่ถ้าเราต้องการแปลงชนิดของข้อมูลด้วยตัวเอง เราสามารถใช้การแปลงชนิดของข้อมูลได้ดังนี้ -->
    <?php 

        $number1 = 10.0; 
        echo "<p>ตัวแปร \$number1 มีค่าเท่ากับ: $number1 ชนิดข้อมูล : ". gettype($number1)."</p><br>";
        $number1 = "5"; 
        echo "ตัวแปร \$number1 มีค่าเท่ากับ: $number1 ชนิดข้อมูล : ". gettype($number1)."<br>";
        $number1 = 5;
        $number2 = "5";
        $number2 = (integer) $number2;
        var_dump($number1 === $number2); 
        $number1 = 10.9;
        $number2 = 20.5;
        $sum = $number1 + $number2; 
        $sum = (int)$sum;
        echo "<br>sum = $sum <br>";

        //สิ่งที่ต้องระวังในการแปลงชนิดข้อมูล
        $number1 = (integer)10.9;
        $number2 = (integer)20.5;
        $sum = $number1 + $number2;
        echo "<br>sum = $sum <br>";
    ?>


</body>
</html>