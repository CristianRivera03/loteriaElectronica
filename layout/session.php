<?php

include(__DIR__ . '/../app/config.php');
session_start();
if (isset($_SESSION["userName"])) {
  // echo "si existe sesion";
  $name_sesion = $_SESSION["userName"];
  $sql = "SELECT * FROM users WHERE userName ='$name_sesion'";
  $query = $pdo->prepare($sql);
  $query->execute();
  $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
  foreach ($usuarios as $usuario) {
    $nombre_sesion = $usuario["fullName"];
    $balance_sesion = $usuario["balance"];
  }
} else {
  header("Location:" . $URL . "login");
}
?>
