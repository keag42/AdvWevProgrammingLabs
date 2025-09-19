<?php
 for($i = 0; $i <= 5; $i++){
     if($i == 3){
         continue;
     }
     echo "Number : ".$i."<br>";
 }

 echo "While loop: <br>";
 $i = 0;
 while($i <= 5){
     echo "Number : ".$i."<br>";
     $i++;
 }

 echo "Do While loop: <br>";
 $i = 6;
 do{
     echo "Number : ".$i."<br>";
     $i++;
 }while($i <= 5);


show_source(__FILE__);
