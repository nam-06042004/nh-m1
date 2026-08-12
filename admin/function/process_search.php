<?php
require_once __DIR__ . '/../../connect_db.php';
require_once __DIR__ . '/../../function/security.php';
require_once __DIR__ . '/load-object.php';
requireAdmin($conn);
$GLOBALS['conn'] = $conn;

function runSearch($sql, $key, $placeholders, $loader) {
	$stmt = $GLOBALS['conn']->prepare($sql);
	$like = '%' . $key . '%';
	$params = array_fill(0, $placeholders, $like);
	$stmt->bind_param(str_repeat('s', $placeholders), ...$params);
	$stmt->execute();
	$result = $stmt->get_result();
	while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
		$loader($row);
	}
	$stmt->close();
}

function tim_khachhang($key) {
	$sql = "SELECT * FROM `account` WHERE account_type = 0 AND (`username` like ? OR `fullname` like ? OR `current_address` like ? OR `email` like ? OR `phone_number` like ?) ";
	runSearch($sql, $key, 5, 'load_customer');
}
function tim_hoadon($key) {
	$sql = "SELECT `order`.* ,SUM(`quantity` *`price`) AS 'tien',SUM(`quantity`) AS 'soluong'
    FROM `order-detail` ,`order` where `order-detail`.`order_id`=`order`.`order_id`
    AND (`username` like ? OR `phone_number` like ? OR `shipping_address` like ? OR `pay_date` like ?)
    GROUP BY `order-detail`.`order_id` ";
	runSearch($sql, $key, 4, 'load_order');
}

function tim_magiamgia($key) {
	$sql = "SELECT * FROM `promotion` WHERE `promo_code` like ? OR `promo_name` like ? OR `promo_price` like ? OR `calc_unit` like ?";
	runSearch($sql, $key, 4, 'load_promo');
}

function tim_sanpham($key) {
	$sql = "SELECT `promotion`.`promo_code`,`promotion`.`calc_unit`,`promotion`.`promo_price`, `prod_id`,`product`.`cate_id`,`prod_name`, `price`,`quantity`,`date_added`,`category`.`cate_name` FROM `product` JOIN `category` on `product`.`cate_id`=`category`.`cate_id` LEFT JOIN `promotion`  on `product`.`promo_code`=`promotion`.`promo_code`
    where `promotion`.`promo_code` like ? OR `promotion`.`promo_price` like ? OR `prod_name` like ? OR `price` like ? OR `quantity` like ? OR `date_added` like ? OR `category`.`cate_name` like ?";
	runSearch($sql, $key, 7, 'load_product');
}
