<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viaje_id = $_POST['viaje_id'];
    $pasajeros = $_POST['pasajero'];
    $asiento_ids = $_POST['asiento_id'];
    $asiento_precios = $_POST['asiento_precio'];
    
    $conexion->begin_transaction();
    
    try {
        $asientosRegistrados = [];
        $totalCompra = 0;
        
        foreach($pasajeros as $asientoId => $pasajero) {
            $tipo_doc = $conexion->real_escape_string($pasajero['tipo_documento']);
            $num_doc = $conexion->real_escape_string($pasajero['numero_documento']);
            $nombres = $conexion->real_escape_string($pasajero['nombres']);
            $apat = $conexion->real_escape_string($pasajero['apellido_paterno']);
            $amat = $conexion->real_escape_string($pasajero['apellido_materno']);
            $fnac = $pasajero['fecha_nacimiento'];
            $genero = $conexion->real_escape_string($pasajero['genero']);
            $tel = $conexion->real_escape_string($pasajero['telefono']);
            $email = $conexion->real_escape_string($pasajero['email']);
            $precio = $asiento_precios[$asientoId];
            
            $queryPasajero = "
                INSERT INTO pasajeros (tipo_documento, numero_documento, nombres, apellido_paterno, apellido_materno, fecha_nacimiento, genero, telefono, email)
                VALUES ('$tipo_doc', '$num_doc', '$nombres', '$apat', '$amat', '$fnac', '$genero', '$tel', '$email')
                ON DUPLICATE KEY UPDATE email=email
            ";
            
            $conexion->query($queryPasajero);
            $pasajero_id = $conexion->insert_id;
            
            if($pasajero_id == 0) {
                $queryBuscar = "SELECT id FROM pasajeros WHERE numero_documento = '$num_doc'";
                $result = $conexion->query($queryBuscar);
                $row = $result->fetch_assoc();
                $pasajero_id = $row['id'];
            }
            
            $queryReserva = "
                INSERT INTO reservas (viaje_id, pasajero_id, asiento_id, precio, estado)
                VALUES ($viaje_id, $pasajero_id, $asientoId, $precio, 'completada')
            ";
            
            $conexion->query($queryReserva);
            
            $queryActualizarAsiento = "UPDATE asientos SET estado = 'ocupado' WHERE id = $asientoId";
            $conexion->query($queryActualizarAsiento);
            
            $totalCompra += $precio;
            $asientosRegistrados[] = [
                'numero' => $_POST['asiento_numero'][$asientoId],
                'piso' => $_POST['asiento_piso'][$asientoId],
                'pasajero' => $nombres . ' ' . $apat,
                'precio' => $precio
            ];
        }
        
        $conexion->commit();
        
        $viajeQuery = "
            SELECT v.*, c1.nombre as origen, c2.nombre as destino, b.modelo
            FROM viajes v
            JOIN rutas r ON v.ruta_id = r.id
            JOIN buses b ON v.bus_id = b.id
            JOIN ciudades c1 ON r.ciudad_origen_id = c1.id
            JOIN ciudades c2 ON r.ciudad_destino_id = c2.id
            WHERE v.id = $viaje_id
        ";
        $viaje = $conexion->query($viajeQuery)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Completada</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .exito {
            background: #4CAF50;
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .exito h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .info-compra {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: left;
        }
        .info-seccion {
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
        }
        .info-seccion:last-child {
            border-bottom: none;
        }
        .info-titulo {
            font-weight: bold;
            color: #ff9800;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .info-item {
            font-size: 13px;
            margin-bottom: 5px;
            color: #333;
        }
        .asiento-item {
            background: #fff;
            padding: 10px;
            margin-bottom: 8px;
            border-left: 3px solid #ff9800;
            border-radius: 3px;
            font-size: 13px;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            color: #ff9800;
            text-align: right;
            margin-top: 15px;
        }
        .botones {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }
        .btn-primary {
            background: #ff9800;
            color: white;
        }
        .btn-primary:hover {
            background: #f57c00;
        }
        .btn-secondary {
            background: #ddd;
            color: #333;
        }
        .btn-secondary:hover {
            background: #bbb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="exito">
            <h1>✓ ¡COMPRA COMPLETADA!</h1>
            <p>Tu reserva ha sido registrada exitosamente</p>
        </div>

        <div class="info-compra">
            <div class="info-seccion">
                <div class="info-titulo">INFORMACIÓN DE VIAJE</div>
                <div class="info-item"><strong>Ruta:</strong> <?= $viaje['origen'] ?> - <?= $viaje['destino'] ?></div>
                <div class="info-item"><strong>Fecha:</strong> <?= $viaje['fecha'] ?></div>
                <div class="info-item"><strong>Hora de Salida:</strong> <?= substr($viaje['hora_salida'], 0, 5) ?></div>
                <div class="info-item"><strong>Servicio:</strong> <?= $viaje['modelo'] ?></div>
                <div class="info-item"><strong>Punto de Embarque:</strong> <?= $viaje['direccion_embarque'] ?></div>
            </div>

            <div class="info-seccion">
                <div class="info-titulo">ASIENTOS RESERVADOS</div>
                <?php foreach($asientosRegistrados as $asiento): ?>
                    <div class="asiento-item">
                        <strong>Asiento <?= $asiento['numero'] ?> (<?= $asiento['piso'] ?>° Piso)</strong> - <?= $asiento['pasajero'] ?><br>
                        Precio: S/ <?= number_format($asiento['precio'], 2) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="total">TOTAL A PAGAR: S/ <?= number_format($totalCompra, 2) ?></div>
        </div>

        <div class="botones">
            <button class="btn btn-primary" onclick="window.print()">Imprimir Comprobante</button>
            <button class="btn btn-secondary" onclick="window.location.href='index.php'">Volver al Inicio</button>
        </div>
    </div>
</body>
</html>
<?php
    } catch (Exception $e) {
        $conexion->rollback();
        echo "Error al procesar la compra: " . $e->getMessage();
    }
}
?>