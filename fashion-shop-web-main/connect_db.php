<?php
    $db_host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
    $db_user = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
    $db_password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
    $db_name = getenv('DB_NAME') !== false ? getenv('DB_NAME') : '6aesn';

    $conn = @new mysqli($db_host, $db_user, $db_password, $db_name);
    if ($conn->connect_error) {
        error_log('Database connection failed: ' . $conn->connect_error);
        http_response_code(500);
        exit('Không thể kết nối cơ sở dữ liệu');
    }
    $conn->set_charset('utf8');
?>
