<?php
session_start();
$_SESSION = [];
session_destroy();
echo("Successfully Logged Out!");
header("Location: login.php");
exit;
