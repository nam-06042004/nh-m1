<?php
require_once 'site.php';
require 'connect_db.php';
require_once 'function/security.php';
if (!empty($_POST['username']) && !empty($_POST['password_cu']) && !empty($_POST['password_moi'])) {
	$sessionUser = requireLogin();
	$username = $_POST['username'];
	$password_cu = $_POST['password_cu'];
	$password_moi = $_POST['password_moi'];
	$stmt = $conn->prepare('SELECT account_type, password FROM account WHERE username = ? LIMIT 1');
	$stmt->bind_param('s', $username);
	$stmt->execute();
	$account = $stmt->get_result()->fetch_assoc();
	$stmt->close();
	$valid = $username === $sessionUser
		&& $account !== null
		&& verifyPassword($password_cu, $account['password'])
		&& preg_match('/^[A-Za-z0-9]{5,20}$/', $password_moi);
	if ($valid) {
		$hash = hashPassword($password_moi);
		$stmt = $conn->prepare('UPDATE account SET password = ? WHERE username = ?');
		$stmt->bind_param('ss', $hash, $username);
		$stmt->execute();
		$stmt->close();
		$type = (int) $account['account_type'];
		echo "<script>
                    alert('Đổi mật khẩu thành công!');
                    if ($type == 0) {
                        window.location.href = 'index.php';
                    } else {
                        window.location.href = 'admin/index_admin.php';
                    }
                </script>";
	} else {
		echo "<script>
                    alert('Sai tài khoản hoặc mật khẩu cũ! Vui lòng nhập lại');
                    history.back();
                </script>";
		unset($_POST);
	}
}
loadHeader();
echo '<link rel="stylesheet" href="style/change-pwd.css"/>';
loadMenu();
?>

<section>
    <form method="post" action="" class="doimk" accept-charset="ASCII">
        <h2 class="ten">Đổi Mật Khẩu</h2>
        <label for="username">Tài khoản:</label>
        <input type="text" name="username" id="username" required>
        <label for="password_cu">Mật khẩu cũ:</label>
        <input type="password" name="password_cu" id="password_cu" required/>
        <label for="password_moi">Mật khẩu mới:</label>
        <input type="password" id="password_moi" name="password_moi" required/>
        <button type="submit" class="btn--black">Lưu Thay Đổi</button>
    </form>
</section>
<?php
loadFooter();
?>
