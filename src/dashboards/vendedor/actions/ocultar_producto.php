<?php
session_start();
require_once '../../../db.php'; // Subimos 3 niveles para llegar a db.php
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    echo json_encode(['status' => 'error', 'message' => 'Sesión no válida']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = $_POST['id'] ?? null;
    $id_vendedor = $_SESSION['user_id'];

    if (!$id_producto) {
        echo json_encode(['status' => 'error', 'message' => 'ID de producto no proporcionado']);
        exit;
    }

    try {
        // Verificamos que el producto pertenezca al vendedor por seguridad
        $stmt = $pdo->prepare("UPDATE productos SET estado = 'oculto' WHERE id = ? AND id_vendedor = ?");
        $result = $stmt->execute([$id_producto, $id_vendedor]);

        if ($result && $stmt->rowCount() > 0) {
            echo json_encode(['status' => 'success', 'message' => 'Producto ocultado correctamente']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se pudo actualizar el producto']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error de base de datos: ' . $e->getMessage()]);
    }
}