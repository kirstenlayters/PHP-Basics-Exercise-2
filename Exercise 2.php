<?php 
    $name = "Kirsten";
    $age = 18;
    $color = "Green";
    $hobby = "Crocheting";

    echo "Hello, my name is $name. I am $age years old and my favorite color is $color. In my free time, I enjoy $hobby.<br><br>";
?>

<?php
    $height = 1.62;
    $weight = 72;

    $bmi = round($weight / ($height * $height), 1);

    if ($bmi < 18.5) {
        $category = "Underweight";
    } elseif ($bmi < 25) {
        $category = "Normal weight";
    } else {
        $category = "Overweight";
    }

    echo "Your BMI is: $bmi ($category). <br><br>";
?>

<?php
    $globalVar = "This will be an original Global";

    function testScope() {
        global $globalVar;
        $localVar = "I'm Local";
        $globalVar = "This is a modified Global";
    }

    testScope();

    echo $globalVar;
?>

<?php 
    $floatVal = 8.825;
    $intVal = intval($floatVal);

    echo "<br><br> Original: $floatVal | Converted: $intVal <br><br>";
    ?>

<?php 
    $string = "Hey!";
    $dec = 2.63;
    $integer = 80;
    $array = ["blue", "green", "purple"];

    echo gettype($string) . "<br>";
    echo gettype($dec) . "<br>";
    echo gettype($integer) . "<br>";
    echo gettype($array) . "<br>";
?>
