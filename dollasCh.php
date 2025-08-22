<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lab1</title>
</head>
<body>
     <center><h1> Lab1 ฟังก์ชั่นคำนวณอัตราแลกเปลี่ยน เปลี่ยนดอลล่าเป็นเงินบาท </h1></center>
     <P> เงินที่เรามี 3US และ 5US </P>
        <p> 1US = กี่บาท (ค่าเริ่มต้น30บาท)</p>
        <p> call function 2 ครั้ง</p>
        <p> ครั้งที่1. call 3us ราคาเป็นค่าเริ่มต้น/us(30บาท)</p>
        <p> ครั้งที่2 call 5us ราคา 35/us</p>
        </br>
     <?php
        $dollar1 = 3; 
        $dollar2 = 5;
        $call1 = 30; 
        $call2 = 35;
        function dollasCh($dollar, $call) {
            $baht = $dollar * $call;
            return $baht;
        }
        $baht1 = dollasCh($dollar1, $call1);
        $baht2 = dollasCh($dollar2, $call2);
        echo "<p>จำนวนเงิน $dollar1 US = $baht1 บาท (อัตราแลกเปลี่ยน $call1 บาท/US)</p>";
        echo "<p>จำนวนเงิน $dollar2 US = $baht2 บาท (อัตราแลกเปลี่ยน $call2 บาท/US)</p>";
       

     ?>
</body>
</html>