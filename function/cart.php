<?php
    require_once 'function/price.php';

    function isBuyNow() {
        return isset($_GET['prod_id']) && isset($_GET['size']);
    }

    function cartWhere($username) {
        $where = "WHERE cart.username='" . $username . "'";
        if (isBuyNow()) {
            $where .= " AND cart.prod_id='" . $_GET['prod_id'] . "' AND cart.size='" . $_GET['size'] . "' LIMIT 1";
        }
        return $where;
    }

    function cartQuery($conn, $fields, $username) {
        $sql = "SELECT $fields
                FROM cart JOIN product ON cart.prod_id = product.prod_id
                LEFT JOIN promotion ON product.promo_code = promotion.promo_code "
                . cartWhere($username);
        return $conn->query($sql);
    }

    function cartTotal($rows) {
        $sum = 0;
        foreach ($rows as $item) {
            $sum += $item['quantity'] * getPrice($item['price'], $item['promo_price'], $item['calc_unit']);
        }
        return $sum;
    }
?>
