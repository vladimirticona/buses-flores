<?php
session_start();
include 'config.php';

// LIMPIAR SESIÓN ANTERIOR SI ES UN NUEVO VIAJE
if (isset($_GET['viaje_id'])) {
    $nuevo_viaje_id = intval($_GET['viaje_id']);
    
    // Si estamos seleccionando asientos para un nuevo viaje, limpiar sesión anterior
    if (!isset($_SESSION['viaje_actual']) || $_SESSION['viaje_actual'] != $nuevo_viaje_id) {
        unset($_SESSION['asientos_seleccionados']);
    }
    
    // Guardar el viaje actual en sesión
    $_SESSION['viaje_actual'] = $nuevo_viaje_id;
}

if (!isset($_GET['viaje_id'])) {
    header('Location: index.php');
    exit;
}

$viaje_id = intval($_GET['viaje_id']);

// GUARDAR EL VIAJE_ID EN SESIÓN
$_SESSION['viaje_id'] = $viaje_id;

$queryViaje = "
    SELECT v.*, b.modelo, r.precio_primer_piso, r.precio_segundo_piso,
           c1.nombre as origen, c2.nombre as destino
    FROM viajes v
    JOIN buses b ON v.bus_id = b.id
    JOIN rutas r ON v.ruta_id = r.id
    JOIN ciudades c1 ON r.ciudad_origen_id = c1.id
    JOIN ciudades c2 ON r.ciudad_destino_id = c2.id
    WHERE v.id = $viaje_id
";

$result_viaje = $conexion->query($queryViaje);
if (!$result_viaje || $result_viaje->num_rows == 0) {
    header('Location: index.php');
    exit;
}
$viaje = $result_viaje->fetch_assoc();

$queryAsientos = "
    SELECT id, numero, piso, estado 
    FROM asientos 
    WHERE viaje_id = $viaje_id 
    ORDER BY piso ASC, numero ASC
";
$resultAsientos = $conexion->query($queryAsientos);

