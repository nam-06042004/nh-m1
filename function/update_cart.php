<?php
require_once 'cart_write.php';

$kh = $_SESSION['username'];
if ($_POST['U'] == 'update') {
	cartUpdateQuantity($conn, $kh, $_POST['pro_id'], $_POST['size'], $_POST['quantity']);
}
if ($_POST['U'] == 'delete') {
	cartDeleteItem($conn, $kh, $_POST['pro_id'], $_POST['size']);
}
?>
