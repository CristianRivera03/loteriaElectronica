<?php 


  $sql_usuarios = "SELECT * FROM users";
  $query_usuarios = $pdo->prepare($sql_usuarios);
  $query_usuarios->execute();
  $data_users = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);




?>