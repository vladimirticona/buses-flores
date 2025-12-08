<?php
session_start();
include 'config.php';

// Verificar si hay asientos seleccionados
if (!isset($_SESSION['asientos_seleccionados']) || empty($_SESSION['asientos_seleccionados'])) {
    header('Location: index.php');
    exit;
}

$viaje_id = isset($_SESSION['viaje_id']) ? $_SESSION['viaje_id'] : 0;
$asientosSeleccionados = $_SESSION['asientos_seleccionados'];

// FILTRAR SOLO LOS ASIENTOS DEL VIAJE ACTUAL
$asientosActuales = [];
foreach ($asientosSeleccionados as $id => $asiento) {
    if (is_array($asiento) && 
        isset($asiento['numero']) && 
        isset($asiento['piso']) && 
        isset($asiento['precio']) && 
        isset($asiento['pasajero']) &&
        isset($asiento['viaje_id']) &&  // VERIFICAR QUE TENGA VIAJE_ID
        $asiento['viaje_id'] == $viaje_id) {  // VERIFICAR QUE SEA DEL VIAJE ACTUAL
        $asientosActuales[$id] = $asiento;
    }
}

// Si no hay asientos para este viaje, redirigir
if (empty($asientosActuales)) {
    unset($_SESSION['asientos_seleccionados']);
    header('Location: seleccionar_asientos.php?viaje_id=' . $viaje_id);
    exit;
}

// Actualizar la variable con solo los asientos del viaje actual
$asientosSeleccionados = $asientosActuales;

$queryViaje = "
    SELECT v.*, b.modelo, c1.nombre as origen, c2.nombre as destino
    FROM viajes v
    JOIN buses b ON v.bus_id = b.id
    JOIN rutas r ON v.ruta_id = r.id
    JOIN ciudades c1 ON r.ciudad_origen_id = c1.id
    JOIN ciudades c2 ON r.ciudad_destino_id = c2.id
    WHERE v.id = $viaje_id
";
$result_viaje = $conexion->query($queryViaje);
if (!$result_viaje || $result_viaje->num_rows == 0) {
    unset($_SESSION['asientos_seleccionados']);
    header('Location: index.php');
    exit;
}
$viaje = $result_viaje->fetch_assoc();

