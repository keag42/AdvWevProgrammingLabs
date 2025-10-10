<?php
setcookie("lang", "", time()-3600, '/');
setcookie("color", "", time()-3600, '/');
?>
<a href="cookie.php">set cookie</a>

<?php show_source(__file__); ?>