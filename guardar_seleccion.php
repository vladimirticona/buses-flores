<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viaje_id = intval($_POST['viaje_id']);
    $asientos = json_decode($_POST['asientos'], true);
    
    $_SESSION['viaje_id'] = $viaje_id;
    $_SESSION['asientos_seleccionados'] = $asientos;
    
    echo json_encode(['success' => true, 'message' => 'Selección guardada']);
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>