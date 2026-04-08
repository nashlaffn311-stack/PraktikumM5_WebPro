<?php
require_once 'start.php'; // memastikan session aktif

$_SESSION['username'] = 'JohnDoe';
$_SESSION['favorite_color'] = 'Blue';

echo "Session telah diset.";
?>

