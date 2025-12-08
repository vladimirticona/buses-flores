<!-- ========================================
     REPORTE 1: RESERVAS DEL DÍA POR RUTA
     reportes/reporte_reservas_dia.php
     ======================================== -->
<?php
session_start();
include '../config.php';

// Obtener la fecha del filtro o usar hoy
$fecha_filtro = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

// Consulta para el reporte del día
$query = "
    SELECT 
        v.id as viaje_id,
        v.fecha,
        v.hora_salida,
        co.nombre as ciudad_origen,
        cd.nombre as ciudad_destino,
        b.modelo as tipo_bus,
        b.numero_placa,
        e.nombre as empresa,
        r.duracion_horas,
        
        -- Contar total de asientos
        (SELECT COUNT(*) FROM asientos WHERE viaje_id = v.id) as total_asientos,
        
        -- Contar asientos ocupados
        (SELECT COUNT(*) FROM asientos WHERE viaje_id = v.id AND estado = 'ocupado') as asientos_ocupados,
        
        -- Contar asientos disponibles
        (SELECT COUNT(*) FROM asientos WHERE viaje_id = v.id AND estado = 'disponible') as asientos_disponibles,
        
        -- Calcular porcentaje de ocupación
        ROUND((SELECT COUNT(*) FROM asientos WHERE viaje_id = v.id AND estado = 'ocupado') / 
              (SELECT COUNT(*) FROM asientos WHERE viaje_id = v.id) * 100, 2) as porcentaje_ocupacion,
        
        -- Calcular ingresos del viaje
        (SELECT IFNULL(SUM(res.precio), 0) 
         FROM reservas res 
         WHERE res.viaje_id = v.id AND res.estado = 'completada') as ingresos_viaje,
        
        -- Contar pasajeros confirmados
        (SELECT COUNT(*) 
         FROM reservas res 
         WHERE res.viaje_id = v.id AND res.estado = 'completada') as pasajeros_confirmados
        
    FROM viajes v
    INNER JOIN rutas r ON v.ruta_id = r.id
    INNER JOIN ciudades co ON r.ciudad_origen_id = co.id
    INNER JOIN ciudades cd ON r.ciudad_destino_id = cd.id
    INNER JOIN buses b ON v.bus_id = b.id
    INNER JOIN empresas e ON b.empresa_id = e.id
    WHERE v.fecha = '$fecha_filtro'
    ORDER BY v.hora_salida ASC, co.nombre ASC
";

$resultado = $conexion->query($query);

// CONSULTA CORREGIDA PARA LOS TOTALES
$query_totales = "
    SELECT 
        -- Total de viajes
        (SELECT COUNT(*) FROM viajes WHERE fecha = '$fecha_filtro') as total_viajes,
        
        -- Total de asientos ocupados (todos los viajes del día)
        (SELECT COUNT(*) 
         FROM asientos a 
         INNER JOIN viajes v ON a.viaje_id = v.id 
         WHERE v.fecha = '$fecha_filtro' AND a.estado = 'ocupado') as total_ocupados,
        
        -- Total de asientos disponibles
        (SELECT COUNT(*) 
         FROM asientos a 
         INNER JOIN viajes v ON a.viaje_id = v.id 
         WHERE v.fecha = '$fecha_filtro' AND a.estado = 'disponible') as total_disponibles,
        
        -- Total de asientos (ocupados + disponibles)
        (SELECT COUNT(*) 
         FROM asientos a 
         INNER JOIN viajes v ON a.viaje_id = v.id 
         WHERE v.fecha = '$fecha_filtro') as total_asientos,
        
        -- Ingresos totales (suma de reservas completadas de todos los viajes del día)
        (SELECT IFNULL(SUM(r.precio), 0) 
         FROM reservas r 
         INNER JOIN viajes v ON r.viaje_id = v.id 
         WHERE v.fecha = '$fecha_filtro' AND r.estado = 'completada') as ingresos_totales
";

