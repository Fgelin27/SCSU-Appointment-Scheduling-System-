<?php
session_start();
session_unset();
session_destroy();
header("Location: account_login.php");
exit;
?>