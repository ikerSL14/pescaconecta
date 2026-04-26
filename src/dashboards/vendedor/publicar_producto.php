<?php
session_start();
require_once '../../db.php'; 
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    echo json_encode(['status' => 'error', 'message' => 'Acceso no autorizado']);
    exit();
}

$response = ['status' => 'error', 'message' => 'Algo salió mal'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_vendedor = $_SESSION['user_id'];
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = $_POST['precio'] ?? 0;
    $cantidad = $_POST['cantidad'] ?? 0;
    $categoria = $_POST['tipo_producto'] ?? '';

    // 1. Validaciones básicas
    if (empty($nombre) || empty($precio) || empty($cantidad) || empty($categoria) || !isset($_FILES['imagen'])) {
        $response['message'] = 'Todos los campos son obligatorios.';
    } else {
        try {
            // Iniciar una transacción por seguridad
            $pdo->beginTransaction();

            // 2. Insertar PRIMERO el producto con imagen_url vacía para obtener el ID
            $sql = "INSERT INTO productos (id_vendedor, nombre, descripcion, precio_kg, stock_kg, categoria, imagen_url) 
                    VALUES (?, ?, ?, ?, ?, ?, '')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_vendedor, $nombre, $descripcion, $precio, $cantidad, $categoria]);
            
            // Obtenemos el ID generado
            $id_nuevo_producto = $pdo->lastInsertId();

            // 3. Procesar la imagen con el nuevo ID
            $imagen = $_FILES['imagen'];
            $extension = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));
            $formatos_permitidos = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($extension, $formatos_permitidos)) {
                throw new Exception("Formato de imagen no permitido.");
            }

            // Nomenclatura PRO: v_{ID_VENDEDOR}_p_{ID_PRODUCTO}_{TIMESTAMP}.{EXT}
            $nuevo_nombre_img = "v_" . $id_vendedor . "_p_" . $id_nuevo_producto . "_" . time() . "." . $extension;
            $ruta_destino = "../../uploads/productos/" . $nuevo_nombre_img;

            // 4. Subir archivo y actualizar DB
            if (move_uploaded_file($imagen['tmp_name'], $ruta_destino)) {
                
                $updateSql = "UPDATE productos SET imagen_url = ? WHERE id = ?";
                $pdo->prepare($updateSql)->execute([$nuevo_nombre_img, $id_nuevo_producto]);

                // Si todo salió bien, confirmamos la transacción
                $pdo->commit();

                $response['status'] = 'success';
                $response['message'] = '¡Producto publicado con éxito!';
            } else {
                throw new Exception("Error al subir la imagen al servidor.");
            }

        } catch (Exception $e) {
            // Si algo falla (formato, subida, etc), deshacemos el INSERT inicial
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $response['message'] = $e->getMessage();
        }
    }
}

echo json_encode($response);