$result_totales = $conexion->query($query_totales);
$totales = $result_totales->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte: Reservas del Día - Flores</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        .filtros {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .filtros label {
            font-weight: bold;
            color: #333;
        }
        .filtros input[type="date"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .filtros button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        .filtros button:hover {
            background: #45a049;
        }
        .btn-imprimir {
            background: #2196F3;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-left: auto;
        }
        .btn-imprimir:hover {
            background: #0b7dda;
        }
        .resumen-tarjetas {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .tarjeta {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .tarjeta.verde {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
        }
        .tarjeta.naranja {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        }
        .tarjeta.azul {
            background: linear-gradient(135deg, #2196F3 0%, #0b7dda 100%);
        }
        .tarjeta-valor {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .tarjeta-label {
            font-size: 14px;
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
            font-size: 12px;
            font-weight: bold;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 13px;
        }
        tbody tr:hover {
            background: #f5f5f5;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-bajo {
            background: #4CAF50;
            color: white;
        }
        .badge-medio {
            background: #ff9800;
            color: white;
        }
        .badge-alto {
            background: #f44336;
            color: white;
        }
        .badge-lleno {
            background: #9C27B0;
            color: white;
        }
        .texto-derecha {
            text-align: right;
        }
        .texto-centro {
            text-align: center;
        }
        .sin-datos {
            text-align: center;
            padding: 60px;
            color: #999;
            font-size: 18px;
        }
        @media print {
            .filtros, .btn-imprimir {
                display: none;
            }
            body {
                background: white;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 REPORTE DE RESERVAS DEL DÍA</h1>
            <p>Empresa de Transportes FLORES</p>
        </div>

        <div class="filtros">
            <form method="GET" action="" style="display: flex; gap: 15px; align-items: center; flex: 1;">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha" value="<?= $fecha_filtro ?>" required>
                <button type="submit">🔍 Buscar</button>
            </form>
            <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir</button>
        </div>

        <div class="resumen-tarjetas">
            <div class="tarjeta">
                <div class="tarjeta-valor"><?= $totales['total_viajes'] ?></div>
                <div class="tarjeta-label">Viajes Programados</div>
            </div>
            <div class="tarjeta verde">
                <div class="tarjeta-valor"><?= $totales['total_ocupados'] ?></div>
                <div class="tarjeta-label">Asientos Ocupados</div>
            </div>
            <div class="tarjeta naranja">
                <div class="tarjeta-valor"><?= $totales['total_disponibles'] ?></div>
                <div class="tarjeta-label">Asientos Disponibles</div>
            </div>
            <div class="tarjeta azul">
                <div class="tarjeta-valor">S/ <?= number_format($totales['ingresos_totales'], 2) ?></div>
                <div class="tarjeta-label">Ingresos Totales</div>
            </div>
        </div>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Hora</th>
                    <th>Ruta</th>
                    <th>Tipo Bus</th>
                    <th class="texto-centro">Total Asientos</th>
                    <th class="texto-centro">Ocupados</th>
                    <th class="texto-centro">Disponibles</th>
                    <th class="texto-centro">Ocupación</th>
                    <th class="texto-derecha">Ingresos</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($viaje = $resultado->fetch_assoc()): 
                    $ocupacion = $viaje['porcentaje_ocupacion'];
                    $badge_class = 'badge-bajo';
                    if ($ocupacion >= 100) $badge_class = 'badge-lleno';
                    elseif ($ocupacion >= 70) $badge_class = 'badge-alto';
                    elseif ($ocupacion >= 40) $badge_class = 'badge-medio';
                ?>
                <tr>
                    <td><strong><?= substr($viaje['hora_salida'], 0, 5) ?></strong></td>
                    <td>
                        <strong><?= htmlspecialchars($viaje['ciudad_origen']) ?></strong> → 
                        <strong><?= htmlspecialchars($viaje['ciudad_destino']) ?></strong><br>
                        <small style="color: #666;"><?= $viaje['duracion_horas'] ?> horas aprox.</small>
                    </td>
                    <td><?= htmlspecialchars($viaje['tipo_bus']) ?></td>
                    <td class="texto-centro"><strong><?= $viaje['total_asientos'] ?></strong></td>
                    <td class="texto-centro" style="color: #4CAF50; font-weight: bold;">
                        <?= $viaje['asientos_ocupados'] ?>
                    </td>
                    <td class="texto-centro" style="color: #ff9800; font-weight: bold;">
                        <?= $viaje['asientos_disponibles'] ?>
                    </td>
                    <td class="texto-centro">
                        <span class="badge <?= $badge_class ?>">
                            <?= number_format($ocupacion, 1) ?>%
                        </span>
                    </td>
                    <td class="texto-derecha" style="color: #2196F3; font-weight: bold;">
                        S/ <?= number_format($viaje['ingresos_viaje'], 2) ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="sin-datos">
            📅 No hay viajes programados para la fecha <?= date('d/m/Y', strtotime($fecha_filtro)) ?>
        </div>
        <?php endif; ?>

        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; font-size: 12px; color: #666;">
            <strong>Nota:</strong> Este reporte muestra todos los viajes programados para la fecha seleccionada, 
            incluyendo ocupación en tiempo real, ingresos generados y disponibilidad de asientos.
            <br><br> 
            <strong>Generado:</strong> <?= date('d/m/Y H:i:s') ?>
        </div>
    </div>
</body>
</html>