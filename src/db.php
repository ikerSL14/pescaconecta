<?php
// Configuración para Docker (ajusta según tu docker-compose)
$host = 'db'; // Nombre del servicio en Docker o 'localhost'
$db   = 'pescaconecta_db';
$user = 'root';
$pass = 'root'; // O la contraseña que definiste
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // En producción, no mostrar el error detallado
     die("Error de conexión: " . $e->getMessage());
}
?>