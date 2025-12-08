<?php
session_start();
include 'config.php';

$ciudades = $conexion->query("SELECT * FROM ciudades");
$ciudadesArray = [];
while($row = $ciudades->fetch_assoc()) {
    $ciudadesArray[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flores - Compra tu Pasaje en Línea</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-image: url('busFlores.png');
            background-size: cover; /* Cubre toda la pantalla */
            background-position: center center; /* Centra la imagen */
            background-repeat: no-repeat; /* No repite la imagen */
            background-attachment: fixed; /* Fija la imagen al hacer scroll */
            min-height: 100vh; /* Altura mínima de toda la ventana */
            background-color: #f0f0f0; /* Color de fondo si la imagen no carga */
        }
        
        /* Overlay sutil para mejor contraste */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.15); /* Muy sutil - 15% de blanco */
            z-index: -1; /* Detrás del contenido */
        }
        
        /* Añadir un gradiente sutil para profundidad */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.05) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0.05) 100%
            );
            z-index: -1;
            pointer-events: none;
        }
        
        header {
            background-color: rgba(245, 245, 245, 0.92); /* 92% opaco */
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-bottom: 3px solid #e74c3c;
            backdrop-filter: blur(4px); /* Efecto de desenfoque sutil */
        }
        .logo {
            font-weight: bold;
            color: #e74c3c;
            font-size: 32px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            letter-spacing: 1px;
        }
        .header-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        .header-menu a {
            color: #333;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .header-menu a:hover {
            color: #e74c3c;
            background-color: rgba(231, 76, 60, 0.1);
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.92); /* 92% opaco */
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .hero {
            background: linear-gradient(135deg, 
                rgba(102, 126, 234, 0.85) 0%, 
                rgba(118, 75, 162, 0.85) 100%);
            padding: 70px 40px;
            color: white;
            text-align: left;
            position: relative;
            border-bottom: 4px solid #ff9800;
        }
        .hero h1 {
            font-size: 52px;
            margin-bottom: 20px;
            font-weight: bold;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
            line-height: 1.2;
        }
        .subtitle {
            background: rgba(255, 152, 0, 0.95); /* 95% opaco */
            padding: 22px 30px;
            text-align: center;
            font-size: 22px;
            color: white;
            font-style: italic;
            font-weight: 500;
            letter-spacing: 1px;
            border-bottom: 3px solid #ff5722;
        }
        .search-section {
            background: linear-gradient(135deg, 
                rgba(33, 150, 243, 0.92) 0%, 
                rgba(33, 150, 243, 0.85) 100%);
            padding: 35px 30px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: flex-end;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .form-group {
            flex: 1;
            min-width: 180px;
        }
        .form-group label {
            display: block;
            color: white;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 14px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
            letter-spacing: 0.5px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 15px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.4),
                        0 4px 8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .btn-buscar {
            background: linear-gradient(135deg, #00897b 0%, #00695c 100%);
            color: white;
            padding: 14px 45px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            min-width: 130px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            letter-spacing: 1px;
        }
        .btn-buscar:hover {
            background: linear-gradient(135deg, #00695c 0%, #004d40 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .btn-buscar:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .resultado {
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            min-height: 200px;
        }
        .hidden {
            display: none;
        }
        .loading {
            text-align: center;
            padding: 60px;
            color: #666;
            font-size: 18px;
        }
        .loading:after {
            content: '...';
            animation: dots 1.5s steps(4, end) infinite;
        }
        
        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60%, 100% { content: '...'; }
        }
        
        /* Responsive para pantallas pequeñas */
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                border-radius: 8px;
            }
            
            .hero {
                padding: 40px 20px;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .search-section {
                padding: 25px 20px;
                flex-direction: column;
            }
            
            .form-group {
                min-width: 100%;
            }
            
            .btn-buscar {
                width: 100%;
            }
            
            .header-menu {
                gap: 15px;
            }
            
            .logo {
                font-size: 24px;
            }
        }
        
        /* Estilo para la fecha */
        input[type="date"] {
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Flores</div>
        <div class="header-menu">
            <a href="#">Mis compras por internet</a>
            <a href="#">Mi documento electronico</a>
            <a href="#">Seguimiento de envios</a>
            <a href="reportes/index.php">📊 Reportes</a>
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <h1>Hoy empezamos el cambio</h1>
        </div>
        <div class="subtitle">Compra tu pasaje en línea</div>
        
        <form id="searchForm" method="POST" action="javascript:void(0);">
            <div class="search-section">
                <div class="form-group">
                    <label>ORIGEN *</label>
                    <select name="origen_id" id="origen_id" required>
                        <option value="">Seleccionar</option>
                        <?php foreach($ciudadesArray as $ciudad): ?>
                            <option value="<?= $ciudad['id'] ?>"><?= htmlspecialchars($ciudad['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>DESTINO *</label>
                    <select name="destino_id" id="destino_id" required>
                        <option value="">Seleccionar</option>
                        <?php foreach($ciudadesArray as $ciudad): ?>
                            <option value="<?= $ciudad['id'] ?>"><?= htmlspecialchars($ciudad['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>SALIDA *</label>
                    <input type="date" id="fecha_salida" name="fecha_salida" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>RETORNO (OPCIONAL)</label>
                    <input type="date" id="fecha_retorno" name="fecha_retorno">
                </div>
                <button type="button" class="btn-buscar" onclick="buscarViajes()">BUSCAR</button>
            </div>
        </form>

        <div id="resultados" class="resultado hidden"></div>
    </div>

    <script>
        function buscarViajes() {
            const origen = document.getElementById('origen_id').value;
            const destino = document.getElementById('destino_id').value;
            const fecha = document.getElementById('fecha_salida').value;

            if (!origen || !destino || !fecha) {
                alert('Por favor completa los campos requeridos');
                return;
            }

            document.getElementById('resultados').innerHTML = '<div class="loading">Buscando viajes</div>';
            document.getElementById('resultados').classList.remove('hidden');

            const formData = new FormData();
            formData.append('origen_id', origen);
            formData.append('destino_id', destino);
            formData.append('fecha_salida', fecha);

            fetch('buscar_viajes.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('resultados').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('resultados').innerHTML = 
                    '<div style="padding: 40px; text-align: center; color: #e74c3c;">' +
                    '<p style="font-size: 18px; margin-bottom: 10px;">❌ Error al buscar viajes</p>' +
                    '<p style="font-size: 14px;">Por favor intenta nuevamente</p>' +
                    '</div>';
            });
        }

        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            buscarViajes();
        });
        
        // Validar que la fecha de retorno no sea anterior a la de salida
        document.getElementById('fecha_salida').addEventListener('change', function() {
            const salida = this.value;
            const retorno = document.getElementById('fecha_retorno');
            
            if (retorno.value && retorno.value < salida) {
                retorno.value = '';
                alert('La fecha de retorno no puede ser anterior a la fecha de salida');
            }
            
            // Establecer la fecha mínima para retorno
            retorno.min = salida;
        });
        
        // Formatear fecha de retorno en placeholder
        document.addEventListener('DOMContentLoaded', function() {
            const fechaRetorno = document.getElementById('fecha_retorno');
            fechaRetorno.placeholder = 'dd / mm / aaaa';
            
            // Añadir efectos de hover a todos los botones
            const buttons = document.querySelectorAll('button');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Añadir efectos a los selects
            const selects = document.querySelectorAll('select');
            selects.forEach(select => {
                select.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-1px)';
                });
                select.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>