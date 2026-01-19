<?php
session_start();

$_SESSION = array();



session_destroy();

// Redirect user to login or homepage after logout
header("Location: login.php");
exit;
?>
