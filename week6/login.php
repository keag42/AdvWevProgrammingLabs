<?php
session_start();
if(isset($_POST["submit"])){
    $uName=$_POST["uName"];
    $uPass=$_POST["uPass"];

    $_SESSION["uName"] = $uName;
    //must hash or hide passwords dont just assign like above]

    if($uName=="simran" && $uPass=="123"){
        $_SESSION["uName"] = $uName;
        header("location: welcome.php");
    }
    else{
        echo "wrong cred's bro";
    }
}

print_r($_POST);
    ?>
<form method="POST">
    <label>enter uName: </label>
    <input type="text" name="uName" value=""> <br>
    <label>enter password:</label>
    <input type="password" name="uPass" value=""> <br>

    <input type="submit" name="submit" value="LOGIN">
</form>

<?php show_source(__FILE__); ?>
