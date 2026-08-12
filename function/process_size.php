<?php
require_once("../connect_db.php");
require_once(__DIR__ . '/security.php');

$allowed_sizes = array('s', 'm', 'x', 'l', 'xl');
$size = isset($_POST['size']) ? strtolower(trim($_POST['size'])) : '';
$prod_id = isset($_POST['prod_id']) ? filter_var($_POST['prod_id'], FILTER_VALIDATE_INT) : false;
if (!in_array($size, $allowed_sizes, true) || $prod_id === false) {
    http_response_code(400);
    exit();
}
laysizemax($conn, $size, $prod_id);
function laysizemax($conn, $size, $prod_id) {
    $stmt = $conn->prepare("SELECT `$size` from size where prod_id = ?");
    $stmt->bind_param('i', $prod_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_array();
    $stmt->close();
    echo $row === null ? '0' : (int) $row[0];
}
?>
