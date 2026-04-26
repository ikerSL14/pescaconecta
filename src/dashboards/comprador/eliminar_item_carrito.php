<?php
session_start();
require_once '../../db.php';

// Recibimos el ID del producto a eliminar
$data = json_decode(file_get_contents('php://input'), true);
$id_producto = $data['id_producto'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;

if ($id_producto && $user_id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM carrito WHERE id_comprador = ? AND id_producto = ?");
        $stmt->execute([$user_id, $id_producto]);
        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Datos insuficientes']);
}