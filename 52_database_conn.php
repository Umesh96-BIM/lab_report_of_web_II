<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "college";

try {
    $connection = new mysqli($servername, $username, $password);
    if ($connection->connect_errno != 0) {
        throw new Exception('Database connection error: ' . $connection->connect_error);
    }
    echo 'Connection Successful<br>';

    $sql = "CREATE DATABASE IF NOT EXISTS `$dbname`";
    if ($connection->query($sql)) {
        echo 'Database Created Successfully';
    } else {
        throw new Exception('Database not created: ' . $connection->error);
    }

    $connection->close();
} catch (Exception $ex) {
    die($ex->getMessage());
}