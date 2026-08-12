<?php
require_once "../connect_db.php";
require_once __DIR__ . '/security.php';

$kh = requireLogin();
$allowed_sizes = array('s', 'm', 'x', 'l', 'xl');
$pro_id = isset($_POST['pro_id']) ? filter_var($_POST['pro_id'], FILTER_VALIDATE_INT) : false;
$pro_size = isset($_POST['size']) ? strtolower(trim($_POST['size'])) : '';
$soluong = isset($_POST['quantity']) ? filter_var($_POST['quantity'], FILTER_VALIDATE_INT) : false;

if ($pro_id === false || !in_array($pro_size, $allowed_sizes, true) || $soluong === false || $soluong < 1) {
	http_response_code(400);
	exit();
}

if (check($kh, $pro_id, $pro_size, $conn)) {
	update_number($kh, $pro_id, $pro_size, $soluong, $conn);
} else {
	insert_pro($kh, $pro_id, $pro_size, $soluong, $conn);
}

function update_number($kh, $pro_id, $pro_size, $quantity, $conn) {
	$stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? where username = ? AND prod_id = ? AND size = ?");
	$stmt->bind_param('isis', $quantity, $kh, $pro_id, $pro_size);
	$stmt->execute();
	$stmt->close();
}
function insert_pro($kh, $pro_id, $pro_size, $soluong, $conn) {
	$stmt = $conn->prepare("INSERT INTO `cart`(`username`, `prod_id`, `size`, `quantity`) VALUES (?, ?, ?, ?)");
	$stmt->bind_param('sisi', $kh, $pro_id, $pro_size, $soluong);
	$stmt->execute();
	$stmt->close();
}
function check($kh, $pro_id, $pro_size, $conn) {
	$stmt = $conn->prepare("SELECT prod_id FROM cart WHERE username = ? AND prod_id = ? AND size = ?");
	$stmt->bind_param('sis', $kh, $pro_id, $pro_size);
	$stmt->execute();
	$exists = $stmt->get_result()->num_rows > 0;
	$stmt->close();
	return $exists;
}
