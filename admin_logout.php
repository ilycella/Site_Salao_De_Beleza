<?php
session_start();
unset($_SESSION['admin_logado']);
header("Location: home.php");
exit;
?>