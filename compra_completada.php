<?php
session_start();
include 'config.php';

if (!isset($_SESSION['compra_completada'])) {
    header('Location: index.php');
    exit;
}

$compra = $_SESSION['compra_completada'];
$viaje_id = $compra['viaje_id'];

$queryViaje = "
    SELECT v.*, b.modelo, c1.nombre as origen, c2.nombre as destino
    FROM viajes v
    JOIN buses b ON v.bus_id = b.id
    JOIN rutas r ON v.ruta_id = r.id
    JOIN ciudades c1 ON r.ciudad_origen_id = c1.id
    JOIN ciudades c2 ON r.ciudad_destino_id = c2.id
    WHERE v.id = $viaje_id
";
$viaje = $conexion->query($queryViaje)->fetch_assoc();

$metodosPago = [
    'visa' => 'Tarjeta VISA',
    'mastercard' => 'Tarjeta Mastercard',
    'yape' => 'Yape',
    'plin' => 'Plin',
    'efectivo' => 'Pago en Efectivo',
    'transferencia' => 'Transferencia Bancaria'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Completada - Flores</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.4);
        }
        .header-exito {
            background: #4CAF50;
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .icono-exito {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .titulo-exito {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .subtitulo-exito {
            font-size: 18px;
            opacity: 0.9;
        }
        .contenido {
            padding: 30px;
        }
        .info-section {
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }
        .info-titulo {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .info-label {
            color: #666;
        }
        .info-valor {
            font-weight: bold;
            color: #333;
        }
        .pasajeros-lista {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .pasajero-item {
            background: white;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 3px solid #4CAF50;
            font-size: 13px;
        }
        .codigo-reserva {
            background: #ff9800;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .botones {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
        }
        .btn-imprimir {
            background: #2196F3;
            color: white;
        }
        .btn-imprimir:hover {
            background: #0b7dda;
        }
        .btn-inicio {
            background: #4CAF50;
            color: white;
        }
        .btn-inicio:hover {
            background: #45a049;
        }
        .instrucciones {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
            font-size: 13px;
            line-height: 1.6;
        }
        .instrucciones h4 {
            color: #4CAF50;
            margin-bottom: 10px;
        }
        @media print {
            .botones, .btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-exito">
            <div class="icono-exito">OK</div>
            <div class="titulo-exito">COMPRA COMPLETADA!</div>
            <div class="subtitulo-exito">Tu reserva ha sido confirmada exitosamente</div>
        </div>
        
        <div class="contenido">
            <div class="info-section">
                <div class="info-titulo">INFORMACION DE VIAJE</div>
                <div class="info-item">
                    <span class="info-label">Ruta:</span>
                    <span class="info-valor"><?= htmlspecialchars($viaje['origen']) ?> - <?= htmlspecialchars($viaje['destino']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha:</span>
                    <span class="info-valor"><?= $viaje['fecha'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Hora de Salida:</span>
                    <span class="info-valor"><?= substr($viaje['hora_salida'], 0, 5) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Servicio:</span>
                    <span class="info-valor"><?= htmlspecialchars($viaje['modelo']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Punto de Embarque:</span>
                    <span class="info-valor"><?= htmlspecialchars($viaje['direccion_embarque']) ?></span>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-titulo">DETALLES DE PAGO</div>
                <div class="info-item">
                    <span class="info-label">Metodo de Pago:</span>
                    <span class="info-valor"><?= $metodosPago[$compra['metodo_pago']] ?? $compra['metodo_pago'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha de Compra:</span>
                    <span class="info-valor"><?= date('d/m/Y H:i', strtotime($compra['fecha_compra'])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Monto Total:</span>
                    <span class="info-valor" style="color: #4CAF50; font-size: 18px;">S/ <?= number_format($compra['monto_total'], 2) ?></span>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-titulo">PASAJEROS</div>
                <div class="pasajeros-lista">
                    <?php foreach ($compra['pasajeros'] as $pasajero): ?>
                    <div class="pasajero-item">
                        <strong><?= $pasajero['pasajero'] ?></strong><br>
                        <?= $pasajero['documento'] ?> | Asiento: <?= $pasajero['asiento'] ?><br>
                        Precio: S/ <?= number_format($pasajero['precio'], 2) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="codigo-reserva">
                CODIGO DE RESERVA: FL-<?= str_pad($viaje_id, 6, '0', STR_PAD_LEFT) ?><?= date('dmY') ?>
            </div>
            
            <div class="instrucciones">
                <h4>INSTRUCCIONES IMPORTANTES</h4>
                <p>1. Presente este comprobante o el codigo de reserva al momento del embarque.</p>
                <p>2. Llegue al punto de embarque 30 minutos antes de la hora de salida.</p>
                <p>3. Los pasajeros deben presentar su documento de identidad original.</p>
                <p>4. Para cambios o cancelaciones, comuniquese al (01) 4800725.</p>
            </div>
            
            <div class="botones">
                <button class="btn btn-imprimir" onclick="window.print()">Imprimir Comprobante</button>
                <a href="index.php" class="btn btn-inicio">Volver al Inicio</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
unset($_SESSION['compra_completada']);
?>