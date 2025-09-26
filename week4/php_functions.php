<?php
function greet(){
    echo "hello world<br>";
}
greet();
function sumNum($num1, $num2){
    return $num1 + $num2;
}
function greetUser($clg = "GBC College"){
    echo "College Name:".$clg."<br>";
}
echo sumNum(1,2);
echo sumNum(10,20);
greetUser();
greetUser("mobi help");


show_source(__FILE__);