<?php

$host = "localhost";
$db_name = "chronolock_db";
$username = "root";
$password = "";

try {

    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);


    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {

    echo "veri tabanı bağlantı hatası: " . $e->getMessage();
    die();
}
