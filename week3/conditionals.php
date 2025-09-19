<?php
$temperature = 28;
$daysOfWeek = 3;
$traffic_light = "green";

if($temperature > 30) {
    echo "It is a hot day! <br>";
}
elseif($temperature > 20 && $temperature < 30) {
    echo "Its a medium Day! <br>";
}
else{
    echo "It is a cold Day! <br>";
}

switch($daysOfWeek) {
    case 1: echo "Monday<br>";
        break;
    case 2: echo "Tuesday<br>";
        break;
    case 3: echo "Wednesday<br>";
        break;
    case 4: echo "Thursday<br>";
        break;
    case 5: echo "Friday<br>";
        break;
    case 6: echo "Saturday<br>";
        break;
    case 7: echo "Sunday<br>";
        break;
    default: echo "No such day Exists<br>";
        break;
}

if($traffic_light == "red"): echo "Stop the car<br>";
elseif($traffic_light == "yellow"): echo "wait for green<br>";
else: echo "Drive forward<br>";
endif;

show_source(__FILE__);


