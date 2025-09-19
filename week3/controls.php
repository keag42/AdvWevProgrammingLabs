<?php
//TOPIC 1: Conditional statements & Operators
//if else elseif ,
// == : assign the value
// == : Equality operator
// $a = 10;//int
// $b = '10';//string
$a = 10;
$b = '10';
$c = 20;
$d = true;

//1. == : Equality operator(compares the value)
if($a == $b){
    echo "a is equals to b<br>";//true
}else{
    echo "a is not equals to b<br>";//false
}

//2. === : Identical operator(values and datatype)
if($a === $b){
    echo "a is identical to b<br>";
}else{
    echo "a is not identical to b<br>";
}

//3. Relational Operator (<, >, <=, >=)
if($a > $c){
    echo "a is greater than c<br>";
}else{
    echo "a is less than c<br>";
}

//4. Not Operator(!)
if(!$d){
    echo "d is False.<br>";
}else{
    echo "d is True.<br>";
}

show_source(__FILE__);