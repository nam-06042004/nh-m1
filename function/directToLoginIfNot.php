<?php
require_once 'function/alert.php';
if (!isset($_SESSION['username'])) {
	alertAndRedirect('Vui lòng đăng nhập trước!', 'login.php');
	exit();
}
?>
