<?php
session_start();

include_once("../../config.php");

// 1. Recibimos los datos
$email = $_POST["email"];
$password = $_POST["password"]; 

// 2. Preparamos la consulta con marcadores (:email) para seguridad real
// NOTA: Es mejor buscar solo por email y luego verificar la contraseña en PHP
$sql = "SELECT * FROM users WHERE email = :email AND userPassword = :password";

$query = $pdo->prepare($sql);

// 3. Ejecutamos pasando los valores reales
$query->execute([
    ':email' => $email,
    ':password' => $password
]);

// 4. Obtenemos el resultado (fetch en lugar de fetchAll porque solo buscas 1)
$usuario = $query->fetch(PDO::FETCH_ASSOC);

if ($usuario) {
    // Si $usuario tiene datos, significa que el login fue exitoso
    $_SESSION["userName"] = $usuario["userName"];
    // Mensaje opcional de éxito
    // $_SESSION["mensaje"] = "Bienvenido " . $usuario["userName"];
    header("Location: " . $URL . "index.php");
    exit();
} else {
    // Si $usuario es false, no se encontró nadie con ese email Y password
    $_SESSION["mensaje"] = "Datos incorrectos";
    header("Location: " . $URL . "login"); // Asegúrate de que la ruta sea correcta
    exit();
}
?>