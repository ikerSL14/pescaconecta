<?php
session_start();
require_once '../../../db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$id_vendedor = $_SESSION['user_id'];
$id_producto = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];
$tipo = $_POST['tipo_producto'];

try {
    // 1. Obtener la imagen actual
    $stmtImg = $pdo->prepare("SELECT imagen_url FROM productos WHERE id = ? AND id_vendedor = ?");
    $stmtImg->execute([$id_producto, $id_vendedor]);
    $productoActual = $stmtImg->fetch();

    if (!$productoActual) {
        echo json_encode(['status' => 'error', 'message' => 'Producto no encontrado']);
        exit;
    }

    $nombreImagen = $productoActual['imagen_url']; 

    // 2. Si se subió una nueva imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        // Formatos permitidos consistentes con publicar_producto.php
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['imagen']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            // USANDO TU NOMENCLATURA: v_{ID_VENDEDOR}_{TIMESTAMP}.{EXT}
            $nuevoNombreImg = "v_" . $id_vendedor . "_p_" . $id_producto . "_" . time() . "." . $ext;
            $rutaDestino = "../../../uploads/productos/" . $nuevoNombreImg;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                // Borrar imagen anterior si existe físicamente
                $rutaVieja = "../../../uploads/productos/" . $productoActual['imagen_url'];
                if (file_exists($rutaVieja) && !empty($productoActual['imagen_url'])) {
                    unlink($rutaVieja);
                }
                $nombreImagen = $nuevoNombreImg;
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Formato de imagen no permitido']);
            exit;
        }
    }

    // 3. Actualizar la base de datos
    $sql = "UPDATE productos SET 
            nombre = ?, 
            descripcion = ?, 
            precio_kg = ?, 
            stock_kg = ?, 
            categoria = ?, 
            imagen_url = ? 
            WHERE id = ? AND id_vendedor = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $descripcion, $precio, $cantidad, $tipo, $nombreImagen, $id_producto, $id_vendedor]);

    echo json_encode(['status' => 'success', 'message' => 'Producto actualizado correctamente']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}