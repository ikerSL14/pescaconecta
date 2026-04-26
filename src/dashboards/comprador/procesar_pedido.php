<?php
session_start();
require_once '../../db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($_SESSION['user_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Datos insuficientes']);
    exit;
}

$user_id = $_SESSION['user_id'];
$telefono = $data['telefono'];
$fecha_entrega = $data['fecha'];
$direccion = $data['direccion'];

try {
    $pdo->beginTransaction();

    // 1. Obtener productos del carrito
    $stmtCart = $pdo->prepare("SELECT c.*, p.precio_kg, p.id_vendedor FROM carrito c 
                               JOIN productos p ON c.id_producto = p.id 
                               WHERE c.id_comprador = ?");
    $stmtCart->execute([$user_id]);
    $items = $stmtCart->fetchAll();

    if (empty($items)) {
        throw new Exception("El carrito está vacío.");
    }

    $totalGeneral = 0;
    foreach ($items as $item) {
        $totalGeneral += ($item['cantidad_kg'] * $item['precio_kg']);
    }

    // 3. Insertar en 'pedidos' con los nuevos campos
    $sqlPedido = "INSERT INTO pedidos (id_comprador, total_pagado, telefono, direccion, fecha_entrega_estimada, estado, fecha_pedido) 
                  VALUES (?, ?, ?, ?, ?, 'pendiente', NOW())";
    $stmtPedido = $pdo->prepare($sqlPedido);
    $stmtPedido->execute([$user_id, $totalGeneral, $telefono, $direccion, $fecha_entrega]);
    
    $id_pedido = $pdo->lastInsertId();

    // 4. Detalles, Ventas y Stock
    foreach ($items as $item) {
        $subtotal = $item['cantidad_kg'] * $item['precio_kg'];

        // Detalles_pedido
        $sqlDetalle = "INSERT INTO detalles_pedido (id_pedido, id_producto, id_vendedor, cantidad_kg, precio_unitario, subtotal) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sqlDetalle)->execute([
            $id_pedido, $item['id_producto'], $item['id_vendedor'], 
            $item['cantidad_kg'], $item['precio_kg'], $subtotal
        ]);

        // Ventas
        $sqlVenta = "INSERT INTO ventas (id_producto, id_vendedor, id_comprador, cantidad_kg, precio_unitario, ingreso_total, fecha_venta) 
                     VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $pdo->prepare($sqlVenta)->execute([
            $item['id_producto'], $item['id_vendedor'], $user_id, 
            $item['cantidad_kg'], $item['precio_kg'], $subtotal
        ]);

        // Stock
        $sqlUpdateStock = "UPDATE productos SET stock_kg = stock_kg - ? WHERE id = ?";
        $pdo->prepare($sqlUpdateStock)->execute([$item['cantidad_kg'], $item['id_producto']]);
    }

    // 5. Limpiar carrito
    $stmtClear = $pdo->prepare("DELETE FROM carrito WHERE id_comprador = ?");
    $stmtClear->execute([$user_id]);

    $pdo->commit();
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}