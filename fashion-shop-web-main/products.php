<?php
    require_once 'site.php';
    loadHeader();
    echo '<link rel="stylesheet" href="style/products.css">
    <script defer type="text/javascript" src="js/products.js"></script>';
    loadMenu();
    require_once 'function/price.php';
    require_once 'function/image.php';
    require_once 'function/security.php';

    $allowed_filters = array('prod_name', 'cate_id', 'promo_code');
    $allowed_sizes = array('s', 'm', 'x', 'l', 'xl');
    $allowed_fields = array('date_added', 'price');
    $allowed_sorts = array('asc', 'desc');

    if (empty($_GET['filter']) || empty($_GET['value']) || !in_array($_GET['filter'], $allowed_filters, true)) {
    	echo '<script>window.location.href = "./"</script>';
    	exit();
    }
    $filter = $_GET['filter'];
    $value = $_GET['value'];
    $size = !empty($_GET['size']) && in_array($_GET['size'], $allowed_sizes, true) ? $_GET['size'] : '';
    $field = !empty($_GET['field']) && in_array($_GET['field'], $allowed_fields, true) ? $_GET['field'] : '';
    $sort = !empty($_GET['sort']) && in_array(strtolower($_GET['sort']), $allowed_sorts, true) ? strtolower($_GET['sort']) : 'asc';
    $current_page = !empty($_GET['page']) && (int) $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
