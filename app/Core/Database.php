<?php

declare(strict_types=1);

function db(): mysqli
{
    static $mysqli;

    if ($mysqli instanceof mysqli) {
        return $mysqli;
    }

    $mysqli = new mysqli(
        $_ENV['DB_HOST'] ?? 'localhost',
        $_ENV['DB_USER'] ?? 'vnpt_quanninh_cuoc',
        $_ENV['DB_PASS'] ?? 'vnpt_quanninh_cuoc',
        $_ENV['DB_NAME'] ?? 'vnpt_quanninh_cuoc'
    );

    if ($mysqli->connect_errno) {
        http_response_code(500);
        exit('Lỗi kết nối CSDL: ' . $mysqli->connect_error);
    }

    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
