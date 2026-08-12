<?php
session_start();
require_once '../connect_db.php';

function cartUpdateQuantity($conn, $username, $prod_id, $size, $quantity, $add = false) {
	$value = $add ? $quantity . " + quantity" : "'" . $quantity . "'";
	$sql = "UPDATE cart SET quantity=" . $value . " WHERE username='" . $username . "' AND prod_id='" . $prod_id . "' AND size='" . $size . "'";
	mysqli_query($conn, $sql);
}

function cartInsertItem($conn, $username, $prod_id, $size, $quantity) {
	$sql = "INSERT INTO `cart`(`username`, `prod_id`, `size`, `quantity`) VALUES ('" . $username . "','" . $prod_id . "','" . $size . "','" . $quantity . "')";
	mysqli_query($conn, $sql);
}

function cartDeleteItem($conn, $username, $prod_id, $size) {
	$sql = "DELETE FROM cart WHERE username='" . $username . "' AND prod_id='" . $prod_id . "' AND size='" . $size . "'";
	mysqli_query($conn, $sql);
}

function cartHasItem($conn, $prod_id, $size) {
	$sql = "SELECT prod_id FROM cart WHERE prod_id='" . $prod_id . "' AND size='" . $size . "'";
	return mysqli_num_rows(mysqli_query($conn, $sql)) > 0;
}
?>
