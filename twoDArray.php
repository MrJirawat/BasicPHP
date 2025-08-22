<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>twoDArray</title>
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
        //การเข้าถึง $Product [แถว][คอลัมน์]
        print($products[3][2]."<br>"); // แสดงผล 5000
        echo "<br>";

   echo "<hr>";
            //วนลูปเอาข้อมูลมาแสดง
            /* สิ่งที่ต้องมีในเงื่อนไขของ for หรือในวงเล็บ
            1.ตัวแปรเริ่มต้น
            2.เงื่อนไขการวนลูป
            3.การเพิ่มค่า */

        for( $row = 0; $row <= count($products); $row++) {
            print("row:  " .$row ."<br>");
        }
        echo "<hr>";

        for( $row = 0; $row <= count($products); $row++){
            print("แถวที่: " .$row ."<br>");
                for($collumn = 0; $collumn <= count($products[$row]); $collumn++){
                    print($products [$row][$collumn] ."<br>");
                }
                print("<hr>");
        } 

    ?>

</body>
</html>