<?php
// actualizar_estado_pedido.php
session_start();
require_once '../../../db.php'; // Asegúrate de que esta ruta sea correcta

// Obligamos a PHP a responder en formato JSON
header('Content-Type: application/json');

// Recibimos el JSON de fetch
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validación de sesión
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit();
}

// Validación de datos
if (!isset($data['id_pedido']) || !isset($data['nuevo_estado'])) {
    echo json_encode(['status' => 'error', 'message' => 'Datos insuficientes']);
    exit();
}

try {
    $id_pedido = $data['id_pedido'];
    $nuevo_estado = $data['nuevo_estado'];

    // Actualizamos el estado en la tabla pedidos
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->execute([$nuevo_estado, $id_pedido]);
    
    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    // Si falla la BD, mandamos el error en JSON
    echo json_encode(['status' => 'error', 'message' => 'Error al actualizar: ' . $e->getMessage()]);
}