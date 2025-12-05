<?php
// app/controllers/payments/procesar_recarga.php

// Asegúrate de que esta ruta apunte correctamente a tu config.php
include('../../config.php'); 
session_start();

// Leer los datos JSON enviados por PayPal/JS
$json = file_get_contents('php://input');
$datos = json_decode($json, true);

// CAMBIO PRINCIPAL: Verificamos si existe 'userName' en la sesión
if (isset($datos['detalles']) && isset($_SESSION['userName'])) {
    
    $detalles = $datos['detalles'];
    $monto = $detalles['purchase_units'][0]['amount']['value'];
    $orderId = $detalles['id'];
    $status = $detalles['status'];
    
    // Tomamos el nombre de usuario de la sesión activa
    $usuario_sesion = $_SESSION['userName'];

    if ($status === 'COMPLETED') {
        try {
            // 1. Obtener datos del usuario usando el userName
            $stmtUser = $pdo->prepare("SELECT usrId, fullName, email FROM users WHERE userName = :user LIMIT 1");
            $stmtUser->execute([':user' => $usuario_sesion]);
            $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
            
            if($user){
                $userId = $user['usrId'];
                $userFullName = $user['fullName'];
                $userEmail = $user['email']; // Obtenemos el email de la BD para el registro

                // 2. Insertar la transacción en el historial
                $sqlInsert = "INSERT INTO transactions 
                              (order_id, transaction_id, user_id, user_email, user_name, amount, currency, raw_response, created_at) 
                              VALUES 
                              (:oid, :tid, :uid, :uemail, :uname, :amount, 'USD', :raw, NOW())";
                
                $stmtInsert = $pdo->prepare($sqlInsert);
                $stmtInsert->execute([
                    ':oid' => $orderId,
                    ':tid' => $detalles['purchase_units'][0]['payments']['captures'][0]['id'] ?? $orderId,
                    ':uid' => $userId,
                    ':uemail' => $userEmail,
                    ':uname' => $userFullName,
                    ':amount' => $monto,
                    ':raw' => $json
                ]);

                // 3. Actualizar el saldo del usuario (Sumar al saldo actual)
                $sqlUpdate = "UPDATE users SET balance = balance + :monto WHERE usrId = :uid";
                $stmtUpdate = $pdo->prepare($sqlUpdate);
                $stmtUpdate->execute([
                    ':monto' => $monto, 
                    ':uid' => $userId
                ]);

                echo json_encode(['ok' => true, 'msg' => 'Recarga exitosa']);
            } else {
                echo json_encode(['ok' => false, 'msg' => 'Usuario no encontrado en BD']);
            }

        } catch (Exception $e) {
            echo json_encode(['ok' => false, 'msg' => 'Error SQL: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['ok' => false, 'msg' => 'El pago no fue completado (Status: ' . $status . ')']);
    }
} else {
    // Esto es lo que veías antes. Ahora imprimirá qué variable falta si falla.
    $debug = "Faltan datos. ";
    if(!isset($datos['detalles'])) $debug .= "No llegó JSON de PayPal. ";
    if(!isset($_SESSION['userName'])) $debug .= "No hay sesión de usuario activa.";
    
    echo json_encode(['ok' => false, 'msg' => $debug]);
}
?>