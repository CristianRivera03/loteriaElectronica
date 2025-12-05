<?php

include("../../config.php");

$fullName = $_POST["fullName"];
$userName = $_POST["userName"];
$email = $_POST["email"];
$userPassword = $_POST["password"];
$password_repeat = $_POST["password-repeat"];

if ($userPassword == $password_repeat) {
    $userPassword = password_hash($userPassword, PASSWORD_DEFAULT);

    $sentencia = $pdo->prepare("INSERT INTO users 
(fullName, email, userName, userPassword)
VALUES(:fullName, :email, :userName, :userPassword)
");

    $sentencia->bindParam('fullName', $fullName);
    $sentencia->bindParam('userName', $userName);
    $sentencia->bindParam('email', $email);
    $sentencia->bindParam('userPassword', $userPassword);


    $sentencia->execute();
} else {
    echo "Las contraseñas no son iguales";
}
