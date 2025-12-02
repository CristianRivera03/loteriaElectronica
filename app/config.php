<?php
$server = "localhost";
$user = "root";
$pwd = "";
$db = "dbloteria";

$URL = "http://localhost/sistemaloteria.com/";


try{
    $dsn = "mysql:host =$server;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn,$user,$pwd);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}catch(PDOException $e){
    echo "error en conexion " . $e->getMessage();
    die();
}