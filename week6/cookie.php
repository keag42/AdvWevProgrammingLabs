<?php
//print_r( $_POST ) ;

if(isset($_POST["submit"])){
    print_r($_POST);
    $language = $_POST["usrLang"];
    $color = $_POST["usrColor"];

    setcookie("lang", $language, time() + 3600, '/');
    setcookie("color", $color, time() + 3600, '/');
}

?>
<title>lab06-cookie</title>

<form method="POST">
    <label >Select Language: </label>
    <select name="usrLang">
        <option value="English">English</option>
        <option value="Spanish">Spanish</option>
        <option value="French">French</option>
    </select> <br>

    <label>Select Color:</label>
    <select name="usrColor">
        <option value="Red">Red</option>
        <option value="Green">Green</option>
        <option value="Blue">Blue</option>
    </select>
    <input type="submit" name="submit" value="SAVE PREF">
    <a href="apply.php">see changes</a>
    <a href="clear.php">clear cookies</a>
</form>
    <hr>

<?php show_source(__file__);?>