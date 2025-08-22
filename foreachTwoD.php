<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>foreachTwoD</title>
</head>
<body>

<?php
    $products = array(
        array("keybourd","คีย์บอร์ด", 1500,"10%"),
        array("mouse","เมาส์", 900,"10%"),
        array("speaker","ลำโพง", 2500,"10%"),
        array("monitor","จอมอนิเตอร์", 5000,"10%"),
        array("mic","ไมค์", 3000,"10%"),
    );
    //โครงสร้างของ foreach
    //foreach (ตัวแปร as ค่าของตัวแปร) 

    foreach ($products as $row){
        print("En : " . $row[0] . "<br>");
        print("Th : " . $row[1] . "<br>");
        print("Price : " . $row[2] . "<br>");
        print("Discount : " . $row[3] . "<br>");
        print("<hr>");
    }

?>
    
</body>
</html>