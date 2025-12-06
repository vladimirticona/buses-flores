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
            font-family: Arial, sans-serif;
        }
        header {
            background-color: #f5f5f5;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logo {
            font-weight: bold;
            color: #e74c3c;
            font-size: 28px;
        }
        .header-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        .header-menu a {
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 30px;
            color: white;
            text-align: left;
            position: relative;
        }
        .hero h1 {
            font-size: 48px;
            margin-bottom: 30px;
            font-weight: bold;
        }
        .subtitle {
            background: #ff9800;
            padding: 20px 30px;
            text-align: center;
            font-size: 20px;
            color: white;
            font-style: italic;
        }
        .search-section {
            background: #2196F3;
            padding: 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .form-group {
            flex: 1;
            min-width: 150px;
        }
        .form-group label {
            display: block;
            color: white;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 12px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-buscar {
            background: #00897b;
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            min-width: 120px;
        }
        .btn-buscar:hover {
            background: #00695c;
        }
        .resultado {
            padding: 30px;
        }
        .hidden {
            display: none;
        }
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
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
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <h1>Hoy empezamos el cambio</h1>
        </div>
        <div class="subtitle">Compra tu pasaje en linea</div>
        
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
                <button type="button" class="btn-buscar" onclick="buscarViajes()">Buscar</button>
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

            document.getElementById('resultados').innerHTML = '<div class="loading">Buscando viajes...</div>';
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
                document.getElementById('resultados').innerHTML = '<p style="color: red; padding: 20px;">Error al buscar viajes</p>';
            });
        }

        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            buscarViajes();
        });
    </script>
</body>
</html>