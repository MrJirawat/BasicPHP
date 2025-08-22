<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safe Function Example</title>
</head>
<body>
    <center><h1>การสร้างฟั่งก์ชั่นใช้เอง</h1></center>
    <?php
        function wat ($fname){
            echo "This is a $fname <br>";

        } 

        $fname = "Jirawat";
        wat($fname);
    $num1 = 10;
    $num2 = 20;
        function add($num1, $num2) {
            $result = $num1 + $num2;
            echo "The sum of $num1 and $num2 is: $result <br>";
        }
        add($num1, $num2);

        function caldisc($price, $disc) {
          $disc = $price - $disc;
           return $disc;
        }
        $price = 1000;
        $disc = 20;
        $disc = caldisc($price, $disc);
       echo caldisc($price, $disc). "<br>";
        echo "แสดงค่าลดราคา: $disc <br>";


        function caltax($a, $b = 0.07) {
            $sum = $a * $b;
            return $sum;
        }
        $tax = 0.09;
        $result = caltax($price , $tax);
        echo "แสดงค่าภาษี: $result <br>";
        ?>
</body>
</html>