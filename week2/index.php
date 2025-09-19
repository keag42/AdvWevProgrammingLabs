<?php
$num = 7;
echo $num;

$name = "keagan";
echo $name;

$is_active = true;
echo $is_active."\n";

$floatValue = 2.32;
echo $floatValue."\n";

$stu_ids = [101, 102, 103];
$stu_names =["names", "absolutely", "nope"];
echo $stu_names[2]."\n";

// can also do count($stu_ids);
for($j = 0; $j < sizeof($stu_ids); $j++){
    echo $stu_ids[$j]."\n";
}
