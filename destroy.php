<?php
require_once 'start.php';

session_unset();   // hapus semua data session
session_destroy(); // hancurkan session

echo "Session telah dihapus.";
?>

