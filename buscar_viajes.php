<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $origen_id = intval($_POST['origen_id']);
    $destino_id = intval($_POST['destino_id']);
    $fecha_salida = $_POST['fecha_salida'];
    
    $query = "
        SELECT v.id, v.ruta_id, v.bus_id, v.fecha, v.hora_salida, v.hora_llegada_aprox, 
               v.direccion_embarque, b.numero_placa, b.modelo, 
               r.precio_primer_piso, r.precio_segundo_piso, r.duracion_horas,
               c1.nombre as origen, c2.nombre as destino,
               (SELECT COUNT(*) FROM asientos WHERE viaje_id = v.id AND estado = 'disponible') as asientos_libres
        FROM viajes v
        JOIN buses b ON v.bus_id = b.id
        JOIN rutas r ON v.ruta_id = r.id
        JOIN ciudades c1 ON r.ciudad_origen_id = c1.id
        JOIN ciudades c2 ON r.ciudad_destino_id = c2.id
        WHERE r.ciudad_origen_id = $origen_id 
        AND r.ciudad_destino_id = $destino_id
        AND v.fecha = '$fecha_salida'
        AND v.estado = 'disponible'
        ORDER BY v.hora_salida ASC
    ";
    
    $resultado = $conexion->query($query);
    
    if ($resultado && $resultado->num_rows > 0) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        thead {
            background: #f5f5f5;
            border-bottom: 2px solid #ddd;
        }
        th {
            padding: 15px;
            text-align: left;
            font-weight: bold;
            font-size: 13px;
            color: #333;
        }
        tr {
            border-bottom: 1px solid #ddd;
        }
        tbody tr:hover {
            background: #f9f9f9;
        }
        td {
            padding: 15px;
            font-size: 13px;
            vertical-align: top;
        }
        .bus-numero {
            font-weight: bold;
            color: #e74c3c;
            font-size: 16px;
        }
        .hora-salida {
            font-weight: bold;
            color: #333;
            margin-top: 5px;
        }
        .btn-elegir {
            background: #ff9800;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-elegir:hover {
            background: #f57c00;
        }
        .ubicacion-precio {
            font-size: 12px;
            line-height: 1.4;
        }
    </style>
</head>
<body>
<table>
    <thead>
        <tr>
            <th>Unidad</th>
            <th>Num Viaje</th>
            <th>Servicio</th>
            <th>Salida</th>
            <th>Llegada</th>
            <th>Duracion</th>
            <th>Ubicacion</th>
            <th>Asientos Libres</th>
            <th style="text-align: center;">Accion</th>
        </tr>
    </thead>
    <tbody>
<?php
        while ($viaje = $resultado->fetch_assoc()) {
            $horas = str_pad($viaje['duracion_horas'], 2, '0', STR_PAD_LEFT);
            $horaSalida = substr($viaje['hora_salida'], 0, 5);
            $horaLlegada = substr($viaje['hora_llegada_aprox'], 0, 5);
?>
        <tr>
            <td><span style="font-size: 24px;">Bus</span></td>
            <td class="bus-numero"><?= htmlspecialchars(substr($viaje['numero_placa'], -3)) ?></td>
            <td><strong><?= htmlspecialchars($viaje['modelo']) ?></strong></td>
            <td>
                <div><?= htmlspecialchars($viaje['origen']) ?></div>
                <div class="hora-salida"><?= $horaSalida ?></div>
            </td>
            <td>
                <div><?= htmlspecialchars($viaje['destino']) ?></div>
                <div class="hora-salida"><?= $horaLlegada ?></div>
            </td>
            <td style="font-size: 12px; color: #999;"><?= $horas ?>:00 hrs aprox</td>
            <td class="ubicacion-precio">
                1 Piso: S/ <?= number_format($viaje['precio_primer_piso'], 2) ?><br>
                2 Piso: S/ <?= number_format($viaje['precio_segundo_piso'], 2) ?>
            </td>
            <td style="text-align: center; font-weight: bold;"><?= $viaje['asientos_libres'] ?></td>
            <td style="text-align: center;">
                <a href="seleccionar_asientos.php?viaje_id=<?= $viaje['id'] ?>&ruta_id=<?= $viaje['ruta_id'] ?>&bus_id=<?= $viaje['bus_id'] ?>" 
                   class="btn-elegir">
                    Elegir Asiento
                </a>
            </td>
        </tr>
<?php
        }
?>
    </tbody>
</table>
</body>
</html>
<?php
    } else {
        echo '<p style="text-align: center; color: #999; padding: 40px; font-size: 16px;">No se encontraron viajes disponibles para esta ruta y fecha</p>';
    }
}
?>