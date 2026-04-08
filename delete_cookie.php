<?php
setcookie("user", "", time() - 3600, "/"); // set ke masa lalu
echo "Cookie telah dihapus.";
?>

