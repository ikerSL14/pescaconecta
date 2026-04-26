<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    header("Location: ../../index.php");
    exit();
}

$id_vendedor = $_SESSION['user_id'];
// Filtro de fecha: Por defecto hoy
$fecha_filtro = $_GET['fecha'] ?? date('Y-m-d');

// Consulta con el nuevo modelo Maestro-Detalle
$query = "SELECT 
            dp.id, 
            p.nombre as producto, 
            dp.cantidad_kg, 
            dp.precio_unitario, 
            dp.subtotal as ingreso_total, 
            pe.fecha_pedido 
          FROM detalles_pedido dp
          JOIN productos p ON dp.id_producto = p.id
          JOIN pedidos pe ON dp.id_pedido = pe.id
          WHERE dp.id_vendedor = ? AND DATE(pe.fecha_pedido) = ?
          ORDER BY pe.fecha_pedido DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$id_vendedor, $fecha_filtro]);
$ventas = $stmt->fetchAll();

// Cálculos para el Resumen
$total_kg = 0;
$total_ingresos = 0;
$total_pedidos = count($ventas);

foreach ($ventas as $v) {
    $total_kg += $v['cantidad_kg'];
    $total_ingresos += $v['ingreso_total'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Ventas - PescaConecta</title>
    <link rel="stylesheet" href="vendedor.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            <h2 class="section-title">Historial de Ventas</h2>

            <div class="search-container">
                <form action="" method="GET" style="display: flex; gap: 15px; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 10px; background: white; padding: 5px 15px; border-radius: 12px; border: 1px solid #eee;">
                        <iconify-icon icon="solar:calendar-date-bold" style="color: #4facfe;"></iconify-icon>
                        <input type="date" name="fecha" class="date-input" 
                               value="<?php echo $fecha_filtro; ?>" 
                               onchange="this.form.submit()"
                               style="border: none; outline: none; padding: 8px; font-family: 'Poppins';">
                    </div>
                    <p style="font-size: 0.85rem; color: #888;">Mostrando ventas del día seleccionado</p>
                </form>
            </div>

            <div class="table-card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad (kg)</th>
                                <th>Precio Unit.</th>
                                <th>Ingreso Total</th>
                                <th>Fecha / Hora</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_pedidos > 0): ?>
                                <?php foreach ($ventas as $v): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($v['producto']); ?></strong></td>
                                        <td><?php echo $v['cantidad_kg']; ?> kg</td>
                                        <td>$<?php echo number_format($v['precio_unitario'], 2); ?></td>
                                        <td class="text-success">$<?php echo number_format($v['ingreso_total'], 2); ?></td>
                                        <td><?php echo date('H:i', strtotime($v['fecha_pedido'])); ?> <span style="color: #ccc; font-size: 0.7rem;"><?php echo date('d/m/Y', strtotime($v['fecha_pedido'])); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 3rem; color: #999;">
                                        <iconify-icon icon="solar:ghost-broken" font-size="40px"></iconify-icon>
                                        <p>No hay ventas registradas en esta fecha.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <h3 class="section-title" style="margin-top: 2rem;">Resumen de la jornada</h3>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon icon-blue">
                        <iconify-icon icon="solar:box-bold"></iconify-icon>
                    </div>
                    <div class="summary-info">
                        <span>Total Vendido</span>
                        <h4><?php echo number_format($total_kg, 1); ?> Kg</h4>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon icon-green">
                        <iconify-icon icon="ph:chart-line-up-bold"></iconify-icon>
                    </div>
                    <div class="summary-info">
                        <span>Ingresos Brutos</span>
                        <h4>$<?php echo number_format($total_ingresos, 2); ?></h4>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon icon-orange">
                        <iconify-icon icon="solar:cart-check-bold"></iconify-icon>
                    </div>
                    <div class="summary-info">
                        <span>Ventas Realizadas</span>
                        <h4><?php echo $total_pedidos; ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>