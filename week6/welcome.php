<?php
session_start();
if(!isset($_SESSION["uName"])){
    header("location: login.php");
}
?>

<p>Welcome. <?php echo $_SESSION["uName"]; ?></p>
<a href="logout.php">LOGOUT</a>

<?php show_source(__FILE__); ?>

