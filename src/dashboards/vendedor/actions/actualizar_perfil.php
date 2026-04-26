<?php
session_start();
require_once '../../../db.php';
header('Content-Type: application/json');

$id = $_SESSION['user_id'];
$nombre = $_POST['nombre'];
$ap = $_POST['apellido_paterno'];
$am = $_POST['apellido_materno'];
$email = $_POST['email'];
$new_pass = $_POST['new_pass'];
$confirm_pass = $_POST['confirm_pass'];

try {
    // Validar si el correo ya existe en otro usuario
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'El correo ya está en uso.']);
        exit;
    }

    // Actualizar datos básicos
    $sql = "UPDATE usuarios SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, email = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $ap, $am, $email, $id]);

    // Actualizar contraseña si se proporcionó
    if (!empty($new_pass)) {
        if ($new_pass !== $confirm_pass) {
            echo json_encode(['status' => 'error', 'message' => 'Las contraseñas no coinciden.']);
            exit;
        }
        $pass_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $stmt->execute([$pass_hashed, $id]);
    }

    echo json_encode(['status' => 'success', 'message' => 'Perfil actualizado correctamente']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}