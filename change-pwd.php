<?php
require_once 'site.php';
require 'connect_db.php';
require_once 'function/alert.php';
if (!empty($_POST['username']) && !empty($_POST['password_cu']) && !empty($_POST['password_moi'])) {
	$username = $_POST['username'];
	$password_cu = md5($_POST['password_cu']);
	$password_moi = md5($_POST['password_moi']);
	$sql = "SELECT account_type FROM account WHERE username ='" . $username . "' AND password ='" . $password_cu . "'";
	$row = mysqli_query($conn, $sql);
	$count = mysqli_num_rows($row);
	if ($count > 0) {
		$sql_update = mysqli_query($conn, "UPDATE account SET password ='" . $password_moi . "' WHERE username = '$username'");
		$type = $row->fetch_assoc()['account_type'];
		$target = $type == 0 ? 'index.php' : 'admin/index_admin.php';
		alertAndRedirect('Đổi mật khẩu thành công!', $target);
	} else {
		alertAndBack('Sai tài khoản hoặc mật khẩu cũ! Vui lòng nhập lại');
		unset($_POST);
	}
}
loadHeader();
loadAssets('change-pwd');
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
