<?php
require_once __DIR__ . '/security.php';
startSessionIfNeeded();
$_SESSION = array();
session_destroy();
exit();
?>
