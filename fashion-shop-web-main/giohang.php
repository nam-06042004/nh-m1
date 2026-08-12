<?php
require_once 'site.php';
loadHeader();
require_once 'function/directToLoginIfNot.php';
require_once 'function/price.php';
require_once 'function/security.php';
$allowed_sizes = array('s', 'm', 'x', 'l', 'xl');
$buy_now_prod_id = isset($_GET['prod_id']) ? filter_var($_GET['prod_id'], FILTER_VALIDATE_INT) : false;
$buy_now_size = isset($_GET['size']) && in_array($_GET['size'], $allowed_sizes, true) ? $_GET['size'] : null;
$isBuyNow = $buy_now_prod_id !== false && $buy_now_size !== null;
echo '<link rel="stylesheet" href="style/giohangmain.css">
    <script defer src="js/giohang-sukien.js"></script>';
loadMenu();
?>
    <section class="cart-content">
        <div class="cart-content-left">
            <table>
                <thead>
                    <tr>
						<th>Ảnh</th>
                        <th class="prod_col">Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Tổng tiền</th>
                        <th>Xoá</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                require 'connect_db.php';
                $kh = $_SESSION['username'];
                $check = $isBuyNow ? "true" : "false";
                $sql = "SELECT cart.username,cart.prod_id,cart.size,cart.quantity,product.prod_name,product.price, promotion.promo_code, promo_price, calc_unit
                            FROM cart JOIN product ON cart.prod_id=product.prod_id
                            LEFT JOIN promotion ON product.promo_code = promotion.promo_code ";
                if ($isBuyNow) {
                    $sql .= "WHERE cart.username = ? AND cart.prod_id = ? AND cart.size = ? LIMIT 1";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('sis', $kh, $buy_now_prod_id, $buy_now_size);
                } else {
                	$sql .= "WHERE cart.username = ?";
                	$stmt = $conn->prepare($sql);
                	$stmt->bind_param('s', $kh);
                }
                $stmt->execute();
                $kq = $stmt->get_result();
                require 'function/image.php';
                $size_stmt = $conn->prepare('SELECT * from size where prod_id = ?');
                while ($row = $kq->fetch_array(MYSQLI_BOTH)) {
                	$size_stmt->bind_param('i', $row['prod_id']);
                	$size_stmt->execute();
                	$rowslmax = $size_stmt->get_result()->fetch_array(MYSQLI_BOTH);
                	$directory = "images/products/" . $row['prod_id'];
                	$hinh = getImages($directory);
                	$dongia = getPrice($row['price'], $row['promo_price'], $row['calc_unit']);
                	$dongiaformat = formatPrice($dongia);
                	$thanhtoan = $row['quantity'] * $dongia;
                	$thanhtoanformat = formatPrice($thanhtoan);
                	echo '
                        <tr class="tr_id" product_id="' . e($row['prod_id']) . '">
                            <td><img src="' . e($directory . '/' . $hinh[0]) . '" alt=""></td>
                            <td class="kichcoSP prod_col" product_size="' . e($row['size']) . '"><p class="prod_name">' . e($row['prod_name']) . '</p>Size: <span class="prod_size">' . e($row['size']) . '</span></td>
                            <td class="price-dollar"><p>' . $dongiaformat . 'đ</p></td>
                            <td>
                                <div class="quantity_col">
                                    <i class="fa-solid fa-minus"></i>
                                    <input type="number" name="quantity" class="soluong" id="quantity" min="1" value="' . $row['quantity'] . '" max="' . $rowslmax[$row['size']] . '"readonly><i class="fa-solid fa-plus"></i>
                                </div>
                            </td>
                            <td class="thanhtien"><span>' . $thanhtoanformat . "đ" . '</span></td>
                            <td><button class="close-x" onclick="xoasp(this)"><i class="fa-solid fa-xmark"></i></button></td>
                        </tr>';
                }
                ?>
                </tbody>
            </table>
            <div class="cart-content-left-button">
                <button class="btn--black" type="submit" onclick="lienketDatHang();"><i class="fa-solid fa-left-long"></i> Quay lại mua hàng</button>
            </div>
            </div>
            <div class="cart-content-right">
                <table>
                    <tr>
                        <td>Tổng sản phẩm</td>
                        <?php
                        $kh = $_SESSION['username'];
                        if ($isBuyNow) {
                        	$stmt = $conn->prepare("SELECT `quantity` FROM `cart` WHERE `username` = ? AND cart.prod_id = ? AND cart.size = ? LIMIT 1");
                        	$stmt->bind_param('sis', $kh, $buy_now_prod_id, $buy_now_size);
                        } else {
                        	$stmt = $conn->prepare("SELECT SUM(`quantity`) FROM `cart` WHERE `username` = ?");
                        	$stmt->bind_param('s', $kh);
                        }

                        $stmt->execute();
                        $results = $stmt->get_result();
                        $rows = $results->fetch_array();
                        $soluong = 0;
                        if ($results->num_rows > 0 && $rows[0] != null) {
                            $soluong = $rows[0];
                        }
                        echo '<td class="sizing-right-number"><span>' . e($soluong) . '</span></td>';?>
                    </tr>
                    <tr>
                        <td>Tổng tiền hàng</td>
                        <?php
                        $kh = $_SESSION['username'];
                        $sql1 = "SELECT cart.quantity, price, promotion.promo_code, promo_price, calc_unit
                                FROM `cart` JOIN `product` ON cart.prod_id = product.prod_id
                                LEFT JOIN promotion ON product.promo_code = promotion.promo_code ";
                        if ($isBuyNow) {
                        	$sql1 .= "WHERE cart.username = ? AND cart.prod_id = ? AND cart.size = ? LIMIT 1";
                        	$stmt = $conn->prepare($sql1);
                        	$stmt->bind_param('sis', $kh, $buy_now_prod_id, $buy_now_size);
                        } else {
                        	$sql1 .= "WHERE cart.username = ?";
                        	$stmt = $conn->prepare($sql1);
                        	$stmt->bind_param('s', $kh);
                        }
                        $stmt->execute();
                        $results = $stmt->get_result();
                        $rows = $results->fetch_all(MYSQLI_ASSOC);
                        $sum = 0;
                        forEach($rows as $item) {
                            $discountPrice = getPrice($item['price'], $item['promo_price'], $item['calc_unit']);
                            $sum += $item['quantity'] * $discountPrice;
                        }
                        $sum = formatPrice($sum);
                        echo '<td class="sizing-right-money"><span>' . e($sum) . '</span>đ</td>';?>
                    </tr>
                </table>
                <div class="cart-content-right-button">
                    <input type="button" value="Đặt Hàng" class="btn--black" onclick="truyenquathanhtoan(<?php echo $check; ?>);">
                </div>
            </div>
        </div>
    </div>
</section>
<?php
loadFooter();
?>
