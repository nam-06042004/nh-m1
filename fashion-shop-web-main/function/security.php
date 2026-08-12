<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    function isLegacyHash($stored) {
        return strlen($stored) === 32 && ctype_xdigit($stored);
    }

    function verifyPassword($password, $stored) {
        if (!is_string($stored) || $stored === '') {
            return false;
        }
        if (isLegacyHash($stored)) {
            return hash_equals($stored, md5($password));
        }
        return password_verify($password, $stored);
    }

    function upgradePasswordHash($conn, $username, $password, $stored) {
        if (!isLegacyHash($stored) && !password_needs_rehash($stored, PASSWORD_DEFAULT)) {
            return;
        }
        $hash = hashPassword($password);
        $stmt = $conn->prepare('UPDATE account SET password = ? WHERE username = ?');
        $stmt->bind_param('ss', $hash, $username);
        $stmt->execute();
        $stmt->close();
    }

    function startSessionIfNeeded() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    function currentUsername() {
        startSessionIfNeeded();
        return isset($_SESSION['username']) ? $_SESSION['username'] : null;
    }

    function requireLogin() {
        if (currentUsername() === null) {
            http_response_code(401);
            exit('Vui lòng đăng nhập trước!');
        }
        return $_SESSION['username'];
    }

    function isAdmin($conn, $username) {
        $stmt = $conn->prepare('SELECT account_type FROM account WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row !== null && $row['account_type'] != 0;
    }

    function requireAdmin($conn) {
        $username = currentUsername();
        if ($username === null || !isAdmin($conn, $username)) {
            http_response_code(403);
            exit('Không có quyền truy cập');
        }
        return $username;
    }
}
?>
