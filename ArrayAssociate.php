<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArrayAssociate</title>
</head>
<body>
    
    <?php 

        //แนวคิดคือการจับคู่ของคีย์และค่าในอาร์เรย์
        //การใช้ assocative array จะช่วยให้เราสามารถเข้าถึงข้อมูลได้ง่ายขึ้น
        // key => value 
        $room = array("R01"=>"สมชาย", "R02" => "สมหญิง", "R03" =>"สมศรี", "R04" =>"สมปอง");
        echo $room["R01"] ."<br>"; // แสดงค่าของคีย์ R01  
        print_r($room); // แสดงค่าทั้งหมดของอาร์เรย์
        echo "<br>";

        $anmimals = array("cat"=>"แมว", "dog"=>"สุนัข", "bird"=>"นก", "fish"=>"ปลา");
        echo $anmimals["cat"] ."<br>"; // แสดงค่าของคีย์ cat
        print_r($anmimals); // แสดงค่าทั้งหมดของอาร์เรย์
        echo "<br>";

        echo $anmimals["fish"]."<br>";
        echo "<br>";
    
    ?>

</body>
</html>