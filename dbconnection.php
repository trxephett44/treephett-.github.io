<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "mpmsdb";

try {
    $dbh = new PDO("mysql:host=$server;dbname=$database", $username, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection Error: " . $e->getMessage();
    exit;
}
?>