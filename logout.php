<?php
session_start();
// Saare session variables ko khali karein
$_SESSION = array();
// Session ko mukammal taur par khatam karein
session_destroy();
// User ko wapas login page par bhej dein
header("location: login.php");
exit;
?>