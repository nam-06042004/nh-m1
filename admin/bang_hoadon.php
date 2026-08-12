
<?php
    require_once('../connect_db.php');
    require_once('function/load-object.php');
    echo '<table class="table">
    <tr class="header-text-cthd text">
        <td class="text-info text-infor1">Mã sản phẩm</td>
        <td class="text-info text-infor1">Kích thước</td>
        <td class="text-info text-infor1">Đơn giá</td>
        <td class="text-info text-infor1">Số lượng</td>
    </tr>';
    $id = $_POST['prod_id'];
    $sql = "SELECT `prod_id`,`size`,`price`,`quantity` FROM `order-detail`  where `order-detail`.`order_id`='" . $id . "'";
    renderQuery($conn, $sql, 'load_order_detail');
    echo '</table>';
?>
