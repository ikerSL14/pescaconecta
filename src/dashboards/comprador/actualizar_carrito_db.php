<?php
session_start();
require_once '../../db.php';

$data = json_decode(file_get_contents('php://input'), true);

if ($data && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    try {
        // 1. Limpiamos el carrito previo del comprador
        // CAMBIO: id_usuario -> id_comprador
        $stmt = $pdo->prepare("DELETE FROM carrito WHERE id_comprador = ?");
        $stmt->execute([$user_id]);

        // 2. Insertamos los productos actuales
        // CAMBIO: id_usuario -> id_comprador
        $sql = "INSERT INTO carrito (id_comprador, id_producto, cantidad_kg) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        foreach ($data as $item) {
            $stmt->execute([$user_id, $item['id'], $item['kg']]);
        }

        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        // Si hay un error en SQL, devolvemos un error 500 para que el 'fetch' de JS no te redirija
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

} else {
    http_response_code(400);
}
?>