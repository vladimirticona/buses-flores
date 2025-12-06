<?php
$host = 'localhost';
$usuario = 'root';
$password = '';
$database = 'buses_sistema';

$conexion = new mysqli($host, $usuario, $password, $database);

if ($conexion->connect_error) {
    die(json_encode(['error' => 'Conexión fallida: ' . $conexion->connect_error]));
}

$conexion->set_charset("utf8");
?>