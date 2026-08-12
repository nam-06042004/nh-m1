
<?php
    require_once(__DIR__ . '/../connect_db.php');
    require_once(__DIR__ . '/../function/security.php');
    require_once(__DIR__ . '/../function/price.php');
    requireAdmin($conn);
    $id = isset($_POST['prod_id']) ? filter_var($_POST['prod_id'], FILTER_VALIDATE_INT) : false;
    if ($id === false) {
        http_response_code(400);
        exit();
    }
    echo '<table class="table">
    <tr class="header-text-cthd text">
        <td class="text-info text-infor1">Mã sản phẩm</td>
        <td class="text-info text-infor1">Kích thước</td>
        <td class="text-info text-infor1">Đơn giá</td>
        <td class="text-info text-infor1">Số lượng</td>
    </tr>';
    update_number($id, $conn);

    function update_number($id, $conn){
    $stmt = $conn->prepare("SELECT `prod_id`,`size`,`price`,`quantity` FROM `order-detail` where `order-detail`.`order_id` = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
       while($row = $result->fetch_array(MYSQLI_ASSOC)){
        echo '
        <tr class="text text1">
            <td class="text-info">'.e($row['prod_id']).'</td>
            <td class="text-info size">'.e($row['size']).'</td>
            <td class="text-info">'.formatPrice($row['price']).'đ</td>
            <td class="text-info">'.(int) $row['quantity'].'</td>
        </tr>';
    }
    $stmt->close();
    echo '</table>';
    }
?>
