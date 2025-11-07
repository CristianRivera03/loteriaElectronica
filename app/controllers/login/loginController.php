<?php

include_once ("../../config.php");

$login = isset($_POST["email"]) ? $_POST["email"] : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

$sql = "SELECT userName, email , userPassword FROM users WHERE email= ? OR userName= ?";

$stmt = mysqli_prepare($con , $sql);

mysqli_stmt_bind_param($stmt, "ss" , $login , $login);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$usuario = mysqli_fetch_assoc($resultado);

// echo json_encode($usuario);

if($usuario){
    if($password == $usuario["userPassword"]){

        echo "correcto";
        session_start();
        $_SESSION["usuario"] = $usuario["userName"];
        header("Location:".$URL."index.php");
    }else{
        echo "incorrecto culoos";
    }
}