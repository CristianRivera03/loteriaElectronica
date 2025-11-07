<?php
$server = "localhost";
$user = "root";
$pwd = "";
$db = "dbloteria";

$con = new mysqli($server , $user, $pwd , $db);

if($con){
    // echo "conexion exitosa";
}else{
    echo "no funko";
}

$URL = "http://localhost/sistemaloteria.com/";