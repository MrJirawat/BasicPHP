<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>showwassoArray</title>
</head>
<body>
        <?php

        $colors = array("red"=> "สีแดง", "green" => "สีเขียว", 
        "blue" => "สีน้ำเงิน", "yellow" => "สีเหลือง");
        $animals = ["cat" => "แมว", "dog" => "สุนัข", "bird" =>
         "นก", "fish" => "ปลา"];
        
        //เพื่อแสดงคีย์(key)และค่า(value)ในอาร์เรย์แบบ associative ต้องใช้ each() หรือ foreach()
        foreach ($animals as $Mainname => $name) {
            echo "คีย์: $Mainname, ค่า: $name <br>";
        }
        ?>    


</body>
</html>