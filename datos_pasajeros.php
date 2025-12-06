<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viaje_id = intval($_POST['viaje_id']);
    $asientos = json_decode($_POST['asientos'], true);
    
    $_SESSION['viaje_id'] = $viaje_id;
    $_SESSION['asientos_seleccionados'] = $asientos;
    
    $viajeQuery = "
        SELECT v.*, r.precio_primer_piso, r.precio_segundo_piso,
               c1.nombre as origen, c2.nombre as destino, b.modelo
        FROM viajes v
        JOIN rutas r ON v.ruta_id = r.id
        JOIN buses b ON v.bus_id = b.id
        JOIN ciudades c1 ON r.ciudad_origen_id = c1.id
        JOIN ciudades c2 ON r.ciudad_destino_id = c2.id
        WHERE v.id = $viaje_id
    ";
    $viaje = $conexion->query($viajeQuery)->fetch_assoc();

    if (!$viaje) {
        header('Location: index.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de Pasajeros - Flores</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .info-viaje {
            background: #ff9800;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
            font-size: 13px;
            line-height: 1.6;
        }
        .contenido {
            display: flex;
            gap: 40px;
        }
        .formularios {
            flex: 1;
        }
        .panel-datos {
            width: 350px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            height: fit-content;
            background: #fafafa;
        }
        .formulario-pasajero {
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: white;
        }
        .formulario-titulo {
            font-weight: bold;
            margin-bottom: 15px;
            color: #ff9800;
            border-bottom: 2px solid #ff9800;
            padding-bottom: 10px;
            font-size: 14px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        .form-row.full {
            grid-template-columns: 1fr;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 12px;
            color: #333;
        }
        .form-group input,
        .form-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            font-family: Arial, sans-serif;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #ff9800;
            box-shadow: 0 0 5px rgba(255, 152, 0, 0.3);
        }
        .panel-titulo {
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 2px solid #ff9800;
            padding-bottom: 10px;
            font-size: 14px;
        }
        .asiento-item {
            background: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 3px;
            font-size: 12px;
            border-left: 3px solid #ff9800;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .total-resumen {
            border-top: 2px solid #ff9800;
            margin-top: 15px;
            padding-top: 15px;
        }
        .total-monto {
            font-weight: bold;
            text-align: right;
            font-size: 18px;
            color: #ff9800;
        }
        .botones {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn-pagar {
            background: #ff9800;
            color: white;
        }
        .btn-pagar:hover {
            background: #f57c00;
        }
        .btn-cancelar {
            background: #ddd;
            color: #333;
        }
        .btn-cancelar:hover {
            background: #bbb;
        }
        .requerido {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="info-viaje">
            <strong>Ruta:</strong> <?= htmlspecialchars($viaje['origen']) ?> - <?= htmlspecialchars($viaje['destino']) ?> | 
            <strong>Servicio:</strong> <?= htmlspecialchars($viaje['modelo']) ?> | 
            <strong>Hora Viaje:</strong> <?= substr($viaje['hora_salida'], 0, 5) ?> |
            <strong>Fecha:</strong> <?= $viaje['fecha'] ?>
        </div>

        <form id="formularioPasajeros" method="POST" action="procesar_compra.php">
            <div class="contenido">
                <div class="formularios">
                    <?php 
                    $contador = 1;
                    foreach($asientos as $asientoId => $asiento): 
                    ?>
                        <div class="formulario-pasajero">
                            <div class="formulario-titulo">Asiento <?= $asiento['numero'] ?> (<?= $asiento['piso'] ?>° Piso)</div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tipo de Documento <span class="requerido">*</span></label>
                                    <select name="pasajero[<?= $asientoId ?>][tipo_documento]" required>
                                        <option value="">Seleccionar</option>
                                        <option value="DNI">DNI</option>
                                        <option value="PASAPORTE">PASAPORTE</option>
                                        <option value="CARNET">CARNET</option>
                                        <option value="CÉDULA">CÉDULA</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>N° Documento <span class="requerido">*</span></label>
                                    <input type="text" name="pasajero[<?= $asientoId ?>][numero_documento]" required placeholder="Ej: 12345678">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nombres <span class="requerido">*</span></label>
                                    <input type="text" name="pasajero[<?= $asientoId ?>][nombres]" required placeholder="Nombre completo">
                                </div>
                                <div class="form-group">
                                    <label>Apellido Paterno <span class="requerido">*</span></label>
                                    <input type="text" name="pasajero[<?= $asientoId ?>][apellido_paterno]" required placeholder="Apellido paterno">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Apellido Materno</label>
                                    <input type="text" name="pasajero[<?= $asientoId ?>][apellido_materno]" placeholder="Apellido materno">
                                </div>
                                <div class="form-group">
                                    <label>Fecha de Nacimiento <span class="requerido">*</span></label>
                                    <input type="date" name="pasajero[<?= $asientoId ?>][fecha_nacimiento]" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Género <span class="requerido">*</span></label>
                                    <select name="pasajero[<?= $asientoId ?>][genero]" required>
                                        <option value="">Seleccionar</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Teléfono <span class="requerido">*</span></label>
                                    <input type="tel" name="pasajero[<?= $asientoId ?>][telefono]" required placeholder="Ej: 987654321">
                                </div>
                            </div>

                            <div class="form-row full">
                                <div class="form-group">
                                    <label>Email <span class="requerido">*</span></label>
                                    <input type="email" name="pasajero[<?= $asientoId ?>][email]" required placeholder="tu@email.com">
                                </div>
                            </div>

                            <input type="hidden" name="asiento_id[<?= $asientoId ?>]" value="<?= $asientoId ?>">
                            <input type="hidden" name="asiento_numero[<?= $asientoId ?>]" value="<?= $asiento['numero'] ?>">
                            <input type="hidden" name="asiento_piso[<?= $asientoId ?>]" value="<?= $asiento['piso'] ?>">
                            <input type="hidden" name="asiento_precio[<?= $asientoId ?>]" value="<?= $asiento['precio'] ?>">
                        </div>
                    <?php 
                    $contador++;
                    endforeach; 
                    ?>
                </div>

                <div class="panel-datos">
                    <div class="panel-titulo">Resumen de Compra</div>
                    <?php 
                    $total = 0;
                    foreach($asientos as $asiento): 
                        $total += floatval($asiento['precio']);
                    ?>
                        <div class="asiento-item">
                            <strong>Asiento <?= $asiento['numero'] ?></strong><br>
                            (<?= $asiento['piso'] ?>° Piso)<br>
                            <strong>S/ <?= number_format($asiento['precio'], 2) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="total-resumen">
                        <div class="total-monto">
                            TOTAL: S/ <?= number_format($total, 2) ?>
                        </div>
                    </div>

                    <input type="hidden" name="viaje_id" value="<?= $viaje_id ?>">
                </div>
            </div>

            <div class="botones">
                <button type="button" class="btn btn-cancelar" onclick="history.back()">Atrás</button>
                <button type="submit" class="btn btn-pagar">Ir a Pagar</button>
            </div>
        </form>
    </div>
</body>
</html>
<?php
} else {
    header('Location: index.php');
    exit;
}
?>