<?php
// WAMP dùng MySQL cục bộ. Compose truyền tên dịch vụ db qua DB_HOST.
define('HOST', getenv('DB_HOST') ?: 'localhost');
define('DATABASE', getenv('DB_NAME') ?: 'bookstore_vn');
define('USERNAME', getenv('DB_USER') ?: 'root');
define('PASSWORD', getenv('DB_PASSWORD') ?: '');

function ketNoi()
{
    // Image chạy riêng trên Render vẫn có danh mục sách của lab.
    if (getenv('DB_DRIVER') === 'sqlite') {
        $obj = new PDO('sqlite::memory:');
        $obj->exec(file_get_contents(__DIR__ . '/../database/bookstore.sql'));
        return $obj;
    }

    $port = getenv('DB_PORT') ?: '3306';
    $dsn = 'mysql:host=' . HOST . ';port=' . $port . ';dbname=' . DATABASE . ';charset=utf8mb4';
    return new PDO($dsn, USERNAME, PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
}
