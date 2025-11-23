<?php
session_start();
$_SESSION['username'] = "GoogleUser";
header("Location: dashboard.php");
exit();
?>
