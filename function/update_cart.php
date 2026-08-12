<?php
require "../connect_db.php";
require_once __DIR__ . '/security.php';

$kh = requireLogin();
$allowed_sizes = array('s', 'm', 'x', 'l', 'xl');
$action = isset($_POST['U']) ? $_POST['U'] : '';
$prod_id = isset($_POST['pro_id']) ? filter_var($_POST['pro_id'], FILTER_VALIDATE_INT) : false;
$size = isset($_POST['size']) ? strtolower(trim($_POST['size'])) : '';
if ($prod_id === false || !in_array($size, $allowed_sizes, true)) {
	http_response_code(400);
	exit();
}

if ($action == 'update') {
	$quantity = isset($_POST['quantity']) ? filter_var($_POST['quantity'], FILTER_VALIDATE_INT) : false;
	if ($quantity === false || $quantity < 1) {
		http_response_code(400);
		exit();
	}
	update_number($kh, $conn, $prod_id, $size, $quantity);
}
if ($action == 'delete') {
	delete_sp($kh, $conn, $prod_id, $size);
}
function update_number($kh, $conn, $prod_id, $size, $quantity) {
	$stmt = $conn->prepare("UPDATE cart SET quantity = ? where username = ? AND prod_id = ? AND size = ?");
	$stmt->bind_param('isis', $quantity, $kh, $prod_id, $size);
	$stmt->execute();
	$stmt->close();
}
function delete_sp($kh, $conn, $prod_id, $size) {
	$stmt = $conn->prepare("DELETE FROM cart WHERE username = ? AND prod_id = ? AND size = ?");
	$stmt->bind_param('sis', $kh, $prod_id, $size);
	$stmt->execute();
	$stmt->close();
}

?>
