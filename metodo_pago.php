<?php
session_start();
include 'config.php';

if (!isset($_SESSION['asientos_seleccionados']) || empty($_SESSION['asientos_seleccionados'])) {
    header('Location: index.php');
    exit;
}

$viaje_id = $_SESSION['viaje_id'];
$asientosSeleccionados = $_SESSION['asientos_seleccionados'];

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

$total = 0;
foreach ($asientosSeleccionados as $asiento) {
    $total += $asiento['precio'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metodo de Pago - Flores</title>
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">FLORES</div>
            <div style="font-size: 16px;">Metodo de Pago</div>
        </div>
        
        <div class="info-viaje">
            <strong>Ruta:</strong> <?= htmlspecialchars($viaje['origen']) ?> - <?= htmlspecialchars($viaje['destino']) ?> | 
            <strong>Servicio:</strong> <?= htmlspecialchars($viaje['modelo']) ?> | 
            <strong>Hora Viaje:</strong> <?= substr($viaje['hora_salida'], 0, 5) ?> |
            <strong>Fecha Viaje:</strong> <?= $viaje['fecha'] ?>
        </div>

        <div class="main-content">
            <div class="resumen-compra">
                <div class="resumen-titulo">RESUMEN DE COMPRA</div>
                
                <?php foreach ($asientosSeleccionados as $id => $asiento): ?>
                <div class="asiento-resumen">
                    <strong>Asiento <?= $asiento['numero'] ?> (<?= $asiento['piso'] ?> Piso)</strong><br>
                    Pasajero: <?= $asiento['pasajero']['nombres'] ?> <?= $asiento['pasajero']['apellido_paterno'] ?><br>
                    Documento: <?= $asiento['pasajero']['tipo_documento'] ?> <?= $asiento['pasajero']['numero_documento'] ?><br>
                    <strong>S/ <?= number_format($asiento['precio'], 2) ?></strong>
                </div>
                <?php endforeach; ?>
                
                <div class="total-section">
                    <div class="total-monto">
                        TOTAL: S/ <?= number_format($total, 2) ?>
                    </div>
                </div>
            </div>

            <div class="metodos-pago">
                <div class="metodo-titulo">SELECCIONE SU METODO DE PAGO</div>
                
                <div class="metodos-grid">
                    <div class="metodo-item" onclick="seleccionarMetodo('visa')">
                        <div class="metodo-icono">CC</div>
                        <div class="metodo-nombre">VISA</div>
                        <div class="metodo-desc">Tarjeta Visa</div>
                        <div class="metodo-desc">Pago con tarjeta de credito/debito</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('mastercard')">
                        <div class="metodo-icono">CC</div>
                        <div class="metodo-nombre">MASTERCARD</div>
                        <div class="metodo-desc">Tarjeta Mastercard</div>
                        <div class="metodo-desc">Pago con tarjeta de credito/debito</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('yape')">
                        <div class="metodo-icono">Y</div>
                        <div class="metodo-nombre">YAPE</div>
                        <div class="metodo-desc">Pago rapido con Yape</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('plin')">
                        <div class="metodo-icono">P</div>
                        <div class="metodo-nombre">PLIN</div>
                        <div class="metodo-desc">Pago con billetera Plin</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('efectivo')">
                        <div class="metodo-icono">$</div>
                        <div class="metodo-nombre">PAGO EN EFECTIVO</div>
                        <div class="metodo-desc">Paga en agentes autorizados</div>
                    </div>
                    
                    <div class="metodo-item" onclick="seleccionarMetodo('transferencia')">
                        <div class="metodo-icono">B</div>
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
                            <label>Numero de Tarjeta</label>
                            <input type="text" placeholder="1234 5678 9012 3456" maxlength="16" id="numTarjeta">
                        </div>
                        <div class="form-group">
                            <label>Nombre en la Tarjeta</label>
                            <input type="text" placeholder="JUAN PEREZ" id="nombreTarjeta">
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <div class="form-group" style="flex: 1;">
                                <label>Fecha Expiracion</label>
                                <input type="text" placeholder="MM/AA" id="fechaExp">
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label>CVV</label>
                                <input type="password" placeholder="123" maxlength="3" id="cvv">
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'yape':
                    tituloDiv.textContent = 'PAGO CON YAPE';
                    contenidoDiv.innerHTML = `
                        <div style="text-align: center;">
                            <div style="font-size: 80px; margin: 20px 0;">Y</div>
                            <p>Escanea el codigo QR con la app Yape</p>
                            <p><strong>Numero Yape:</strong> 987-654-321</p>
                            <p><strong>Beneficiario:</strong> FLORES BUS</p>
                        </div>
                    `;
                    break;
                    
                case 'plin':
                    tituloDiv.textContent = 'PAGO CON PLIN';
                    contenidoDiv.innerHTML = `
                        <div style="text-align: center;">
                            <div style="font-size: 80px; margin: 20px 0;">P</div>
                            <p>Realiza el pago desde tu app Plin</p>
                            <p><strong>Numero Plin:</strong> 987-654-321</p>
                            <p><strong>Beneficiario:</strong> FLORES BUS</p>
                        </div>
                    `;
                    break;
                    
                case 'efectivo':
                    tituloDiv.textContent = 'PAGO EN EFECTIVO';
                    contenidoDiv.innerHTML = `
                        <div class="info-agente">
                            <p><strong>Agentes Autorizados:</strong></p>
                            <p>* Agencia Principal: Av. Principal 123, Lima</p>
                            <p>* Terminal Norte: Terminal Norte, Stand 45</p>
                            <p>* Terminal Sur: Terminal Sur, Nivel 2</p>
                            <p><strong>Horario:</strong> 6:00 AM - 10:00 PM</p>
                            <p><strong>Tienes 24 horas para realizar el pago.</strong></p>
                        </div>
                    `;
                    break;
                    
                case 'transferencia':
                    tituloDiv.textContent = 'TRANSFERENCIA BANCARIA';
                    contenidoDiv.innerHTML = `
                        <div class="info-agente">
                            <p><strong>Datos Bancarios:</strong></p>
                            <p>* Banco: BCP</p>
                            <p>* Cuenta: 123-456789-1-23</p>
                            <p>* Beneficiario: FLORES S.A.</p>
                            <p>* RUC: 20123456789</p>
                            <p><strong>Importante:</strong></p>
                            <p>1. Enviar comprobante a: pagos@flores.com</p>
                            <p>2. Referencia: Viaje-<?= $viaje_id ?></p>
                            <p>3. La reserva se activara en 24 horas</p>
                        </div>
                    `;
                    break;
            }
        }
        
        function confirmarPago() {
            if (!metodoSeleccionado) {
                alert('Seleccione un metodo de pago');
                return;
            }
            
            if (metodoSeleccionado === 'visa' || metodoSeleccionado === 'mastercard') {
                const numTarjeta = document.getElementById('numTarjeta')?.value || '';
                const nombreTarjeta = document.getElementById('nombreTarjeta')?.value || '';
                const fechaExp = document.getElementById('fechaExp')?.value || '';
                const cvv = document.getElementById('cvv')?.value || '';
                
                if (!numTarjeta || !nombreTarjeta || !fechaExp || !cvv) {
                    alert('Complete todos los datos de la tarjeta');
                    return;
                }
                
                if (numTarjeta.length !== 16) {
                    alert('Numero de tarjeta invalido');
                    return;
                }
                
                if (cvv.length !== 3) {
                    alert('CVV invalido');
                    return;
                }
            }
            
            if (confirm('Confirmar el pago de S/ <?= number_format($total, 2) ?>?')) {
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
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>