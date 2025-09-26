<?php

function square($num){
    echo "Num: ".$num."<br>";
}
$num = 5;
square($num);
function addFive(&$num){
    $num += 5;
}
echo "Number: ".$num. "<br>";
addFive($num);
echo "After Number: ". $num. "<br>";

function modifyValues($value, &$reference){
    $value *= 2;
    $reference *= 2;
    echo "Before Value: ".$value."<br>";
    echo "Before  Reference: ".$reference."<br>";
}
$a = 5;
$b = 10;
modifyValues($a, $b);
echo "After Value: ".$a."<br>";
echo "After  Reference: ".$b."<br>";

show_source(__FILE__);