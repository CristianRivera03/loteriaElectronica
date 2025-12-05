<?php
//FUNCIONES DEL SORTEO, ESPECIFICAMENTE LAS HORAS Y COMO FUNCIONARIA EL LIMITE DE CADA SORTEO Y ESTE SE COLOCARIAN AUTOMATICAMENTE

include_once("../../config.php");
date_default_timezone_set('America/El_Salvador');


function asegurar_sorteos_existentes($pdo) {
    $fechas = [date('Y-m-d'), date('Y-m-d', strtotime('+1 day'))];
    $horarios = ['11:00', '21:00'];

    foreach ($fechas as $fecha) {
        foreach ($horarios as $hora) {
            $stmt = $pdo->prepare("SELECT id FROM sorteos WHERE fecha_programada = ? AND horario = ?");
            $stmt->execute([$fecha, $hora]);
            
            if (!$stmt->fetch()) {
                // Inserta si no existe
                $sql = "INSERT INTO sorteos (fecha_programada, horario, estado) VALUES (?, ?, 'ABIERTO')";
                $pdo->prepare($sql)->execute([$fecha, $hora]);
            }
        }
    }
}


function obtener_proximo_sorteo($pdo) {
    asegurar_sorteos_existentes($pdo);

    $tiempo_limite = date('Y-m-d H:i:s', strtotime('+30 minutes'));

    $sql = "
        SELECT * FROM sorteos 
        WHERE estado = 'ABIERTO' 
        AND TIMESTAMP(fecha_programada, horario) > ?
        ORDER BY fecha_programada ASC, horario ASC 
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tiempo_limite]);
    
    return $stmt->fetch();
}
?>