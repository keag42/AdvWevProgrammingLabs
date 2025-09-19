<?php
echo "<pre>";
print_r($_SERVER);

echo "Server Name".$_SERVER['SERVER_NAME'];
echo "Server IP".$_SERVER['PHP_SELF'];
echo "Remote Address ".$_SERVER['REMOTE_ADDR'];
echo "Server Time".$_SERVER['REQUEST_TIME'];

session_start();
$_SESSION['studentID'] = $_POST['name'] = 101;
if(isset($_SESSION['studentID'])){
    echo "Session Id: ".$_SESSION['studentID']."<br>";
}
else{
    echo "no session id<br>";
}
setcookie("sname", "keagan", time()+3600, "/");