<!-- ========================================
     REPORTE 2: PASAJEROS POR VIAJE
     reportes/reporte_pasajeros_viaje.php
     ======================================== -->
<?php
session_start();
include '../config.php';

// Manejo de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener lista de viajes para el selector
$fecha_filtro = isset($_GET['fecha']) ? $conexion->real_escape_string($_GET['fecha']) : date('Y-m-d');
$viaje_seleccionado = isset($_GET['viaje_id']) ? intval($_GET['viaje_id']) : 0;

// Consulta para obtener viajes disponibles
$query_viajes = "
    SELECT 
        v.id,
        v.fecha,
        v.hora_salida,
        co.nombre as origen,
        cd.nombre as destino,
        b.modelo
    FROM viajes v
    INNER JOIN rutas r ON v.ruta_id = r.id
    INNER JOIN ciudades co ON r.ciudad_origen_id = co.id
    INNER JOIN ciudades cd ON r.ciudad_destino_id = cd.id
    INNER JOIN buses b ON v.bus_id = b.id
    WHERE v.fecha = '$fecha_filtro'
    ORDER BY v.hora_salida ASC
";
$resultado_viajes = $conexion->query($query_viajes);

// Verificar si el viaje existe
if ($viaje_seleccionado > 0) {
    $check_viaje = $conexion->query("SELECT id FROM viajes WHERE id = $viaje_seleccionado");
    if ($check_viaje->num_rows == 0) {
        $error_message = "Error: El viaje seleccionado no existe.";
        $viaje_seleccionado = 0;
    }
}

// Si hay un viaje seleccionado, obtener información detallada
$viaje_info = null;
$pasajeros = [];
$estadisticas = [];

