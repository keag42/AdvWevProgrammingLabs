<?php
    if( isset($_COOKIE["lang"]) && isset($_COOKIE["color"]) ){
        $lang = $_COOKIE["lang"];
        $color = $_COOKIE["color"];
    }
    else{
        $lang = "english";//default lang
        $color = "black"; //default color
    }
?>

<html>
    <head>
        <title>Keagan Cameron | Save Prefrences</title>
        <style>
            body{
                background:<?php echo $color; ?>;
            }
        </style>
    </head>

    <body>
        <h3>USER PREFERENCES</h3>
        <p>Language: <?php echo $lang; ?></p>

        <a href="cookie.php">set cookie</a>
        <a href="clear.php">clear cookies</a>
    </body>
</html>

<?php show_source(__file__);?>
