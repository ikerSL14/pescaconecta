<?php
require_once 'db.php';
session_start();
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Credenciales inválidas'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (empty($email) || empty($pass)) {
        $response['message'] = 'Por favor, llena todos los campos.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Verificamos si el usuario existe y la contraseña coincide
            if ($user && password_verify($pass, $user['password'])) {
                // Guardamos datos en la sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nombre'] = $user['nombre'];
                $_SESSION['user_tipo'] = $user['tipo'];

                $response['status'] = 'success';
                $response['message'] = '¡Bienvenido de nuevo, ' . $user['nombre'] . '!';
                // AGREGAMOS ESTA LÍNEA:
                $response['tipo'] = $user['tipo'];
            }
        } catch (PDOException $e) {
            $response['message'] = 'Error: ' . $e->getMessage();
        }
    }
}
echo json_encode($response);