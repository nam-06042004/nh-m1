<?php
require_once __DIR__ . '/../../connect_db.php';
require_once __DIR__ . '/../../function/security.php';
requireAdmin($conn);

$action = isset($_POST['U']) ? $_POST['U'] : '';
$macode = isset($_POST['macode']) ? trim($_POST['macode']) : '';
if ($macode === '' || strlen($macode) > 50) {
	http_response_code(400);
	exit();
}

if ($action == 'insert') {
	$tencode = isset($_POST['tencode']) ? trim($_POST['tencode']) : '';
	$tiengiam = isset($_POST['tiengiam']) ? filter_var($_POST['tiengiam'], FILTER_VALIDATE_INT) : false;
	$donvitinh = isset($_POST['donvitinh']) ? trim($_POST['donvitinh']) : '';
	if ($tencode === '' || $tiengiam === false || $tiengiam < 0 || !in_array($donvitinh, array('%', 'đ', 'd', 'vnd', 'VND'), true)) {
		http_response_code(400);
		exit();
	}
	insert_mgg($macode, $tencode, $tiengiam, $donvitinh, $conn);
} elseif ($action == 'delete') {
	delete_mgg($macode, $conn);
} else {
	http_response_code(400);
	exit();
}

function insert_mgg($macode, $tencode, $tiengiam, $donvitinh, $conn) {
	$stmt = $conn->prepare("INSERT INTO promotion(promo_code, promo_name, promo_price, calc_unit) VALUES (?, ?, ?, ?)");
	$stmt->bind_param('ssis', $macode, $tencode, $tiengiam, $donvitinh);
	$stmt->execute();
	$stmt->close();
}
function delete_mgg($macode, $conn) {
	$stmt = $conn->prepare("DELETE FROM promotion WHERE promo_code = ?");
	$stmt->bind_param('s', $macode);
	$stmt->execute();
	$stmt->close();
}
