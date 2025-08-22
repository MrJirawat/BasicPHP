<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title> PHP Type Checking</title>
    </head>
    <body>

        <h1> <center> ทดสอบการแสดงชนิดขอตัวแปร </center> </h1>
        <?php
            /*$greeting = "Hello,World!";
            $number = 42;
             echo "<p>ตัวแปร greeting มีค่าเท่ากับ: $greeting</p>";
             echo "<p>ตัวแปร greeting มีชนิด: ". gettype($greeting) ."</p>";

             echo "<p>ตัวแปร number มีค่าเท่ากับ: $number</p>";
             echo "<p>ตัวแปร number มีชนิด: ". gettype($number) ."</p>";

             $number2 = 42.5;
             echo "<p>ตัวแปร number มีค่าเท่ากับ: $number2</p>";
             echo "<p>ตัวแปร number มีชนิด: ". gettype($number2) ."</p>";
            */
             $numder = 42.5;
             echo "<p>ตัวแปร numder มีค่าเท่ากับ: $numder</p>";

             $numder2 = 5.6;
             $sum = $numder + $numder2;
             echo "<p>ตัวแปร sum มีค่าเท่ากับ: $sum</p>";
             echo "<p> เมื่อต้อการให้ตัวแปร sum มีชนิดเป็น integer เราสามารถใช้ฟังก์ชัน settype() ได้ดังนี้:" . settype( $sum,"integer")."</p>";
             echo "<p>ตัวแปร sum มีค่าเท่ากับ: $sum</p>";
             echo "<p>ตัวแปร sum มีชนิด: ". gettype($sum) ."</p>";
             settype($number, "integer");
             settype($number2, "integer");
              settype($sum, "integer");
             $sum = $number + $number2;
             echo "<p>ตัวแปร sum มีค่าเท่ากับ: $sum</p>";
             
             
        ?>

    </body>
</html>