<?php
session_start();
require_once '../../db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$id = $_SESSION['user_id'];
$nombre = $_POST['nombre'];
$apellido_paterno = $_POST['apellido_paterno'];
$apellido_materno = $_POST['apellido_materno'];
$email = $_POST['email'];
$new_pass = $_POST['new_pass'];

try {
    // Consulta base
    $sql = "UPDATE usuarios SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, email = ? WHERE id = ?";
    $params = [$nombre, $apellido_paterno, $apellido_materno, $email, $id];

    // Si el usuario escribió algo en el campo de contraseña
    if (!empty($new_pass)) {
        $hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);
        $sql = "UPDATE usuarios SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, email = ?, password = ? WHERE id = ?";
        $params = [$nombre, $apellido_paterno, $apellido_materno, $email, $hashed_pass, $id];
    }
    $_SESSION['user_nombre'] = $_POST['nombre'];

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}