?>
<section class="products">
    <div class="products-top">
        <div class="products-top-left">
            <span class="filter-phrase"></span>
            <span class="keywords"></span>
            <span class="quantity"></span>
        </div>
        <form class="products-top-right" method="GET" onsubmit="removeUselessStuff();">
            <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
            <input type="hidden" name="value" value="<?php echo e($value); ?>">
            <select name="size" id="size">
                <option value="">Size</option>
                <option value="s" <?php if ($size === 's') echo 'selected'; ?>>S</option>
                <option value="m" <?php if ($size === 'm') echo 'selected'; ?>>M</option>
                <option value="l" <?php if ($size === 'l') echo 'selected'; ?>>L</option>
               <option value="xl" <?php if ($size === 'xl') echo 'selected'; ?>>XL</option>
            </select>
            <input type="hidden" name="field" value="<?php echo e($field); ?>">
            <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
            <select id="order">
                <option value="">Sắp xếp</option>
                <option value="date_added desc" <?php if ($field === 'date_added') echo 'selected'; ?>>Hàng mới về</option>
                <option value="price asc" <?php if ($field === 'price' && $sort === 'asc') echo 'selected'; ?>>Giá thấp đến cao</option>
                <option value="price desc" <?php if ($field === 'price' && $sort === 'desc') echo 'selected'; ?>>Giá cao đến thấp</option>
            </select>
            <button type="submit" id="btn-filter" class="btn--black">Lọc</button>
            <input type="hidden" name="page" value="<?php echo (int) $current_page; ?>">
        </form>
    </div>
    <div class="products-content">
        <?php
        require 'connect_db.php';
        $keywords = '';
        $params = array();
        $types = '';
        switch ($filter) {
            case 'prod_name':
                $where = "WHERE UPPER(A.prod_name) LIKE UPPER(?)";
                $params[] = '%' . $value . '%';
                $types .= 's';
                $keywords = $value;
                break;
            case 'cate_id':
                $cate_id = filter_var($value, FILTER_VALIDATE_INT);
                if ($cate_id === false) {
                    echo '<script>window.location.href = "./"</script>';
                    exit();
                }
                $stmt = $conn->prepare("SELECT cate_name FROM category WHERE cate_id = ? LIMIT 1");
                $stmt->bind_param('i', $cate_id);
                $stmt->execute();
                $keywords = $stmt->get_result()->fetch_array()[0];
                $stmt->close();
                $result = $conn->query("SELECT cate_id, parent_cate_id FROM category");
                $cate_list = $result->fetch_all(MYSQLI_ASSOC);
                require_once 'function/products.php';
                $cate_ID_arr = array_map('intval', getItAndAllSubCateIDs($cate_list, $cate_id));
                $cate_IDs = implode(', ', $cate_ID_arr);
                $where = "WHERE A.cate_id IN ($cate_IDs)";
                break;
            case 'promo_code':
                if ($value === 'all') {
                  $where = "WHERE B.promo_code IS NOT NULL";
                  $keywords = "Khuyến mãi";
                } else {
                    $stmt = $conn->prepare("SELECT promo_name FROM promotion WHERE promo_code = ? LIMIT 1");
                    $stmt->bind_param('s', $value);
                    $stmt->execute();
                    $keywords = $stmt->get_result()->fetch_array()[0];
                    $stmt->close();
                    $where = "WHERE A.promo_code = ?";
                    $params[] = $value;
                    $types .= 's';
                }
                break;
            default:
            $where = "WHERE 1";
            break;
        }
        $sql = "SELECT A.prod_id, cate_id, prod_name, price, quantity, date_added, promo_price, calc_unit FROM size AS C JOIN product AS A ON C.prod_id = A.prod_id LEFT JOIN promotion AS B ON A.promo_code = B.promo_code " . $where;
        if (!empty($size)) {
        $sql .= " AND C.$size > 0";
    }
    $runQuery = function ($conn, $sql, $types, $params) {
        $stmt = $conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return array($stmt, $stmt->get_result());
    };
    list($stmt, $result) = $runQuery($conn, $sql, $types, $params);
    $num_rows = $result->num_rows;
    $stmt->close();
    $prods_per_page = 20;
    $num_pages = ceil($num_rows / $prods_per_page);
    $beginning_prod = ($current_page - 1) * $prods_per_page;

    if (empty($field)) {
    	$sql .= " ORDER BY A.prod_id LIMIT $prods_per_page OFFSET $beginning_prod";
    } else {
    	$sql .= " ORDER BY $field $sort LIMIT $prods_per_page OFFSET $beginning_prod";
    }
    $filter_json = json_encode($filter);
    $keywords_json = json_encode($keywords);
    $num_rows_json = json_encode($num_rows);
    echo <<<FILTER_RESULT
        <script>
        let phrase = document.querySelector('.filter-phrase');
        let keywordsSpan = document.querySelector('.keywords');
        let quantity = document.querySelector('.quantity');
        let filter = $filter_json;
        let keywords = $keywords_json;

        if (filter === 'prod_name') {
            phrase.textContent = "Kết quả tìm kiếm";
            keywordsSpan.textContent = "'" + keywords + "'";
            } else {
                keywordsSpan.textContent = keywords;
            }
            quantity.textContent = ": " + $num_rows_json + " sản phẩm";
        </script>
    FILTER_RESULT;
        list($stmt, $result) = $runQuery($conn, $sql, $types, $params);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_array()) {
                $img_path = 'images/products/' . $row['prod_id'];
                $images = getImages($img_path);
                $prod_id = e($row[0]);
                $prod_name = e($row[2]);
                echo <<<PROD_AVATAR_NAME
                <div class="product">
                    <div class="product__avatar" id="$prod_id">
                    <img src="$img_path/$images[0]" class="product__avatar--front">
                    <img src="$img_path/$images[1]" class="product__avatar--back">
                </div>
                <div class="product__name" title="$prod_name">$prod_name</div>
                PROD_AVATAR_NAME;

                $normal_price = formatPrice($row['price']);
                if ($row['promo_price'] !== null) {
                    $promo_price = $row['promo_price'];
                    $discounted_price = getPrice($row['price'], $promo_price, $row['calc_unit']);
                    $discounted_price = formatPrice($discounted_price);
                    $promo_price = formatPrice($promo_price);
                    $calc_unit = getCalcUnit($row['calc_unit']);
                    echo <<<PROD_PRICE
                        <div class="product__price">
                            <span>$discounted_price<span>đ</span></span>
                            <span class="price--normal">$normal_price<span>đ</span></span>
                            <span class="price--discount"> -$promo_price$calc_unit</span>
                        </div>
                    </div>
                    PROD_PRICE;
                } else {
                echo <<<PROD_PRICE
                    <div class="product__price">
                        <span>$normal_price<span>đ</span></span>
                    </div>
                </div>
                PROD_PRICE;
                }
         }
     }
     ?>
    </div>
    <div class="products-bottom">
        <?php
        $range = 2;
        $min = $current_page - $range;
        $max = $current_page + $range;
        $i = $min > 1 ? $min : 1;
        if ($max > $num_pages) {
           $max = $num_pages;
       }

       echo "<span data-value='1'><i class='fa-solid fa-angles-left'></i></span>";
       while ($i < $current_page) {
           echo "<span data-value='$i'>$i</span>";
           $i++;
       }
       echo "<span class='current-page'>$i</span>";
       $i++;
       while ($i <= $max) {
           echo "<span data-value='$i'>$i</span>";
           $i++;
       }
       echo "<span data-value='$num_pages'><i class='fa-solid fa-angles-right'></i></span>";
       ?>
    </div>
</section>
<?php
loadFooter();
?>
