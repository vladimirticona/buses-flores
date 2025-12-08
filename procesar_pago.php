<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viaje_id = intval($_POST['viaje_id']);
    $metodo_pago = $conexion->real_escape_string($_POST['metodo_pago']);
    $monto_total = floatval($_POST['monto_total']);
    
    if (!isset($_SESSION['asientos_seleccionados']) || empty($_SESSION['asientos_seleccionados'])) {
        header('Location: index.php');
        exit;
    }
    
    // FILTRAR SOLO LOS ASIENTOS DEL VIAJE ACTUAL (DOBLE VERIFICACIÓN)
    $asientosProcesar = [];
    foreach ($_SESSION['asientos_seleccionados'] as $id => $asiento) {
        if (is_array($asiento) && isset($asiento['viaje_id']) && $asiento['viaje_id'] == $viaje_id) {
            $asientosProcesar[$id] = $asiento;
        }
    }
    
    if (empty($asientosProcesar)) {
        header('Location: seleccionar_asientos.php?viaje_id=' . $viaje_id);
        exit;
    }
    
    $conexion->begin_transaction();
    
    try {
        $asientosRegistrados = [];
        $pasajerosRegistrados = [];
        
        foreach ($asientosProcesar as $asientoId => $asiento) {
            $pasajero = $asiento['pasajero'];
            
            $queryPasajero = "
                INSERT INTO pasajeros (tipo_documento, numero_documento, nombres, apellido_paterno, 
                                      apellido_materno, fecha_nacimiento, genero, telefono, email)
                VALUES ('" . $conexion->real_escape_string($pasajero['tipo_documento']) . "',
                        '" . $conexion->real_escape_string($pasajero['numero_documento']) . "',
                        '" . $conexion->real_escape_string($pasajero['nombres']) . "',
                        '" . $conexion->real_escape_string($pasajero['apellido_paterno']) . "',
                        '" . $conexion->real_escape_string($pasajero['apellido_materno']) . "',
                        '" . $pasajero['fecha_nacimiento'] . "',
                        '" . $conexion->real_escape_string($pasajero['genero']) . "',
                        '" . $conexion->real_escape_string($pasajero['telefono']) . "',
                        '" . $conexion->real_escape_string($pasajero['email']) . "')
                ON DUPLICATE KEY UPDATE 
                    nombres = VALUES(nombres),
                    apellido_paterno = VALUES(apellido_paterno),
                    apellido_materno = VALUES(apellido_materno),
                    fecha_nacimiento = VALUES(fecha_nacimiento),
                    genero = VALUES(genero),
                    telefono = VALUES(telefono),
                    email = VALUES(email)
            ";
            
            $conexion->query($queryPasajero);
            $pasajero_id = $conexion->insert_id;
            
            if ($pasajero_id == 0) {
                $queryBuscar = "SELECT id FROM pasajeros WHERE numero_documento = '" . 
                               $conexion->real_escape_string($pasajero['numero_documento']) . "'";
                $result = $conexion->query($queryBuscar);
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $pasajero_id = $row['id'];
                }
            }
            
            $queryReserva = "
                INSERT INTO reservas (viaje_id, pasajero_id, asiento_id, precio, estado, metodo_pago)
                VALUES ($viaje_id, $pasajero_id, $asientoId, " . $asiento['precio'] . ", 
                       'completada', '$metodo_pago')
            ";
            
            $conexion->query($queryReserva);
            $reserva_id = $conexion->insert_id;
            
            $queryActualizarAsiento = "UPDATE asientos SET estado = 'ocupado' WHERE id = $asientoId AND viaje_id = $viaje_id";
            $conexion->query($queryActualizarAsiento);
            
            $pasajerosRegistrados[] = [
                'reserva_id' => $reserva_id,
                'pasajero' => $pasajero['nombres'] . ' ' . $pasajero['apellido_paterno'],
                'documento' => $pasajero['tipo_documento'] . ' ' . $pasajero['numero_documento'],
                'asiento' => $asiento['numero'] . ' (' . $asiento['piso'] . ' Piso)',
                'precio' => $asiento['precio']
            ];
        }
        
        $conexion->commit();
        
        $_SESSION['compra_completada'] = [
            'viaje_id' => $viaje_id,
            'metodo_pago' => $metodo_pago,
            'monto_total' => $monto_total,
            'pasajeros' => $pasajerosRegistrados,
            'fecha_compra' => date('Y-m-d H:i:s')
        ];
        
        // LIMPIAR COMPLETAMENTE LA SESIÓN
        unset($_SESSION['asientos_seleccionados']);
        unset($_SESSION['viaje_id']);
        unset($_SESSION['viaje_actual']);
        
        // También destruir la sesión si es necesario
        if (empty($_SESSION)) {
            session_destroy();
        }
        
        header('Location: compra_completada.php');
        exit;
        
    } catch (Exception $e) {
        $conexion->rollback();
        echo "Error al procesar el pago: " . $e->getMessage();
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>