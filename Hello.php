<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelloPHP</title>
</head>

<body>
    <center><h1> Hello PHP</h1> </center>
    <center> <?php
                echo "<h2> Welcome to My PHP page!</h2>";
            ?> 
    </center>
    <?php
    $greeting ="Hello Wrold";
    $number = 42;
    $number2 = 5;
    echo "<p>The number is :$number</p>";
    $result = $number + $number2;
    echo"<p> The result of adding $number and $number2 is: $result</p>";
    $result = $number - $number2;
    echo"<p> The result of subtracting $number from $number2 is: $result</p>";
    $result = $number * $number2;
     echo"<p> The result of multiplying $number and $number2 is: $result</p>";
    $result = $number / $number2;
    echo"<p> The result of dividing $number by $number2 is: $result</p>";
    $result = $number % $number2;
    echo"<p> The result of $number modulo $number2 is: $result</p>";
    $result = $number > $number2;
    echo "<p>Is $number greater than $number2? " . ($result ? 'Yes' : 'No') . "</p>";
    echo "<p> The result is $result </p>";//1
    $result = $number < $number2;
    echo "<p>Is $number greater than $number2? " . ($result ? 'Yes' : 'No') . "</p>";
    echo "<p> The result is $result </p>";//0
    $result = $number == $number2;
     echo "<p>Is $number equal to $number2? " . ($result ? 'Yes' : 'No') . "</p>";
    $result = $number >= $number2;
    echo "<p>Is $number greater than or equal to $number2? " . ($result ? 'Yes' : 'No') . "</p>";  
    echo "<p>The result is $result </p>";
    $result += $number;// result = $result + $number;
    echo "<p> After adding $number, the result is : $result  </p>";
    $result -= $number;
    echo "<p> After subtracting $number2, the result is : $result  </p>";
    echo "<p> The number is $number and the number2 is $number2</p>";
    $result = (($number >= $number2) and ($number <= $number2));
    echo "<p> ตัวแปร number มีค่าเท่ากับ $number ตัวแปร number2 มีค่าเท่ากับ  $number2 จากการดำเนินการ Number >= Number2 and Number <= Numder2 ค่าที่ได้เป็นจริงหรือเท็จ = " . ($result ? 'จริง' : 'เท็จ') . "</p>"; 
    echo "the result is $result </p>";//0
    $result = (($number >= $number2) or ($number <= $number2));
    echo "<p> ตัวแปร number มีค่าเท่ากับ $number ตัวแปร number2 มีค่าเท่ากับ  $number2 จากการดำเนินการ Number >= Number2 or Number <= Numder2 ค่าที่ได้เป็นจริงหรือเท็จ = " . ($result ? 'จริง' : 'เท็จ') . "</p>"; 
    echo "the result is $result </p>";//1
    $result =3;
    $result ++;
    echo "The result is $result </p>";
    ++$result;
    echo "The result is $result </p>";
    $result = $result++;
    echo "The result is $result </p>";
    echo "ตัวดำเนินการเขียนข้อความ ประกอบด้วย . (จุด)และ .= (จุดเท่ากับ) คือการนำข้อความมาต่อกัน";
    $text1 ="Merry";
    $text2 ="Christmas";
    echo "<p>ตัวแปร text1 มีเท่ากับ $text1 ตัวแปร text 2 มีค่าเท่ากับ $text2 </p>";
    $text3 = $text1 . $text2;
    echo "<p>ผลลัพธ์ของการนำจข้อความมาต่อกันคือ $text3</p>";
    $text1 .=$text2;
    echo "<p>ผลลัพธ์ของการนำข้อความมาต่อกันดดยใช้ .= คือ $text1 </p>";
    ?>

</body>
</html>