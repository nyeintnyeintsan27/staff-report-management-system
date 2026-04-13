<?php
session_start();
unset($_SESSION['admin']);
unset($_SESSION['UserID']);
unset($_SESSION['UserName']);
header("location:Users/index.php");
?>