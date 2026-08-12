<?php
    require_once('site.php');
    loadHeader();
    if (isset($_POST['username']) && isset($_POST['password'])) {
        require_once('connect_db.php');
        require_once('function/security.php');
        $username = $_POST['username'];
        $password = $_POST['password'];
        $stmt = $conn->prepare('SELECT password, account_type FROM account WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($row !== null && verifyPassword($password, $row['password']))
        {
            upgradePasswordHash($conn, $username, $password, $row['password']);
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
             if ($row['account_type'] == 0) {
                header('location: ./');
                exit();
            } else {
                header('location: admin/index.php');
                exit();
            }
        } else {
            echo "<script>
                    history.back();
                    alert('Sai tên đăng nhập hoặc mật khẩu!');
                </script>";
            unset($_POST);
            exit();
        }
    }
    
    echo '<link rel="stylesheet" href="style/login.css">';
    loadMenu();
?>
<section>
    <form method="POST" class="dangnhap" accept-charset="ASCII">
        <h2>Đăng Nhập</h2>
        <div class="form-group">
            <label for="username">Tài khoản:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required/>
        </div>
        <div class="btdangnhap"><button type="submit" name="dangky" class="login btn--black">ĐĂNG NHẬP</button></div>
        <div class="btdangky">
            <button type="button" name="dangky" class="register btn--black" onclick="window.location.href='register.php';">ĐĂNG KÝ</button>
        </div>
    </form>
</section>
<?php
    loadFooter();
?>
