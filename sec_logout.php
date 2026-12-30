<?php
session_start();
$_SESSION = array();
session_destroy();
setcookie("sec_admin_name", "", time() - 3600, "/");
header("Location: sec_login.php?logged_out=1");
exit;
?>