if ($viaje_seleccionado > 0) {
    // Información del viaje
    $query_viaje_info = "
        SELECT 
            v.id,
            v.fecha,
            v.hora_salida,
            v.hora_llegada_aprox,
            v.direccion_embarque,
            co.nombre as ciudad_origen,
            cd.nombre as ciudad_destino,
            b.modelo as tipo_bus,
            b.numero_placa,
            e.nombre as empresa,
            r.duracion_horas,
            r.precio_primer_piso,
            r.precio_segundo_piso
        FROM viajes v
        INNER JOIN rutas r ON v.ruta_id = r.id
        INNER JOIN ciudades co ON r.ciudad_origen_id = co.id
        INNER JOIN ciudades cd ON r.ciudad_destino_id = cd.id
        INNER JOIN buses b ON v.bus_id = b.id
        INNER JOIN empresas e ON b.empresa_id = e.id
        WHERE v.id = $viaje_seleccionado
    ";
    $result_viaje_info = $conexion->query($query_viaje_info);
    $viaje_info = $result_viaje_info->fetch_assoc();
    
    // Consulta de pasajeros
    $query_pasajeros = "
        SELECT 
            res.id as reserva_id,
            res.fecha_reserva,
            res.precio,
            res.metodo_pago,
            p.tipo_documento,
            p.numero_documento,
            p.nombres,
            p.apellido_paterno,
            p.apellido_materno,
            p.fecha_nacimiento,
            p.genero,
            p.telefono,
            p.email,
            a.numero as numero_asiento,
            a.piso,
            TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) as edad,
            CONCAT(p.nombres, ' ', p.apellido_paterno, ' ', 
                   IFNULL(p.apellido_materno, '')) as nombre_completo
        FROM reservas res
        INNER JOIN pasajeros p ON res.pasajero_id = p.id
        LEFT JOIN asientos a ON res.asiento_id = a.id
        WHERE res.viaje_id = $viaje_seleccionado 
        AND res.estado = 'completada'
        ORDER BY a.piso ASC, a.numero ASC
    ";
    $resultado_pasajeros = $conexion->query($query_pasajeros);
    
    while ($row = $resultado_pasajeros->fetch_assoc()) {
        $pasajeros[] = $row;
    }
    
    // Estadísticas del viaje
    $query_stats = "
        SELECT 
            COUNT(res.id) as total_pasajeros,
            SUM(res.precio) as ingresos_total,
            SUM(CASE WHEN a.piso = 1 THEN 1 ELSE 0 END) as pasajeros_piso1,
            SUM(CASE WHEN a.piso = 2 THEN 1 ELSE 0 END) as pasajeros_piso2,
            SUM(CASE WHEN p.genero = 'Masculino' THEN 1 ELSE 0 END) as hombres,
            SUM(CASE WHEN p.genero = 'Femenino' THEN 1 ELSE 0 END) as mujeres,
            AVG(TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE())) as edad_promedio,
            MIN(TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE())) as edad_minima,
            MAX(TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE())) as edad_maxima
        FROM reservas res
        INNER JOIN pasajeros p ON res.pasajero_id = p.id
        LEFT JOIN asientos a ON res.asiento_id = a.id
        WHERE res.viaje_id = $viaje_seleccionado 
        AND res.estado = 'completada'
    ";
    $result_stats = $conexion->query($query_stats);
    $estadisticas = $result_stats->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte: Pasajeros por Viaje - Flores</title>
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
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .filtros {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .filtros form {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        .form-group {
            flex: 1;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
            font-size: 13px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-buscar {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            height: 40px;
        }
        .btn-buscar:hover {
            background: #45a049;
        }
        .btn-imprimir {
            background: #2196F3;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            height: 40px;
        }
        .btn-imprimir:hover {
            background: #0b7dda;
        }
        .btn-excel {
            background: #0d7441;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            height: 40px;
        }
        .btn-excel:hover {
            background: #0a5c33;
        }
        .error {
            background: #f44336;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .info-viaje {
            background: linear-gradient(135deg, #333 0%, #555 100%);
            color: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .info-viaje h2 {
            font-size: 24px;
            margin-bottom: 15px;
            border-bottom: 2px solid #ff9800;
            padding-bottom: 10px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            font-size: 14px;
        }
        .info-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 5px;
        }
        .info-label {
            color: #ff9800;
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
            font-size: 12px;
        }
        .estadisticas {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stat-card.naranja {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        }
        .stat-card.verde {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
        }
        .stat-card.azul {
            background: linear-gradient(135deg, #2196F3 0%, #0b7dda 100%);
        }
        .stat-valor {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 13px;
            opacity: 0.9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        thead {
            background: #333;
            color: white;
        }
        th {
            padding: 12px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }
        tbody tr:hover {
            background: #f5f5f5;
        }
        .badge-piso {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            color: white;
            display: inline-block;
            margin-left: 5px;
        }
        .piso-1 {
            background: #ff9800;
        }
        .piso-2 {
            background: #2196F3;
        }
        .sin-datos {
            text-align: center;
            padding: 60px;
            color: #999;
            font-size: 18px;
        }
        .resumen-distribucion {
            margin-bottom: 20px;
            padding: 15px;
            background: #f0f7ff;
            border-radius: 5px;
            border-left: 4px solid #2196F3;
            font-size: 13px;
        }
        @media print {
            .no-print, .filtros, .btn-imprimir, .btn-buscar, .btn-excel {
                display: none !important;
            }
            body {
                background: white;
            }
            table {
                font-size: 10px;
            }
            th, td {
                padding: 6px;
            }
            .info-viaje {
                background: #333 !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .stat-card {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 REPORTE DE PASAJEROS POR VIAJE</h1>
            <p>Lista completa de pasajeros confirmados</p>
        </div>

        <?php if (isset($error_message)): ?>
        <div class="error"><?= $error_message ?></div>
        <?php endif; ?>

        <?php if ($resultado_viajes && $resultado_viajes->num_rows == 0): ?>
        <div class="error" style="margin-bottom: 20px;">
            ⚠️ No hay viajes programados para la fecha <?= date('d/m/Y', strtotime($fecha_filtro)) ?>
        </div>
        <?php endif; ?>

        <div class="filtros">
            <form method="GET" action="">
                <div class="form-group">
                    <label>Fecha:</label>
                    <input type="date" name="fecha" value="<?= $fecha_filtro ?>" required>
                </div>
                <div class="form-group">
                    <label>Seleccionar Viaje:</label>
                    <select name="viaje_id" required>
                        <option value="">-- Seleccione un viaje --</option>
                        <?php 
                        if ($resultado_viajes && $resultado_viajes->num_rows > 0):
                            $resultado_viajes->data_seek(0);
                            while ($viaje = $resultado_viajes->fetch_assoc()): 
                        ?>
                        <option value="<?= $viaje['id'] ?>" <?= $viaje_seleccionado == $viaje['id'] ? 'selected' : '' ?>>
                            <?= substr($viaje['hora_salida'], 0, 5) ?> - 
                            <?= htmlspecialchars($viaje['origen']) ?> → <?= htmlspecialchars($viaje['destino']) ?> 
                            (<?= htmlspecialchars($viaje['modelo']) ?>)
                        </option>
                        <?php 
                            endwhile;
                        endif;
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn-buscar">🔍 Buscar</button>
                <?php if ($viaje_seleccionado > 0 && count($pasajeros) > 0): ?>
                <button type="button" class="btn-imprimir" onclick="window.print()">🖨️ Imprimir</button>
                <button type="button" class="btn-excel" onclick="exportarExcel()">📊 Excel</button>
                <?php endif; ?>
            </form>
        </div>

        <?php if ($viaje_info): ?>
        <div class="info-viaje">
            <h2>📋 Información del Viaje</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">RUTA</span>
                    <?= htmlspecialchars($viaje_info['ciudad_origen']) ?> → 
                    <?= htmlspecialchars($viaje_info['ciudad_destino']) ?>
                </div>
                <div class="info-item">
                    <span class="info-label">FECHA Y HORA</span>
                    <?= date('d/m/Y', strtotime($viaje_info['fecha'])) ?> - 
                    <?= substr($viaje_info['hora_salida'], 0, 5) ?>
                </div>
                <div class="info-item">
                    <span class="info-label">TIPO DE BUS</span>
                    <?= htmlspecialchars($viaje_info['tipo_bus']) ?>
                </div>
                <div class="info-item">
                    <span class="info-label">PLACA</span>
                    <?= htmlspecialchars($viaje_info['numero_placa']) ?>
                </div>
                <div class="info-item">
                    <span class="info-label">DURACIÓN</span>
                    <?= $viaje_info['duracion_horas'] ?> horas aprox.
                </div>
                <div class="info-item">
                    <span class="info-label">PUNTO DE EMBARQUE</span>
                    <?= htmlspecialchars($viaje_info['direccion_embarque']) ?>
                </div>
            </div>
        </div>

        <?php if (count($pasajeros) > 0): ?>
        <div class="resumen-distribucion">
            <strong>📌 Resumen de Distribución:</strong><br>
            • 1er Piso: <?= $estadisticas['pasajeros_piso1'] ?> pasajeros<br>
            • 2do Piso: <?= $estadisticas['pasajeros_piso2'] ?> pasajeros<br>
            • Asientos Totales Ocupados: <?= $estadisticas['total_pasajeros'] ?><br>
            • Distribución por Género: <?= $estadisticas['hombres'] ?> hombres / <?= $estadisticas['mujeres'] ?> mujeres<br>
            • Edad: Mínima <?= $estadisticas['edad_minima'] ?> años, Máxima <?= $estadisticas['edad_maxima'] ?> años, Promedio <?= round($estadisticas['edad_promedio']) ?> años
        </div>

        <div class="estadisticas">
            <div class="stat-card naranja">
                <div class="stat-valor"><?= $estadisticas['total_pasajeros'] ?></div>
                <div class="stat-label">Total Pasajeros</div>
            </div>
            <div class="stat-card verde">
                <div class="stat-valor">S/ <?= number_format($estadisticas['ingresos_total'], 2) ?></div>
                <div class="stat-label">Ingresos Totales</div>
            </div>
            <div class="stat-card azul">
                <div class="stat-valor"><?= $estadisticas['hombres'] ?> / <?= $estadisticas['mujeres'] ?></div>
                <div class="stat-label">Hombres / Mujeres</div>
            </div>
            <div class="stat-card">
                <div class="stat-valor"><?= round($estadisticas['edad_promedio']) ?> años</div>
                <div class="stat-label">Edad Promedio</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Asiento</th>
                    <th>Documento</th>
                    <th>Pasajero</th>
                    <th>Edad</th>
                    <th>Género</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Precio</th>
                    <th>Método Pago</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $contador = 1;
                foreach ($pasajeros as $pasajero): 
                    $nombre_completo = trim($pasajero['nombre_completo']);
                ?>
                <tr>
                    <td><strong><?= $contador++ ?></strong></td>
                    <td>
                        <strong><?= $pasajero['numero_asiento'] ?></strong>
                        <?php if ($pasajero['piso']): ?>
                        <span class="badge-piso piso-<?= $pasajero['piso'] ?>">
                            <?= $pasajero['piso'] ?>° Piso
                        </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($pasajero['tipo_documento']) ?><br>
                        <strong><?= htmlspecialchars($pasajero['numero_documento']) ?></strong>
                    </td>
                    <td><strong><?= htmlspecialchars($nombre_completo) ?></strong></td>
                    <td><?= $pasajero['edad'] ?></td>
                    <td><?= htmlspecialchars($pasajero['genero']) ?></td>
                    <td><?= htmlspecialchars($pasajero['telefono']) ?></td>
                    <td><?= htmlspecialchars($pasajero['email']) ?></td>
                    <td style="font-weight: bold; color: #4CAF50;">
                        S/ <?= number_format($pasajero['precio'], 2) ?>
                    </td>
                    <td style="font-size: 11px;">
                        <?= strtoupper($pasajero['metodo_pago'] ?? 'N/A') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="padding: 20px; background: #f8f9fa; border-radius: 8px; font-size: 12px; color: #666;">
            <strong>💡 Instrucciones para el conductor:</strong>
            <ul style="margin: 10px 0 0 20px; line-height: 1.8;">
                <li>Verificar el documento de identidad de cada pasajero al momento del embarque</li>
                <li>Confirmar el número de asiento asignado</li>
                <li>Registrar la hora de salida real</li>
                <li>Reportar cualquier ausencia de pasajero</li>
            </ul>
            <br>
            <strong>Generado:</strong> <?= date('d/m/Y H:i:s') ?>
        </div>
        <?php else: ?>
        <div class="sin-datos">
            😊 No hay pasajeros registrados para este viaje aún
        </div>
        <?php endif; ?>

        <?php elseif ($viaje_seleccionado > 0 && !$viaje_info): ?>
        <div class="sin-datos">
            ⚠️ No se pudo cargar la información del viaje seleccionado
        </div>
        <?php else: ?>
        <div class="sin-datos">
            👆 Seleccione una fecha y un viaje para ver el reporte
        </div>
        <?php endif; ?>
    </div>

    <script>
    function exportarExcel() {
        // Generar tabla HTML para exportar
        var tabla = document.querySelector('table');
        
        // Crear archivo Excel
        var html = `
            <html>
            <head>
                <meta charset="UTF-8">
                <style>
                    body { font-family: Arial, sans-serif; }
                    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                    th { background: #333; color: white; font-weight: bold; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    .titulo { font-size: 24px; color: #ff9800; margin-bottom: 10px; }
                    .subtitulo { font-size: 18px; color: #333; margin-bottom: 5px; }
                    .info { font-size: 12px; color: #666; margin-bottom: 5px; }
                    .resumen { background: #f0f7ff; padding: 10px; border-left: 4px solid #2196F3; margin-bottom: 20px; }
                </style>
            </head>
            <body>
                <div class="titulo">Reporte de Pasajeros por Viaje</div>
                <div class="subtitulo">Empresa de Transportes FLORES</div>
                <div class="info">Fecha de generación: <?= date('d/m/Y H:i:s') ?></div>
                
                <div style="margin: 20px 0;">
                    <strong>Información del Viaje:</strong><br>
                    • Ruta: <?= htmlspecialchars($viaje_info['ciudad_origen']) ?> → <?= htmlspecialchars($viaje_info['ciudad_destino']) ?><br>
                    • Fecha: <?= date('d/m/Y', strtotime($viaje_info['fecha'])) ?><br>
                    • Hora: <?= substr($viaje_info['hora_salida'], 0, 5) ?><br>
                    • Bus: <?= htmlspecialchars($viaje_info['tipo_bus']) ?> - <?= htmlspecialchars($viaje_info['numero_placa']) ?>
                </div>
                
                <div class="resumen">
                    <strong>Resumen:</strong><br>
                    • Total Pasajeros: <?= $estadisticas['total_pasajeros'] ?><br>
                    • Ingresos Totales: S/ <?= number_format($estadisticas['ingresos_total'], 2) ?><br>
                    • 1er Piso: <?= $estadisticas['pasajeros_piso1'] ?> pasajeros | 2do Piso: <?= $estadisticas['pasajeros_piso2'] ?> pasajeros<br>
                    • Género: <?= $estadisticas['hombres'] ?> Hombres / <?= $estadisticas['mujeres'] ?> Mujeres
                </div>
                
                ${tabla.outerHTML}
            </body>
            </html>
        `;
        
        // Crear blob y descargar
        var blob = new Blob([html], {type: 'application/vnd.ms-excel'});
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'pasajeros_viaje_<?= $viaje_seleccionado ?>_<?= date('Ymd_His') ?>.xls';
        link.click();
    }
    </script>
</body>
</html>