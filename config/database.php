<?php


define('DB_HOST', getenv('SIPEDO1_DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('SIPEDO1_DB_USER') ?: 'root');
define('DB_PASS', getenv('SIPEDO1_DB_PASSWORD') ?: '');
define('DB_NAME', getenv('SIPEDO1_DB_NAME') ?: 'sipedo1');

function db() {
    static $conn = null;
    static $failed = false;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    if ($failed) {
        return null;
    }


    if (!extension_loaded('mysqli') || !function_exists('mysqli_report') || !class_exists('mysqli')) {
        $failed = true;
        return null;
    }

    @mysqli_report(MYSQLI_REPORT_OFF);

    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_errno) {
        $failed = true;
        $conn = null;
        return null;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn->set_charset('utf8mb4');
    return $conn;
}

function db_ready() {
    $conn = db();

    if (!$conn) {
        return false;
    }

    $res = @$conn->query("SHOW TABLES LIKE 'users'");
    return $res && $res->num_rows > 0;
}
