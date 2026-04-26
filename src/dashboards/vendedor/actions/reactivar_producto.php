<?php
session_start();
require_once '../../../db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    echo json_encode(['status' => 'error', 'message' => 'Sesión no válida']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = $_POST['id'] ?? null;
    $id_vendedor = $_SESSION['user_id'];

    try {
        $stmt = $pdo->prepare("UPDATE productos SET estado = 'disponible' WHERE id = ? AND id_vendedor = ?");
        $result = $stmt->execute([$id_producto, $id_vendedor]);

        if ($result && $stmt->rowCount() > 0) {
            echo json_encode(['status' => 'success', 'message' => 'Producto reactivado']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se pudo reactivar']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}