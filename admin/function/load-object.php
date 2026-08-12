<?php
require_once '../function/price.php';
require_once '../function/image.php';

/**
 * Renders a table row. Each cell is either a value or an array($value, $extra_css_class).
 */
function renderRow($cells, $class = 'text', $attributes = '') {
	echo '
        <tr class="' . $class . '"' . ($attributes ? ' ' . $attributes : '') . '>';
	foreach ($cells as $cell) {
		$cell_class = 'text-info';
		if (is_array($cell)) {
			$cell_class .= ' ' . $cell[1];
			$cell = $cell[0];
		}
		echo '
            <td class="' . $cell_class . '">' . $cell . '</td>';
	}
	echo '
        </tr>';
}

function renderQuery($conn, $sql, $loader) {
	$query = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($query)) {
		$loader($row);
	}
}

function renderListing($conn, $sql, $loader, $searchFunction) {
	if (isset($_GET['key'])) {
		$searchFunction($_GET['key']);
	} else {
		renderQuery($conn, $sql, $loader);
	}
}

function load_product($row) {
	$directory = "../images/products/" . $row['prod_id'];
	$hinh = getImages($directory);
	$calc = getCalcUnit($row['calc_unit']);
	$price = formatPrice($row['promo_price']);
	$price = $price == 0 ? '' : $price;
	renderRow(array(
		$row['cate_name'],
		$row['prod_name'],
		'<img class="hinhanh_sp" src="' . $directory . '/' . $hinh[0] . '" alt="">',
		formatPrice($row['price']) . 'đ',
		$row['promo_code'],
		$price . $calc,
		$row['quantity'],
		$row['date_added'],
	), 'text text2');
}

function load_customer($row) {
	renderRow(array(
		$row['fullname'],
		$row['current_address'],
		$row['email'],
		$row['phone_number'],
		$row['shipping_address'],
	));
}

function load_order($row) {
	renderRow(array(
		$row['order_id'],
		$row['username'],
		$row['fullname'],
		$row['phone_number'],
		$row['shipping_address'],
		$row['soluong'],
		formatPrice($row['tien']) . 'đ',
		$row['pay_date'],
	), 'text text1 text2', 'id_order="' . $row['order_id'] . '"');
}

function load_promo($row) {
	$calc = getCalcUnit($row['calc_unit']);
	echo '
        <tr class="text" promo_id=' . $row['promo_code'] . '>
            <td class="text-info">' . $row['promo_code'] . '</td>
            <td class="text-info">' . $row['promo_name'] . '</td>
            <td class="text-info">' . formatPrice($row['promo_price']) . $calc . '</td>
            <td class=""><input type="button" value="x" class="close-x btn-mgg-delete" onclick="xoamgg(this)"></td>
        </tr>';
}

function load_order_detail($row) {
	renderRow(array(
		$row['prod_id'],
		array($row['size'], 'size'),
		formatPrice($row['price']) . 'đ',
		$row['quantity'],
	), 'text text1');
}

function convertVNKey($key) {
	$key = "CONCAT('%', CONVERT('$key', BINARY), '%')";
	return $key;
}
?>
