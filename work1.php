<?php

 $NAME = array(
       
        array("1","นายสมชาย","รักเรียน","ชาย","18"),
        array("2","นายสมหมาย","รักเพื่อน","หมาย","18"),
        array("3","นางสาวสมหญิง","รักยู","หญิง","18"),
        array("4","นางสาวสมหญิง","รักเสมอ","ศรี","18"),

    );
   echo "<hr>";
        for( $row = 0; $row < count($NAME); $row++){
            print("แถวที่: " .$row ."<br>");
                for($collumn = 0; $collumn < count($NAME[$row]); $collumn++){
                    print($NAME[$row][$collumn] ."<br>");
                }
            print("<hr>");
        } 


?>