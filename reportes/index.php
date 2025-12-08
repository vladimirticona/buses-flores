<!-- ========================================
     MENÚ DE REPORTES
     reportes/index.php
     ======================================== -->
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Sistema Flores</title>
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
            padding: 40px 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        .header h1 {
            font-size: 48px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .header p {
            font-size: 18px;
            opacity: 0.9;
        }
        .reportes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .reporte-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .reporte-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .reporte-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .reporte-titulo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .reporte-descripcion {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .btn-ver-reporte {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-ver-reporte:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: scale(1.05);
        }
        .reporte-card.naranja .btn-ver-reporte {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        }
        .reporte-card.naranja .btn-ver-reporte:hover {
            background: linear-gradient(135deg, #f57c00 0%, #ff9800 100%);
        }
        .btn-volver {
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 15px 40px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            margin-top: 20px;
            text-align: center;
        }
        .btn-volver:hover {
            background: #f5f5f5;
            transform: scale(1.05);
        }
        .caracteristicas {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
        .caracteristicas ul {
            list-style: none;
            color: #555;
            font-size: 13px;
            line-height: 1.8;
        }
        .caracteristicas li:before {
            content: "✓ ";
            color: #4CAF50;
            font-weight: bold;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 REPORTES DEL SISTEMA</h1>
            <p>Empresa de Transportes FLORES</p>
        </div>

        <div class="reportes-grid">
            <!-- REPORTE 1 -->
            <div class="reporte-card">
                <div class="reporte-icon">📈</div>
                <div class="reporte-titulo">Reservas del Día por Ruta</div>
                <div class="reporte-descripcion">
                    Reporte completo de ventas diarias con desglose por ruta, horarios, 
                    ocupación de asientos e ingresos generados. Ideal para análisis de 
                    rendimiento y planificación operativa.
                </div>
                <div class="caracteristicas">
                    <ul>
                        <li>Ocupación en tiempo real</li>
                        <li>Ingresos por viaje</li>
                        <li>Estadísticas de disponibilidad</li>
                        <li>Comparativa por horarios</li>
                    </ul>
                </div>
                <a href="reporte_reservas_dia.php" class="btn-ver-reporte">
                    Ver Reporte →
                </a>
            </div>

            <!-- REPORTE 2 -->
            <div class="reporte-card naranja">
                <div class="reporte-icon">👥</div>
                <div class="reporte-titulo">Pasajeros por Viaje</div>
                <div class="reporte-descripcion">
                    Lista detallada de todos los pasajeros confirmados para un viaje específico. 
                    Incluye datos personales, asientos asignados y método de pago. 
                    Esencial para verificación al embarque.
                </div>
                <div class="caracteristicas">
                    <ul>
                        <li>Información completa de pasajeros</li>
                        <li>Distribución por pisos</li>
                        <li>Estadísticas demográficas</li>
                        <li>Lista para chequeo de embarque</li>
                    </ul>
                </div>
                <a href="reporte_pasajeros_viaje.php" class="btn-ver-reporte">
                    Ver Reporte →
                </a>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="../index.php" class="btn-volver">← Volver al Sistema</a>
        </div>

        <div style="margin-top: 40px; padding: 25px; background: rgba(255, 255, 255, 0.95); border-radius: 10px; color: #333; font-size: 13px;">
            <strong>📌 Nota sobre los Reportes:</strong>
            <ul style="margin: 15px 0 0 25px; line-height: 1.8;">
                <li><strong>Filtrado por fecha:</strong> Ambos reportes permiten seleccionar la fecha específica a consultar</li>
                <li><strong>Impresión:</strong> Todos los reportes incluyen botón de impresión optimizada</li>
                <li><strong>Actualización:</strong> Los datos se muestran en tiempo real desde la base de datos</li>
                <li><strong>Exportación:</strong> Puedes usar Ctrl+P para guardar como PDF</li>
            </ul>
        </div>
    </div>
</body>
</html>