$total = 0;
foreach ($asientosSeleccionados as $id => $asiento) {
    if (is_array($asiento) && isset($asiento['precio'])) {
        $total += floatval($asiento['precio']);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Método de Pago - Flores</title>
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
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .header {
            background: #ff9800;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
        }
        .info-viaje {
            background: #333;
            color: white;
            padding: 15px 30px;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-viaje strong {
            color: #ff9800;
        }
        .main-content {
            display: flex;
            padding: 30px;
            gap: 30px;
        }
        .resumen-compra {
            flex: 1;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .metodos-pago {
            flex: 2;
        }
        .resumen-titulo {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff9800;
            font-weight: bold;
        }
        .asiento-resumen {
            background: white;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 3px solid #ff9800;
            font-size: 13px;
        }
        .total-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #ff9800;
        }
        .total-monto {
            font-size: 28px;
            font-weight: bold;
            color: #ff9800;
            text-align: right;
        }
        .metodo-titulo {
            font-size: 22px;
            color: #333;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .metodos-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .metodo-item {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        .metodo-item:hover {
            border-color: #ff9800;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(255, 152, 0, 0.2);
        }
        .metodo-item.seleccionado {
            border-color: #4CAF50;
            background: #e8f5e9;
        }
        .metodo-icono {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .metodo-nombre {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .metodo-desc {
            font-size: 12px;
            color: #666;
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
        }
        .btn-volver {
            background: #f44336;
            color: white;
        }
        .btn-volver:hover {
            background: #d32f2f;
        }
        .btn-pagar {
            background: #4CAF50;
            color: white;
        }
        .btn-pagar:hover {
            background: #45a049;
        }
        .btn-pagar:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .detalles-pago {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            display: none;
        }
        .detalles-titulo {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 13px;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .info-agente {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            font-size: 13px;
            line-height: 1.5;
        }
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
            font-weight: bold;
            border: 1px solid #ffcdd2;
        }
        .info-sesion {
            background: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 11px;
            border-left: 4px solid #2196F3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">FLORES</div>
            <div style="font-size: 16px;">Método de Pago</div>
        </div>
        
        <div class="info-viaje">
            <strong>Ruta:</strong> <?= htmlspecialchars($viaje['origen'] ?? '') ?> - <?= htmlspecialchars($viaje['destino'] ?? '') ?> | 
            <strong>Servicio:</strong> <?= htmlspecialchars($viaje['modelo'] ?? '') ?> | 
            <strong>Hora Viaje:</strong> <?= substr($viaje['hora_salida'] ?? '', 0, 5) ?> |
            <strong>Fecha Viaje:</strong> <?= $viaje['fecha'] ?? '' ?>
        </div>

        <div class="main-content">
            <div class="resumen-compra">
                <!-- Información de depuración -->
                <div class="info-sesion">
                    <strong>Viaje ID:</strong> <?= $viaje_id ?><br>
                    <strong>Asientos mostrados:</strong> <?= count($asientosSeleccionados) ?>
                </div>
                
                <div class="resumen-titulo">RESUMEN DE COMPRA</div>
                
                <?php if (empty($asientosSeleccionados)): ?>
                    <div class="error-message">
                        No hay asientos seleccionados. Por favor, selecciona asientos primero.
                    </div>
                <?php else: ?>
                    <?php foreach ($asientosSeleccionados as $id => $asiento): 
                        // Verificar que todos los datos existan
                        if (!is_array($asiento) || !isset($asiento['pasajero']) || !is_array($asiento['pasajero'])) {
                            continue;
                        }
                        
                        $numero = $asiento['numero'] ?? '';
                        $piso = $asiento['piso'] ?? '';
                        $precio = $asiento['precio'] ?? 0;
                        $pasajero = $asiento['pasajero'];
                        
                        $nombres = $pasajero['nombres'] ?? '';
                        $apellido_paterno = $pasajero['apellido_paterno'] ?? '';
                        $tipo_documento = $pasajero['tipo_documento'] ?? '';
                        $numero_documento = $pasajero['numero_documento'] ?? '';
                    ?>
                    <div class="asiento-resumen">
                        <strong>Asiento <?= htmlspecialchars($numero) ?> (<?= htmlspecialchars($piso) ?>° Piso)</strong><br>
                        Pasajero: <?= htmlspecialchars($nombres) ?> <?= htmlspecialchars($apellido_paterno) ?><br>
                        Documento: <?= htmlspecialchars($tipo_documento) ?> <?= htmlspecialchars($numero_documento) ?><br>
                        <strong>S/ <?= number_format(floatval($precio), 2) ?></strong>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="total-section">
                        <div class="total-monto">
                            TOTAL: S/ <?= number_format($total, 2) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="metodos-pago">
                <div class="metodo-titulo">SELECCIONE SU MÉTODO DE PAGO</div>
                
                <div class="metodos-grid">
                    <div class="metodo-item" onclick="seleccionarMetodo('visa')">
                        <div class="metodo-icono">💳</div>
                        <div class="metodo-nombre">VISA</div>
                        <div class="metodo-desc">Tarjeta Visa</div>
                        <div class="metodo-desc">Pago con tarjeta de crédito/débito</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('mastercard')">
                        <div class="metodo-icono">💳</div>
                        <div class="metodo-nombre">MASTERCARD</div>
                        <div class="metodo-desc">Tarjeta Mastercard</div>
                        <div class="metodo-desc">Pago con tarjeta de crédito/débito</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('yape')">
                        <div class="metodo-icono">📱</div>
                        <div class="metodo-nombre">YAPE</div>
                        <div class="metodo-desc">Pago rápido con Yape</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('plin')">
                        <div class="metodo-icono">📱</div>
                        <div class="metodo-nombre">PLIN</div>
                        <div class="metodo-desc">Pago con billetera Plin</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('efectivo')">
                        <div class="metodo-icono">💵</div>
                        <div class="metodo-nombre">PAGO EN EFECTIVO</div>
                        <div class="metodo-desc">Paga en agentes autorizados</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('transferencia')">
                        <div class="metodo-icono">🏦</div>
                        <div class="metodo-nombre">TRANSFERENCIA</div>
                        <div class="metodo-desc">Transferencia bancaria</div>
                    </div>
                </div>

                <div id="detallesPago" class="detalles-pago">
                    <div class="detalles-titulo" id="tituloDetalles">DETALLES DE PAGO</div>
                    <div id="contenidoDetalles"></div>
                </div>

                <div class="botones">
                    <a href="seleccionar_asientos.php?viaje_id=<?= $viaje_id ?>" class="btn btn-volver">Volver</a>
                    <button type="button" class="btn btn-pagar" id="btnConfirmarPago" onclick="confirmarPago()" disabled>Confirmar y Pagar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let metodoSeleccionado = null;
        
        function seleccionarMetodo(metodo) {
            document.querySelectorAll('.metodo-item').forEach(item => {
                item.classList.remove('seleccionado');
            });
            
            event.currentTarget.classList.add('seleccionado');
            metodoSeleccionado = metodo;
            
            const detallesDiv = document.getElementById('detallesPago');
            const contenidoDiv = document.getElementById('contenidoDetalles');
            const tituloDiv = document.getElementById('tituloDetalles');
            const btnPagar = document.getElementById('btnConfirmarPago');
            
            detallesDiv.style.display = 'block';
            btnPagar.disabled = false;
            
            switch(metodo) {
                case 'visa':
                case 'mastercard':
                    tituloDiv.textContent = 'DETALLES DE TARJETA';
                    contenidoDiv.innerHTML = `
                        <div class="form-group">
                            <label>Número de Tarjeta <span style="color: red;">*</span></label>
                            <input type="text" placeholder="1234 5678 9012 3456" maxlength="16" id="numTarjeta" required>
                        </div>
                        <div class="form-group">
                            <label>Nombre en la Tarjeta <span style="color: red;">*</span></label>
                            <input type="text" placeholder="JUAN PEREZ" id="nombreTarjeta" required>
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <div class="form-group" style="flex: 1;">
                                <label>Fecha Expiración <span style="color: red;">*</span></label>
                                <input type="text" placeholder="MM/AA" id="fechaExp" required>
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label>CVV <span style="color: red;">*</span></label>
                                <input type="password" placeholder="123" maxlength="3" id="cvv" required>
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'yape':
                    tituloDiv.textContent = 'PAGO CON YAPE';
                    contenidoDiv.innerHTML = `
                        <div style="text-align: center;">
                            <div style="font-size: 60px; margin: 20px 0; color: #4CAF50;">📱</div>
                            <p><strong>Instrucciones:</strong></p>
                            <p>1. Abre la app Yape</p>
                            <p>2. Escanea el código QR</p>
                            <p>3. Confirma el pago</p>
                            <div class="info-agente">
                                <p><strong>Número Yape:</strong> 987-654-321</p>
                                <p><strong>Beneficiario:</strong> FLORES BUS</p>
                                <p><strong>Referencia:</strong> Viaje-<?= $viaje_id ?></p>
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'plin':
                    tituloDiv.textContent = 'PAGO CON PLIN';
                    contenidoDiv.innerHTML = `
                        <div style="text-align: center;">
                            <div style="font-size: 60px; margin: 20px 0; color: #2196F3;">📱</div>
                            <p><strong>Instrucciones:</strong></p>
                            <p>1. Abre la app Plin</p>
                            <p>2. Realiza la transferencia</p>
                            <p>3. Guarda el comprobante</p>
                            <div class="info-agente">
                                <p><strong>Número Plin:</strong> 987-654-321</p>
                                <p><strong>Beneficiario:</strong> FLORES BUS</p>
                                <p><strong>Referencia:</strong> Viaje-<?= $viaje_id ?></p>
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'efectivo':
                    tituloDiv.textContent = 'PAGO EN EFECTIVO';
                    contenidoDiv.innerHTML = `
                        <div class="info-agente">
                            <p><strong>🏪 AGENTES AUTORIZADOS</strong></p>
                            <p>• <strong>Agencia Principal:</strong> Av. Principal 123, Lima</p>
                            <p>• <strong>Terminal Norte:</strong> Terminal Norte, Stand 45</p>
                            <p>• <strong>Terminal Sur:</strong> Terminal Sur, Nivel 2</p>
                            <p><strong>⏰ Horario de Atención:</strong> 6:00 AM - 10:00 PM</p>
                            <p><strong>⚠️ IMPORTANTE:</strong></p>
                            <p>• Tienes 24 horas para realizar el pago</p>
                            <p>• Presenta tu código de reserva</p>
                            <p>• La reserva se activa inmediatamente</p>
                        </div>
                    `;
                    break;
                    
                case 'transferencia':
                    tituloDiv.textContent = 'TRANSFERENCIA BANCARIA';
                    contenidoDiv.innerHTML = `
                        <div class="info-agente">
                            <p><strong>🏦 DATOS BANCARIOS</strong></p>
                            <p>• <strong>Banco:</strong> BCP</p>
                            <p>• <strong>Cuenta Corriente:</strong> 123-456789-1-23</p>
                            <p>• <strong>Beneficiario:</strong> FLORES S.A.</p>
                            <p>• <strong>RUC:</strong> 20123456789</p>
                            <p><strong>📋 INSTRUCCIONES:</strong></p>
                            <p>1. Realiza la transferencia por S/ <?= number_format($total, 2) ?></p>
                            <p>2. Envía el comprobante a: <strong>pagos@flores.com</strong></p>
                            <p>3. En asunto escribe: <strong>Viaje-<?= $viaje_id ?></strong></p>
                            <p>4. La reserva se activará en 24 horas</p>
                        </div>
                    `;
                    break;
            }
        }
        
        function validarTarjeta() {
            const numTarjeta = document.getElementById('numTarjeta')?.value || '';
            const nombreTarjeta = document.getElementById('nombreTarjeta')?.value || '';
            const fechaExp = document.getElementById('fechaExp')?.value || '';
            const cvv = document.getElementById('cvv')?.value || '';
            
            if (!numTarjeta || !nombreTarjeta || !fechaExp || !cvv) {
                alert('Complete todos los datos de la tarjeta');
                return false;
            }
            
            // Validar número de tarjeta (solo números, 16 dígitos)
            const numTarjetaLimpio = numTarjeta.replace(/\s/g, '');
            if (!/^\d{16}$/.test(numTarjetaLimpio)) {
                alert('Número de tarjeta inválido. Debe tener 16 dígitos');
                return false;
            }
            
            // Validar fecha de expiración (MM/AA)
            if (!/^\d{2}\/\d{2}$/.test(fechaExp)) {
                alert('Formato de fecha inválido. Use MM/AA (ej: 12/25)');
                return false;
            }
            
            // Validar CVV (3 dígitos)
            if (!/^\d{3}$/.test(cvv)) {
                alert('CVV inválido. Debe tener 3 dígitos');
                return false;
            }
            
            return true;
        }
        
        function confirmarPago() {
            if (!metodoSeleccionado) {
                alert('Seleccione un método de pago');
                return;
            }
            
            // Validar datos según el método
            if (metodoSeleccionado === 'visa' || metodoSeleccionado === 'mastercard') {
                if (!validarTarjeta()) {
                    return;
                }
            }
            
            const mensaje = `¿Confirmar el pago de S/ <?= number_format($total, 2) ?>?\n\nMétodo: ${metodoSeleccionado.toUpperCase()}\nAsientos: <?= count($asientosSeleccionados) ?>\nTotal: S/ <?= number_format($total, 2) ?>`;
            
            if (confirm(mensaje)) {
                // Crear formulario para enviar datos
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'procesar_pago.php';
                
                const inputMetodo = document.createElement('input');
                inputMetodo.type = 'hidden';
                inputMetodo.name = 'metodo_pago';
                inputMetodo.value = metodoSeleccionado;
                form.appendChild(inputMetodo);
                
                const inputMonto = document.createElement('input');
                inputMonto.type = 'hidden';
                inputMonto.name = 'monto_total';
                inputMonto.value = '<?= $total ?>';
                form.appendChild(inputMonto);
                
                const inputViaje = document.createElement('input');
                inputViaje.type = 'hidden';
                inputViaje.name = 'viaje_id';
                inputViaje.value = '<?= $viaje_id ?>';
                form.appendChild(inputViaje);
                
                // Agregar datos de tarjeta si es necesario
                if (metodoSeleccionado === 'visa' || metodoSeleccionado === 'mastercard') {
                    const inputTarjeta = document.createElement('input');
                    inputTarjeta.type = 'hidden';
                    inputTarjeta.name = 'num_tarjeta';
                    inputTarjeta.value = document.getElementById('numTarjeta').value.replace(/\s/g, '');
                    form.appendChild(inputTarjeta);
                }
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>