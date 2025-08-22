<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShowArrayFor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    $number = [10,20,30,40,10,20,30,40,30,30];
    $fruit = array("มะละกอ","ส้ม" , "กล้วย", "มังคุด" ,"ลำใย" ,"องุ่น" , "มะม่วง", );
   // print_r($number); echo "<br>";
    //print ($number[0]."<br>");
        for ($i = 0; $i < 3; $i++){
            print($number[$i]."<br>");
        }
echo "<hr>";
        for ($i = 2; $i < 6; $i++){
            print($number[$i]."<br>");
        }
echo "<hr>";
        for ($i = 0; $i < 9; $i++){
            print("ตำแหน่งที่ = $i"."มีค่าเท่ากับ". $number[$i]."<br>");
        }
echo "<hr>";
       $totalArr = count($fruit);
       print("จำนวนของอาร์เรย์ fruit มีทั้งหมด = $totalArr <br>");
       for ($i = 0; $i < $totalArr; $i++){
            print("ตำแหน่งที่ = $i". "  ค่าในArray = " . $fruit[$i] . "<br>");
       }

    ?>
    
    
</body>
</html>