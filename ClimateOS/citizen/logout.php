<?php

session_start();

/* Destroy all citizen session data */

$_SESSION = [];

session_unset();
session_destroy();

/* Redirect to Citizen Login */

header("Location: login.php");
exit;

?>