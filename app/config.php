<?php
$server = "localhost";
$user = "root";
$pwd = "";
$db = "dbloteria";

$URL = "http://localhost/sistemaloteria.com/";

date_default_timezone_set("America/El_Salvador");
$fechaHora = date("Y-m-d H:i:s");

define("PAYPAL_CLIENT_ID", "AckhI22wcwse2w3ojT5KEkmgtIh5JUJdEBPUxcNq5E9YUf2wYqfscBZSpK1VytGSFwxTjPH-rcjspAmJ");
define("PAYPAL_SECRET", "EJGGtOn2flQjNgaW71mBLmaSsvy7NKcFRfM5Fr-L74Y8PKiys7F_oU7T9gheERDZYf1rTY_F7Xg_8V-L");
define("PAYPAL_SANDBOX", TRUE);
define("PRODUCTS_CURRENCY", "USD");


try {
    $dsn = "mysql:host =$server;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pwd);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "error en conexion " . $e->getMessage();
    die();
}
