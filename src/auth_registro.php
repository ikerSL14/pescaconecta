<?php
require_once 'db.php';
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Algo salió mal'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $ap_paterno = trim($_POST['apellido_paterno'] ?? '');
    $ap_materno = trim($_POST['apellido_materno'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    // Validaciones
    if (empty($nombre) || empty($ap_paterno) || empty($email) || empty($pass) || empty($tipo)) {
        $response['message'] = 'Por favor, llena todos los campos obligatorios.';
    } elseif ($pass !== $confirm_pass) {
        $response['message'] = 'Las contraseñas no coinciden.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'El formato de correo no es válido.';
    } else {
        try {
            // Verificar si el correo ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $response['message'] = 'Este correo ya está registrado.';
            } else {
                // Insertar nuevo usuario
                $sql = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, email, password, tipo) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                
                // Hasheamos la contraseña por seguridad
                $pass_hashed = password_hash($pass, PASSWORD_BCRYPT);
                
                $stmt = $pdo->prepare($sql);
                if ($stmt->execute([$nombre, $ap_paterno, $ap_materno, $email, $pass_hashed, $tipo])) {
                    $response['status'] = 'success';
                    $response['message'] = '¡Registro exitoso! Bienvenido a PescaConecta.';
                }
            }
        } catch (PDOException $e) {
            $response['message'] = 'Error en la base de datos: ' . $e->getMessage();
        }
    }
}

echo json_encode($response);