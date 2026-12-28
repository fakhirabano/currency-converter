<?php

include_once __DIR__ . '/../api/config/Config.php';
include_once __DIR__ . '/../api/config/Database.php';

try {
    $config = Api\config\Config::load();
    $conn = (new Api\config\Database($config))->getServerConnection();

    $dbname = str_replace('`', '', $config['db_name']);
    $conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $conn->select_db($dbname);

    // DECIMAL stores exact amounts. FLOAT would round them.
    $conn->query("CREATE TABLE IF NOT EXISTS currency_conversion (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        src_currency CHAR(3) NOT NULL,
        tar_currency CHAR(3) NOT NULL,
        amount DECIMAL(18,6) NOT NULL,
        result DECIMAL(18,6) NOT NULL
    )");

    echo "The database and table are ready.\n";
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "The migration failed. Check config.php and the server log.\n";
}
