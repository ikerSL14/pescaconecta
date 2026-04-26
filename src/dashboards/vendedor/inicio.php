<?php
session_start();
require_once '../../db.php'; // Tu conexión PDO

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    header("Location: ../../index.php");
    exit();
}

$id_vendedor = $_SESSION['user_id'];

try {
    // 1. Total de productos del vendedor
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE id_vendedor = ?");
    $stmt->execute([$id_vendedor]);
    $total_productos = $stmt->fetchColumn();

    // 2. Número total de ventas realizadas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM detalles_pedido WHERE id_vendedor = ?");
    $stmt->execute([$id_vendedor]);
    $total_ventas_count = $stmt->fetchColumn();

    // 3. Ingresos totales del mes actual
    // Usamos MONTH() y YEAR() para filtrar el mes en curso
    $stmt = $pdo->prepare("
        SELECT SUM(dp.subtotal) 
        FROM detalles_pedido dp
        JOIN pedidos pe ON dp.id_pedido = pe.id
        WHERE dp.id_vendedor = ? 
        AND MONTH(pe.fecha_pedido) = MONTH(CURRENT_DATE()) 
        AND YEAR(pe.fecha_pedido) = YEAR(CURRENT_DATE())
    ");
    $stmt->execute([$id_vendedor]);
    $ingresos_mes = $stmt->fetchColumn() ?: 0;

} catch (PDOException $e) {
    // En producción podrías loguear esto, por ahora solo evitamos que truene
    $total_productos = 0;
    $total_ventas_count = 0;
    $ingresos_mes = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Vendedor - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <!-- CSS Global -->
    <link rel="stylesheet" href="vendedor.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
    <!-- Hero Banner con Bienvenida y Estadísticas -->
    <div class="hero-banner">
        <h1>Bienvenido, <?php echo $_SESSION['user_nombre']; ?></h1>
        
        <div class="stats-wrapper">
            <div class="stat-item">
                <iconify-icon icon="solar:box-minimalistic-bold-duotone"></iconify-icon>
                <span class="stat-number"><?php echo $total_productos; ?></span>
                <span class="stat-label">Productos</span>
            </div>
            
            <div class="stat-item">
                <iconify-icon icon="solar:cart-check-bold-duotone"></iconify-icon>
                <span class="stat-number"><?php echo $total_ventas_count; ?></span>
                <span class="stat-label">Ventas Totales</span>
            </div>
            
            <div class="stat-item">
                <iconify-icon icon="solar:calendar-minimalistic-bold-duotone"></iconify-icon>
                <span class="stat-number">$<?php echo number_format($ingresos_mes, 2); ?></span>
                <span class="stat-label">Ventas del Mes</span>
            </div>
        </div>
    </div>

    <!-- Botones de Acceso Rápido -->
    <div class="actions-grid">
        <!-- Crear Producto -->
        <a href="publicar.php" class="action-card">
            <img src="https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&q=80&w=600" class="action-img" alt="Pesca">
            <div class="action-overlay">
                <iconify-icon icon="solar:add-circle-bold"></iconify-icon>
                <span>Crear Producto</span>
            </div>
        </a>

        <!-- Mis Productos -->
        <a href="productos.php" class="action-card">
            <img src="https://images.unsplash.com/photo-1562982197-1358e6231d2c?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="action-img" alt="Cajas">
            <div class="action-overlay">
                <iconify-icon icon="solar:box-bold"></iconify-icon>
                <span>Mis Productos</span>
            </div>
        </a>

        <!-- Mis Ventas -->
        <a href="ventas.php" class="action-card">
            <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&q=80&w=600" class="action-img" alt="Ventas">
            <div class="action-overlay">
                <iconify-icon icon="solar:dollar-minimalistic-bold"></iconify-icon>
                <span>Mis Ventas</span>
            </div>
        </a>
    </div>
</div>
    </div>

</body>
</html>