$asientos_mapa = [];
while ($asiento = $resultAsientos->fetch_assoc()) {
    $asientos_mapa[$asiento['id']] = $asiento;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_pasajero'])) {
    $asiento_id = intval($_POST['asiento_id'] ?? 0);
    $asiento_numero = intval($_POST['asiento_numero'] ?? 0);
    $asiento_piso = intval($_POST['asiento_piso'] ?? 0);
    $asiento_precio = floatval($_POST['asiento_precio'] ?? 0);
    
    $pasajero = [
        'tipo_documento' => $_POST['tipo_documento'] ?? '',
        'numero_documento' => $_POST['numero_documento'] ?? '',
        'nombres' => $_POST['nombres'] ?? '',
        'apellido_paterno' => $_POST['apellido_paterno'] ?? '',
        'apellido_materno' => $_POST['apellido_materno'] ?? '',
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
        'email' => $_POST['email'] ?? '',
        'genero' => $_POST['genero'] ?? ''
    ];
    
    $camposRequeridos = ['tipo_documento', 'numero_documento', 'nombres', 'apellido_paterno', 
                        'fecha_nacimiento', 'telefono', 'email', 'genero'];
    $valido = true;
    foreach ($camposRequeridos as $campo) {
        if (empty($pasajero[$campo])) {
            $valido = false;
            break;
        }
    }
    
    if ($valido && $asiento_id > 0) {
        if (!isset($_SESSION['asientos_seleccionados'])) {
            $_SESSION['asientos_seleccionados'] = [];
        }
        
        // AGREGAR VIAJE_ID A CADA ASIENTO PARA PODER FILTRAR
        $_SESSION['asientos_seleccionados'][$asiento_id] = [
            'id' => $asiento_id,
            'numero' => $asiento_numero,
            'piso' => $asiento_piso,
            'precio' => $asiento_precio,
            'viaje_id' => $viaje_id,  // <-- AGREGADO: Guardar el viaje_id
            'pasajero' => $pasajero
        ];
        
        $_SESSION['viaje_id'] = $viaje_id;
        
        echo json_encode(['success' => true]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Complete todos los campos requeridos']);
        exit;
    }
}

// FILTRAR SOLO ASIENTOS DEL VIAJE ACTUAL
$asientosSeleccionados = $_SESSION['asientos_seleccionados'] ?? [];
$asientosFiltrados = [];

foreach ($asientosSeleccionados as $id => $asiento) {
    if (is_array($asiento) && isset($asiento['viaje_id']) && $asiento['viaje_id'] == $viaje_id) {
        $asientosFiltrados[$id] = $asiento;
    }
}

$asientosSeleccionados = $asientosFiltrados;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Asientos - Flores</title>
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
            display: flex;
            gap: 30px;
        }
        .info-panel {
            width: 280px;
            flex-shrink: 0;
        }
        .info-box {
            background: #ff9800;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
            font-size: 14px;
        }
        .info-content {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-size: 12px;
            line-height: 1.8;
        }
        .info-content strong {
            color: #333;
            display: block;
            margin-top: 8px;
        }
        .legend {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-size: 11px;
        }
        .legend-title {
            font-weight: bold;
            margin-bottom: 12px;
            text-align: center;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        .legend-color {
            width: 22px;
            height: 22px;
            border-radius: 3px;
            border: 1px solid #999;
        }
        .legend-ocupado {
            background: #333;
        }
        .legend-seleccionado {
            background: #ff9800;
        }
        .legend-disponible {
            background: white;
            border: 2px solid #999;
        }
        .main-content {
            flex: 1;
        }
        .buses-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .piso-section {
            border: 2px solid #ddd;
            padding: 25px 20px;
            margin-bottom: 30px;
            border-radius: 8px;
            background: #fafafa;
            position: relative;
        }
        .piso-label {
            position: absolute;
            left: -35px;
            top: 50%;
            transform: translateY(-50%);
            background: #333;
            color: white;
            padding: 30px 8px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 11px;
            writing-mode: vertical-rl;
            text-align: center;
        }
        .bus-grid {
            display: grid;
            grid-template-columns: repeat(4, 55px);
            gap: 15px;
            justify-content: center;
            margin: 15px 0;
        }
        .asiento-btn {
            width: 55px;
            height: 45px;
            border: 2px solid #999;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
            background: white;
            color: #333;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .asiento-btn.disponible {
            background: white;
            border: 2px solid #999;
        }
        .asiento-btn.disponible:hover {
            transform: scale(1.05);
            border-color: #4CAF50;
            box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
        }
        .asiento-btn.ocupado {
            background: #333;
            color: white;
            border: 2px solid #333;
            cursor: not-allowed;
        }
        .asiento-btn.seleccionado {
            background: #ff9800;
            border: 2px solid #ff9800;
            color: white;
            transform: scale(1.05);
        }
        .special-element {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: bold;
            color: white;
            border-radius: 4px;
            padding: 5px 2px;
            height: 45px;
        }
        .tv {
            background: #666;
        }
        .escalera {
            background: #888;
        }
        .empty-space {
            background: transparent;
        }
        .form-section {
            display: none;
        }
        .form-section.active {
            display: block;
        }
        .formulario-pasajero {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .formulario-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 2px solid #ff9800;
        }
        .formulario-titulo {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }
        .btn-eliminar {
            background: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 11px;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .form-group label {
            display: block;
            margin-bottom: 3px;
            font-weight: bold;
            font-size: 11px;
            color: #333;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 7px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 11px;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #ff9800;
        }
        .required::after {
            content: ' *';
            color: #f44336;
        }
        .total-section {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: none;
        }
        .total-section.active {
            display: block;
        }
        .total-label {
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
        }
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #ff9800;
            text-align: right;
        }
        .botones {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
        }
        .btn-volver {
            background: #f44336;
            color: white;
        }
        .btn-volver:hover {
            background: #d32f2f;
        }
        .btn-continuar {
            background: #4CAF50;
            color: white;
        }
        .btn-continuar:hover {
            background: #45a049;
        }
        .btn-guardar {
            background: #2196F3;
            color: white;
            width: 100%;
            margin-top: 8px;
        }
        .btn-guardar:hover {
            background: #0b7dda;
        }
        .mensaje-vacio {
            text-align: center;
            color: #999;
            padding: 30px 20px;
            font-style: italic;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .info-sesion {
            background: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 11px;
            border-left: 4px solid #2196F3;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Panel Izquierdo -->
        <div class="info-panel">
            <div class="info-box">Información de Viaje</div>
            <div class="info-content">
                <strong>Ruta:</strong> <?= htmlspecialchars($viaje['origen'] ?? '') ?> - <?= htmlspecialchars($viaje['destino'] ?? '') ?>
                <strong>Servicio:</strong> <?= htmlspecialchars($viaje['modelo'] ?? '') ?>
                <strong>Hora Viaje:</strong> <?= substr($viaje['hora_salida'] ?? '', 0, 5) ?>
                <strong>Fecha Viaje:</strong> <?= $viaje['fecha'] ?? '' ?>
                <strong>Precio (1° Piso):</strong> S/ <?= number_format($viaje['precio_primer_piso'] ?? 0, 2) ?>
                <strong>Precio (2° Piso):</strong> S/ <?= number_format($viaje['precio_segundo_piso'] ?? 0, 2) ?>
            </div>

            <!-- Información de sesión -->
            <div class="info-sesion">
                <strong>Viaje ID:</strong> <?= $viaje_id ?><br>
                <strong>Asientos seleccionados:</strong> <?= count($asientosSeleccionados) ?>
            </div>

            <div class="legend">
                <div class="legend-title">Leyenda</div>
                <div class="legend-item">
                    <div class="legend-color legend-disponible"></div>
                    <span>Disponible</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color legend-ocupado"></div>
                    <span>Ocupado</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color legend-seleccionado"></div>
                    <span>Seleccionado</span>
                </div>
            </div>
        </div>

        <!-- Panel Derecho -->
        <div class="main-content">
            <div class="buses-container">
                <!-- PRIMER PISO - ORGANIZACIÓN ESPECÍFICA -->
                <div class="piso-section">
                    <div class="piso-label">1° Piso</div>
                    
                    <!-- Fila 1: 31, 32, TV, 33 -->
                    <div class="bus-grid">
                        <?php
                        $fila1_p1 = [31, 32, 'TV', 33];
                        foreach($fila1_p1 as $item):
                            if($item === 'TV'):
                        ?>
                            <div class="special-element tv">📺</div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 1) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_primer_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 1, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= $item ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 2: 34, 35, vacío, 36 -->
                    <div class="bus-grid">
                        <?php
                        $fila2_p1 = [34, 35, 'EMPTY', 36];
                        foreach($fila2_p1 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 1) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_primer_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 1, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= $item ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 3: 37, 38, vacío, 39 -->
                    <div class="bus-grid">
                        <?php
                        $fila3_p1 = [37, 38, 'EMPTY', 39];
                        foreach($fila3_p1 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 1) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_primer_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 1, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= $item ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 4: 40, 41, vacío, 42 -->
                    <div class="bus-grid">
                        <?php
                        $fila4_p1 = [40, 41, 'EMPTY', 42];
                        foreach($fila4_p1 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 1) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_primer_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 1, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= $item ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>
                </div>

                <!-- SEGUNDO PISO - SIN ESPACIOS EXTRA -->
                <div class="piso-section">
                    <div class="piso-label">2° Piso</div>
                    
                    <!-- Fila 1: 01, 02, TV, 03 -->
                    <div class="bus-grid">
                        <?php
                        $fila1_p2 = [1, 2, 'TV', 3];
                        foreach($fila1_p2 as $item):
                            if($item === 'TV'):
                        ?>
                            <div class="special-element tv">📺</div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 2: 04, 05, ESCALERA, ESCALERA -->
                    <div class="bus-grid">
                        <?php
                        $fila2_p2 = [4, 5, 'ESCALERA', 'ESCALERA'];
                        foreach($fila2_p2 as $item):
                            if($item === 'ESCALERA'):
                        ?>
                            <div class="special-element escalera">↗️</div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 3: 06, 07 -->
                    <div class="bus-grid">
                        <?php
                        $fila3_p2 = [6, 7, 'EMPTY', 'EMPTY'];
                        foreach($fila3_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 4: 08, 09 -->
                    <div class="bus-grid">
                        <?php
                        $fila4_p2 = [8, 9, 'EMPTY', 'EMPTY'];
                        foreach($fila4_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 5: 10, 11, TV, 12 -->
                    <div class="bus-grid">
                        <?php
                        $fila5_p2 = [10, 11, 'TV', 12];
                        foreach($fila5_p2 as $item):
                            if($item === 'TV'):
                        ?>
                            <div class="special-element tv">📺</div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 6: 13, 14, vacío, 15 -->
                    <div class="bus-grid">
                        <?php
                        $fila6_p2 = [13, 14, 'EMPTY', 15];
                        foreach($fila6_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 7: 16, 17, vacío, 18 -->
                    <div class="bus-grid">
                        <?php
                        $fila7_p2 = [16, 17, 'EMPTY', 18];
                        foreach($fila7_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 8: 19, 20, vacío, 21 -->
                    <div class="bus-grid">
                        <?php
                        $fila8_p2 = [19, 20, 'EMPTY', 21];
                        foreach($fila8_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 9: 22, 23, TV, 24 -->
                    <div class="bus-grid">
                        <?php
                        $fila9_p2 = [22, 23, 'TV', 24];
                        foreach($fila9_p2 as $item):
                            if($item === 'TV'):
                        ?>
                            <div class="special-element tv">📺</div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 10: 25, 26, vacío, 27 -->
                    <div class="bus-grid">
                        <?php
                        $fila10_p2 = [25, 26, 'EMPTY', 27];
                        foreach($fila10_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>

                    <!-- Fila 11: 28, 29, vacío, 30 -->
                    <div class="bus-grid">
                        <?php
                        $fila11_p2 = [28, 29, 'EMPTY', 30];
                        foreach($fila11_p2 as $item):
                            if($item === 'EMPTY'):
                        ?>
                            <div class="empty-space"></div>
                        <?php else:
                                $asiento = null;
                                foreach($asientos_mapa as $a) {
                                    if($a['numero'] == $item && $a['piso'] == 2) {
                                        $asiento = $a;
                                        break;
                                    }
                                }
                                if(!$asiento) continue;
                                $estado = $asiento['estado'];
                                $seleccionado = isset($asientosSeleccionados[$asiento['id']]);
                                $precio = $viaje['precio_segundo_piso'];
                        ?>
                            <button type="button" 
                                    class="asiento-btn <?= $estado ?> <?= $seleccionado ? 'seleccionado' : '' ?>"
                                    id="asiento-<?= $asiento['id'] ?>"
                                    onclick="toggleAsiento(<?= $asiento['id'] ?>, <?= $item ?>, 2, <?= $precio ?>)"
                                    <?= $estado == 'ocupado' ? 'disabled' : '' ?>>
                                <?= sprintf('%02d', $item) ?>
                            </button>
                        <?php endif; endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- FORMULARIOS -->
            <div id="formContainer" class="form-section">
                <div id="formularios"></div>
                
                <div class="total-section" id="totalSection">
                    <div class="total-label">TOTAL A PAGAR</div>
                    <div class="total-amount" id="totalMonto">S/ 0.00</div>
                </div>

                <div class="botones">
                    <a href="index.php" class="btn btn-volver">Cancelar</a>
                    <button type="button" class="btn btn-continuar" onclick="continuarAlPago()">
                        Continuar al Pago
                    </button>
                </div>
            </div>

            <div id="mensajeVacio" class="mensaje-vacio">
                Selecciona un asiento para agregar datos personales
            </div>
        </div>
    </div>

    <script>
        let asientosTemporales = {};
        const viaje_id = <?= $viaje_id ?>;
        const precio_p1 = <?= $viaje['precio_primer_piso'] ?? 0 ?>;
        const precio_p2 = <?= $viaje['precio_segundo_piso'] ?? 0 ?>;

        // Inicializar asientos temporales con los ya seleccionados
        <?php foreach ($asientosSeleccionados as $id => $asiento): ?>
        asientosTemporales[<?= $id ?>] = {
            id: <?= $id ?>,
            numero: <?= $asiento['numero'] ?>,
            piso: <?= $asiento['piso'] ?>,
            precio: <?= $asiento['precio'] ?>,
            datos: 'guardado'
        };
        <?php endforeach; ?>

        function toggleAsiento(id, numero, piso, precio) {
            const btn = document.getElementById('asiento-' + id);
            
            if (asientosTemporales[id]) {
                delete asientosTemporales[id];
                btn.classList.remove('seleccionado');
                btn.classList.add('disponible');
            } else {
                asientosTemporales[id] = {
                    id: id,
                    numero: numero,
                    piso: piso,
                    precio: precio,
                    datos: null
                };
                btn.classList.add('seleccionado');
                btn.classList.remove('disponible');
            }
            
            actualizarFormularios();
        }

        function actualizarFormularios() {
            const container = document.getElementById('formularios');
            const formContainer = document.getElementById('formContainer');
            const mensajeVacio = document.getElementById('mensajeVacio');
            const totalSection = document.getElementById('totalSection');
            
            container.innerHTML = '';
            
            if (Object.keys(asientosTemporales).length === 0) {
                formContainer.classList.remove('active');
                mensajeVacio.style.display = 'block';
                totalSection.classList.remove('active');
                return;
            }
            
            formContainer.classList.add('active');
            mensajeVacio.style.display = 'none';
            totalSection.classList.add('active');
            
            let total = 0;
            for (const id in asientosTemporales) {
                const asiento = asientosTemporales[id];
                total += asiento.precio;
                const formId = 'form-' + id;
                const datosGuardados = asiento.datos === 'guardado';
                
                const html = `
                    <div class="formulario-pasajero">
                        <div class="formulario-header">
                            <div class="formulario-titulo">Asiento ${asiento.numero} (${asiento.piso}° Piso) - S/ ${asiento.precio.toFixed(2)}</div>
                            <button type="button" class="btn-eliminar" onclick="eliminarAsientoTemporal(${id})">✕ Eliminar</button>
                        </div>
                        
                        <form id="${formId}" class="formulario-datos" ${datosGuardados ? 'style="opacity: 0.6; pointer-events: none;"' : ''}>
                            <input type="hidden" name="asiento_id" value="${id}">
                            <input type="hidden" name="asiento_numero" value="${asiento.numero}">
                            <input type="hidden" name="asiento_piso" value="${asiento.piso}">
                            <input type="hidden" name="asiento_precio" value="${asiento.precio}">
                            
                            <div class="form-group">
                                <label class="required">Tipo de Documento</label>
                                <select name="tipo_documento" required ${datosGuardados ? 'disabled' : ''}>
                                    <option value="">Seleccionar</option>
                                    <option value="DNI">DNI</option>
                                    <option value="PASAPORTE">PASAPORTE</option>
                                    <option value="CARNET">CARNET</option>
                                    <option value="CEDULA">CÉDULA</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="required">Número Documento</label>
                                <input type="text" name="numero_documento" required placeholder="Ej: 12345678" ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label class="required">Nombres</label>
                                <input type="text" name="nombres" required placeholder="Nombre completo" ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label class="required">Apellido Paterno</label>
                                <input type="text" name="apellido_paterno" required placeholder="Apellido paterno" ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label>Apellido Materno</label>
                                <input type="text" name="apellido_materno" placeholder="Apellido materno" ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label class="required">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" required ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label class="required">Teléfono</label>
                                <input type="tel" name="telefono" required placeholder="Ej: 987654321" ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label class="required">Email</label>
                                <input type="email" name="email" required placeholder="tu@email.com" ${datosGuardados ? 'disabled' : ''}>
                            </div>

                            <div class="form-group">
                                <label class="required">Género</label>
                                <select name="genero" required ${datosGuardados ? 'disabled' : ''}>
                                    <option value="">Seleccionar</option>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>

                            <button type="button" class="btn btn-guardar" onclick="guardarPasajero(${id})" ${datosGuardados ? 'disabled style="background: #4CAF50;"' : ''}>
                                ${datosGuardados ? '✓ Datos Guardados' : 'Guardar Datos'}
                            </button>
                        </form>
                    </div>
                `;
                
                container.insertAdjacentHTML('beforeend', html);
            }

            document.getElementById('totalMonto').textContent = 'S/ ' + total.toFixed(2);
        }

        function eliminarAsientoTemporal(id) {
            delete asientosTemporales[id];
            const btn = document.getElementById('asiento-' + id);
            if (btn) {
                btn.classList.remove('seleccionado');
                btn.classList.add('disponible');
            }
            actualizarFormularios();
        }

        function guardarPasajero(asientoId) {
            const form = document.getElementById('form-' + asientoId);
            
            if (!form.checkValidity()) {
                alert('Complete todos los campos requeridos');
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);
            formData.append('guardar_pasajero', '1');

            fetch('seleccionar_asientos.php?viaje_id=' + viaje_id, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    asientosTemporales[asientoId].datos = 'guardado';
                    form.style.opacity = '0.6';
                    form.style.pointerEvents = 'none';
                    const btn = form.querySelector('.btn-guardar');
                    btn.textContent = '✓ Datos Guardados';
                    btn.disabled = true;
                    btn.style.background = '#4CAF50';
                    
                    // Actualizar el botón del asiento
                    const asientoBtn = document.getElementById('asiento-' + asientoId);
                    if (asientoBtn) {
                        asientoBtn.classList.add('seleccionado');
                    }
                } else {
                    alert(data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al procesar');
            });
        }

        function continuarAlPago() {
            const conDatos = Object.values(asientosTemporales).filter(a => a.datos === 'guardado').length;
            const total = Object.keys(asientosTemporales).length;
            
            if (conDatos === 0) {
                alert('Por favor guarda los datos de al menos un pasajero');
                return;
            }
            
            if (conDatos < total) {
                alert('Por favor guarda los datos de todos los pasajeros');
                return;
            }
            
            window.location.href = 'metodo_pago.php?viaje_id=' + viaje_id;
        }

        // Inicializar formularios al cargar
        actualizarFormularios();
    </script>
</body>
</html>