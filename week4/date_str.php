<?php
date_default_timezone_set('America/Toronto');
echo "TimeZone: ". date_default_timezone_get() . "<br>";
echo "Current Date: ". date("Y-m-d"). "<br>";
echo "Current Time: ". date("H:i:s"). "<br>";
echo "After adding 5 days ".date("Y:m:d",strtotime("+5 days")). "<br>";
echo"Particular Date format ". date("l jS \of F Y"). "<br>";
// l > prints day of week
// jS > day number of month
// F > full
//Y > year
$str = "hello world";
echo "Uppercase: ". strtoupper($str). "<br>";
echo "Lowercase: ". strtolower($str). "<br>";
echo "Count is: ". strlen($str). "<br>";

echo "Particular(Hello): ". substr($str,0,2). "<br>";
echo "Particular(World): ". substr($str,6,2). "<br>";

echo "Position: ".strpos($str,"world"). "<br>";

show_source(__FILE__);