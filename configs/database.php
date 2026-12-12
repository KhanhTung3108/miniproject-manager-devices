<?php

define('_DRIVER', 'mysql');
define('_HOST', 'localhost');
define('_DB', 'manager_devices');
define('_USER', 'root');
define('_PASSWORD', '');

function connect() {
    try {
        $options = [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        $conn = new PDO( _DRIVER . ':host=' . _HOST . ';dbname=' . _DB,  _USER, _PASSWORD, $options );

        return $conn;

    } catch (PDOException $ex) {
        die('Lỗi kết nối database: ' . $ex->getMessage());
    }
}

$conn = connect();
