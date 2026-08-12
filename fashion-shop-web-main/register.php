<?php
    require_once('site.php');
    loadHeader();
    echo '<link rel="stylesheet" href="style/base.css">
        <link rel="stylesheet" href="style/register.css"/>
        <script defer src="js/register.js"></script>">';
    loadMenu();

    if(isset($_POST['btn-register']))
    {
        require 'connect_db.php';
        require_once 'function/security.php';

        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $repassword = isset($_POST['re-password']) ? $_POST['re-password'] : '';
        $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
        $currentaddress = isset($_POST['current-address']) ? trim($_POST['current-address']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phonenumber = isset($_POST['phone-number']) ? trim($_POST['phone-number']) : '';
        $shippingaddress = isset($_POST['shipping-address']) ? trim($_POST['shipping-address']) : '';

        $errors = array();
        if (!preg_match('/^[A-Za-z0-9]{5,20}$/', $username)) {
            $errors[] = 'Tên tài khoản bao gồm 5-20 kí tự, chỉ chứa A-Z, a-z, 0-9';
        }
        if (!preg_match('/^[A-Za-z0-9]{5,20}$/', $password)) {
            $errors[] = 'Mật khẩu bao gồm 5-20 kí tự, chỉ chứa A-Z, a-z, 0-9';
        }
        if ($password !== $repassword) {
            $errors[] = 'Mật khẩu nhập lại không khớp';
        }
        if ($fullname === '' || mb_strlen($fullname) > 50) {
            $errors[] = 'Họ tên không hợp lệ';
        }
        if ($currentaddress === '' || $shippingaddress === '') {
            $errors[] = 'Địa chỉ không được để trống';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 50) {
            $errors[] = 'Email không hợp lệ';
        }
        if (!preg_match('/^0[0-9]{9}$/', $phonenumber)) {
            $errors[] = 'Số điện thoại bao gồm 10 chữ số bắt đầu bằng số 0';
        }

        if (!empty($errors)) {
            echo '<script>alert(' . json_encode(implode("\n", $errors)) . '); history.back();</script>';
            exit();
        }

        $stmt = $conn->prepare('SELECT username FROM account WHERE username = ? OR email = ? OR phone_number = ? LIMIT 1');
        $stmt->bind_param('sss', $username, $email, $phonenumber);
        $stmt->execute();
        $taken = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if ($taken) {
            echo '<script>alert("Tên đăng ký, email hoặc số điện thoại đã được sử dụng!"); history.back();</script>';
        } else {
            $hash = hashPassword($password);
            $stmt = $conn->prepare('INSERT INTO account (username, password, account_type, fullname, current_address, email, phone_number, shipping_address)
                VALUES (?, ?, FALSE, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssss', $username, $hash, $fullname, $currentaddress, $email, $phonenumber, $shippingaddress);
            $stmt->execute();
            $stmt->close();
            echo '<script>alert("Đăng ký thành công!"); window.location="login.php";</script>';
            exit();
        }
    }
?>

<section>
    <form method="post" action="" class="register" onsubmit="return validateForm();">
        <div class="account__detail">
            <h2>Tài khoản</h2>
            <div class="form-group">
                <label for="username">Tên tài khoản: </label>
                <input type="text" name="username" id="username" title="Bao gồm 5-20 kí tự, chỉ chứa A-Z, a-z, 0-9">
                <span class="form-message"></span>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu: </label>
                <input type="password" name="password" id="password" title="Bao gồm 5-20 kí tự, chỉ chứa A-Z, a-z, 0-9">
                <span class="form-message"></span>
            </div>
            <div class="form-group">
                <label for="re-password">Nhập lại mật khẩu: </label>
                <input type="password" name="re-password" id="re-password">
                <span class="form-message"></span>
            </div>
        </div>
        <div class="user__detail">
            <h2>Thông tin</h2>
            <div class="form-group">
                <label for="fullname">Họ tên: </label>
                <input type="text" name="fullname" id="fullname">
                <span class="form-message"></span>
            </div>
            <div class="form-group">
                <label for="current-address">Chỗ ở hiện tại: </label>
                <textarea name="current-address" id="current-address"></textarea>
                <span class="form-message"></span>
            </div>
            <div class="form-group">
                <label for="email">Email: </label>
                <input type="email" name="email" id="email">
                <span class="form-message"></span>
            </div>
            <div class="form-group">
                <label for="phone-number">Số điện thoại: </label>
                <input type="tel" name="phone-number" id="phone-number" title=
                "Số điện thoại bao gồm 10 chữ số bắt đầu bằng số 0">
                <span class="form-message"></span>
            </div>
            <span class="form-message"></span>
            <div class="form-group">
                <label for="shipping-address">Địa chỉ giao hàng: </label>
                <textarea name="shipping-address" id="shipping-address"></textarea>
                <span class="form-message"></span>
            </div>
            <div class="form-group">
                <button type="submit" name="btn-register" id="btn-register" class="btn btn--black" >Đăng Ký</button>
            </div>
        </div>
    </form>
</section>
<?php
    loadFooter();
?>
