<?php
    $products = array(
        array("1","ต้มปลา", 50,"ต้ม"),
        array("2","ผัดผัก", 30,"ผัด"),
        array("3","ต้มยำกุ้ง", 80,"ต้ม"),
        array("4","ยำทะเล", 80,"ยำ"),
    );

     echo "<hr>";
        foreach ($products as $row) {
            print("ID: " . $row[0] . "<br>");
            print("ชื่อเมนู: " . $row[1] . "<br>");
            print("ราคา: " . $row[2] . " บาท<br>");
            print("ประเภท: " . $row[3] . "<br>");
            print("<hr>");
        }
    

?>
    