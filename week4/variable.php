<?php
function sumNum(){
    $num_args = func_num_args();
    echo "Number of arguments; " . $num_args . "<br>";
    $sum = 0;
    for($i = 0; $i < $num_args; $i++){
        $d = func_get_arg($i);
        $sum += $d;
    }
    echo "The sum is: " . $sum . "<br>";


}
sumNum(1, 2);
sumNum(20,30,40);

function muliplyNumbers(...$numbers){
    $product = 1;
    foreach($numbers as $number){
        $product *= $number;
    }
    echo "The product is: " . $product . "<br>";
}
muliplyNumbers(1, 2);
muliplyNumbers(20,30,40);

show_source(__FILE__);
