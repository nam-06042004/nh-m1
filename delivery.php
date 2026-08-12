<?php
require_once 'site.php';
loadHeader();
require_once 'function/directToLoginIfNot.php';
echo '<link rel="stylesheet" href="style/styledelivery.css">
    <script defer src="js/delivery.js"></script>">';
loadMenu();

require_once 'function/price.php';
require_once 'function/security.php';
require 'connect_db.php';
$username = $_SESSION['username'];
$allowed_sizes = array('s', 'm', 'x', 'l', 'xl');
$buy_now_prod_id = isset($_GET['prod_id']) ? filter_var($_GET['prod_id'], FILTER_VALIDATE_INT) : false;
$buy_now_size = isset($_GET['size']) && in_array($_GET['size'], $allowed_sizes, true) ? $_GET['size'] : null;
$isBuyNow = $buy_now_prod_id !== false && $buy_now_size !== null;
$stmt = $conn->prepare("SELECT `fullname`,`phone_number`,`shipping_address` FROM `account` where username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
if ($rows = $stmt->get_result()->fetch_array()) {
	$stmt->close();
	$fullname = $rows[0];
	$SDT = $rows[1];
	$Address = $rows[2];
	if (!empty($_POST)) {
		$hoten = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
		$sodt = isset($_POST['SDT']) ? trim($_POST['SDT']) : '';
		$diachi = isset($_POST['Address']) ? trim($_POST['Address']) : '';
		if ($hoten === '' || mb_strlen($hoten) > 50 || !preg_match('/^0[0-9]{9}$/', $sodt) || $diachi === '') {
			echo '<script>alert("Thông tin giao hàng không hợp lệ!"); history.back();</script>';
			exit();
		}
		$stmt = $conn->prepare("UPDATE `account` SET `fullname` = ?, `phone_number` = ?, `shipping_address` = ? WHERE username = ?");
		$stmt->bind_param('ssss', $hoten, $sodt, $diachi, $username);
		$stmt->execute();
		$stmt->close();

        $sql = "SELECT product.prod_id, cart.size, cart.quantity, product.price, promotion.calc_unit, promo_price
                FROM cart JOIN product ON cart.prod_id = product.prod_id LEFT JOIN promotion ON product.promo_code = promotion.promo_code
                where username = ? ";
        if ($isBuyNow) {
            $sql .= "AND product.prod_id = ? AND cart.size = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sis', $username, $buy_now_prod_id, $buy_now_size);
        } else {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $username);
        }

		$stmt->execute();
		$result = $stmt->get_result();
		if ($result->num_rows > 0) {
			$insert_order = $conn->prepare("INSERT INTO `order`(`username`, `fullname`, `phone_number`, `shipping_address`, `pay_date`) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)");
			$insert_order->bind_param('ssss', $username, $hoten, $sodt, $diachi);
			$insert_order->execute();
			$insert_order->close();
            $lastOrderID = $conn->insert_id;
			$insert_detail = $conn->prepare("INSERT INTO `order-detail`(`order_id`, `prod_id`, `size`, `price`, `quantity`) VALUES (?, ?, ?, ?, ?)");
			$update_product = $conn->prepare("UPDATE `product` INNER JOIN `cart` ON `product`.`prod_id` = `cart`.`prod_id`
                        SET `product`.`quantity`= `product`.`quantity`-`cart`.`quantity`
                        WHERE `product`.`prod_id` = ? AND `username` = ?");
			while ($row = $result->fetch_array()) {
				$prod_id = $row[0];
				$size_col = $row[1];
				$sl_giohang = $row[2];
				$price_sp = $row[3];
				$donvi = $row[4];
				$magiamgia = $row[5];
				$GiaSauGiam = getPrice($price_sp, $magiamgia, $donvi);
				if (!in_array($size_col, $allowed_sizes, true)) {
					continue;
				}

				$insert_detail->bind_param('iisdi', $lastOrderID, $prod_id, $size_col, $GiaSauGiam, $sl_giohang);
				$insert_detail->execute();

				$update_product->bind_param('is', $prod_id, $username);
				$update_product->execute();

				$update_size = $conn->prepare("UPDATE `size` INNER JOIN `cart` ON `size`.`prod_id` = `cart`.`prod_id`
                        SET `size`.`$size_col` = `size`.`$size_col`-`cart`.`quantity`
                        WHERE `cart`.`prod_id` = ? AND `cart`.username = ?");
				$update_size->bind_param('is', $prod_id, $username);
				$update_size->execute();
				$update_size->close();
			}
			$insert_detail->close();
			$update_product->close();
            if (!$isBuyNow) {
			    $stmt = $conn->prepare("Delete from cart where username = ?");
			    $stmt->bind_param('s', $username);
            } else {
                $stmt = $conn->prepare("Delete from cart where username = ? and prod_id = ? and size = ?");
                $stmt->bind_param('sis', $username, $buy_now_prod_id, $buy_now_size);
            }
			$stmt->execute();
			$stmt->close();
			echo '<script>
                    alert("Đã thanh toán thành công!");
                    location.href = "./";
                    </script>';
		} else {
			echo '<script>
                    alert("Thanh toán thất bại, không có sản phẩm trong giỏ hàng!");
                    location.href = "./";
                    </script>';
		}
	}
}
?>
<section>
    <form class="delivery-content" method="POST">
        <h1>Thông Tin Giao Hàng</h1>
        <div class="delivery-conten-above">
            <div class="delivery-conten-above-input-1">
                <div class="delivery-conten-above-input-item">
                    <label class = "itemsthongtin1" for="fullname">Họ tên </label>
                    <input name="fullname" id="fullname" value="<?php echo e($fullname) ?>" type="text" >
                </div>
                <div class="delivery-conten-above-input-item">
                    <label class = "itemsthongtin2" for="SDT">Số điện thoại </label>
                    <input class="thongtinsdt" name="SDT" id="SDT" value="<?php echo e($SDT) ?>" type="text" >
                </div>
            </div>
            <div class="delivery-conten-above-input-2">
                <div class="delivery-conten-above-input-item">
                    <label class="diachigiaohang" for="Address">Địa chỉ giao hàng </label>
                    <textarea name="Address" id="Address"><?php echo e($Address) ?></textarea>
                </div>
            </div>
        </div>
        <div class="delivery-conten-below">
            <table>
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Size</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                require "connect_db.php";
                if ($isBuyNow) {
                	$sql = "SELECT product.prod_name, cart.quantity, cart.size, product.price, promotion.calc_unit, promo_price
                            FROM cart JOIN product ON cart.prod_id = product.prod_id LEFT JOIN promotion ON product.promo_code = promotion.promo_code
                            where username = ? AND cart.prod_id = ? AND cart.size = ?";
                	$stmt = $conn->prepare($sql);
                	$stmt->bind_param('sis', $username, $buy_now_prod_id, $buy_now_size);
                	$stmt->execute();
                	$result = $stmt->get_result();
                	if ($result->num_rows > 0) {
                		$tongtien = 0;
                		while ($rows = $result->fetch_array()) {
                			$sl_giohang = $rows[1];
                			$price_sp = $rows[3];
                			$donvi = $rows[4];
                			$gia = $rows[5];
                			$GiaSauGiam = getPrice($price_sp, $gia, $donvi) * $sl_giohang;
                			$numberformat = number_format($GiaSauGiam, 0, '', '.');
                			$tongtien = $tongtien + $GiaSauGiam;
                    		$prod_name = e($rows[0]);
                    		$so_luong = e($rows[1]);
                    		$size_label = e($rows[2]);
                    		echo "<tr>
                                    <td>$prod_name</td>
                                    <td>$so_luong</td>
                                    <td class='size'>$size_label</td>
                                    <td class='thanhtien'><p>$numberformat<sup>đ</sup></p></td>
                                </tr>";
                		}
                	}
                } else {
                	$sql = "SELECT product.prod_name, cart.quantity, cart.size, product.price,  promotion.calc_unit, promo_price
                            FROM cart JOIN product ON cart.prod_id = product.prod_id LEFT JOIN promotion ON product.promo_code = promotion.promo_code
                            where username = ? ";
                	$stmt = $conn->prepare($sql);
                	$stmt->bind_param('s', $username);
                	$stmt->execute();
                	$result = $stmt->get_result();
                	$tongtien = 0;
                	if ($result->num_rows > 0) {
                		while ($rows = $result->fetch_array()) {
                			$sl_giohang = $rows[1];
                			$price_sp = $rows[3];
                			$donvi = $rows[4];
                			$gia = $rows[5];
                			$GiaSauGiam = getPrice($price_sp, $gia, $donvi) * $sl_giohang;
                			$numberformat = formatPrice($GiaSauGiam);
                			$tongtien = $tongtien + $GiaSauGiam;
                			$prod_name = e($rows[0]);
                			$so_luong = e($rows[1]);
                			$size_label = e($rows[2]);
                			echo "<tr>
                                <td>$prod_name</td>
                                <td>$so_luong</td>
                                <td class='size'>$size_label</td>
                                <td class='thanhtien'><p>$numberformat<sup>đ</sup></p></td>
                            </tr>";
                		}
                	}
                }
                $tongtien = formatPrice($tongtien);
                echo '
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Tổng tiền hàng</td>
                            <td class="thanhtoan"><span>' . $tongtien . '</span><sup>đ</sup></td>
                        </tr>
                    </tfoot>';
            ?>
            </table>
            <div class="delivery-content-below-button">
                <div class="delivery-content-left-button">
                   <button type="button" class="btn--white" onclick="quaylaigiohang()"><i class="fa-solid fa-left-long"></i> Quay lại giỏ hàng</button>
                </div>
                <div method="POST" class="delivery-content-right-button">
                    <button name="tienvang" class="btn--black" type="submit">THANH TOÁN</button>
                </div>
            </div>
        </div>
    </form>
</section>
<?php
loadFooter();
?>
