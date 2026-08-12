<?php
require_once 'cart_write.php';

$kh = $_SESSION['username'];
$pro_id = $_POST['pro_id'];
$pro_size = $_POST['size'];
$soluong = $_POST['quantity'];

if (cartHasItem($conn, $pro_id, $pro_size)) {
	cartUpdateQuantity($conn, $kh, $pro_id, $pro_size, $soluong, true);
} else {
	cartInsertItem($conn, $kh, $pro_id, $pro_size, $soluong);
}
?>
