<?php
session_start();

session_destroy();
header("Location: login.php");
//unset($_SESSION["uName"]); destroys session variable
//unset($_SESSION); destroys session