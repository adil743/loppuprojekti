<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: /drinkitAdil/LoginPage/login.php");
exit;
?>