<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>constantVar</title>
</head>
<body>
    <?php 
    //Define a constant variablef
        define("PI", 3.14);
    $radius = 5;
    $area = PI * $radius * $radius;
    echo "<p>พื้นที่วงกลมที่มีรัศมี $radius หน่วย คือ: $area หน่วย</p>";
   
    //PI = 3;
    echo "The value of PI is: " . PI . "<br>";
    ?>
</body>
</html> 