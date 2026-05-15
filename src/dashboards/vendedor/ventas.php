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

// Consulta actualizada
$query = "SELECT 
            dp.id, 
            p.nombre as producto, 
            -- Concatenamos nombre y apellidos con espacios
            CONCAT_WS(' ', u.nombre, u.apellido_paterno, u.apellido_materno) as comprador, 
            dp.cantidad_kg, 
            dp.precio_unitario, 
            dp.subtotal as ingreso_total, 
            pe.fecha_pedido 
          FROM detalles_pedido dp
          JOIN productos p ON dp.id_producto = p.id
          JOIN pedidos pe ON dp.id_pedido = pe.id
          JOIN usuarios u ON pe.id_comprador = u.id 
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

// Consulta para obtener el nombre completo del vendedor
$stmt_vendedor = $pdo->prepare("SELECT CONCAT_WS(' ', nombre, apellido_paterno, apellido_materno) as nombre_vendedor FROM usuarios WHERE id = ?");
$stmt_vendedor->execute([$id_vendedor]);
$vendedor_info = $stmt_vendedor->fetch();
$nombre_vendedor_completo = $vendedor_info['nombre_vendedor'] ?? 'Vendedor';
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
    <!-- Librerías para PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.6.0/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            <h2 class="section-title">Historial de Ventas</h2>

            <div class="search-container">
                <form action="" method="GET" style="display: flex; gap: 15px; align-items: center; width: 100%; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <div style="display: flex; align-items: center; gap: 10px; background: white; padding: 5px 15px; border-radius: 12px; border: 1px solid #eee;">
                            <iconify-icon icon="solar:calendar-date-bold" style="color: #4facfe;"></iconify-icon>
                            <input type="date" name="fecha" class="date-input" 
                                value="<?php echo $fecha_filtro; ?>" 
                                onchange="this.form.submit()"
                                style="border: none; outline: none; padding: 8px; font-family: 'Poppins';">
                        </div>
                        <p style="font-size: 0.85rem; color: #888; margin: 0;">Mostrando ventas del día seleccionado</p>
                    </div>

                    <!-- Botón de PDF -->
                    <button type="button" onclick="descargarPDF()" class="btn-pdf">
                        <iconify-icon icon="solar:file-download-bold"></iconify-icon>
                        Descargar PDF
                    </button>
                </form>
            </div>

            <div class="table-card">
                <div class="table-wrapper">
                    <table id="tabla-ventas">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Comprador</th> <!-- Nueva Columna -->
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
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <iconify-icon icon="solar:user-circle-bold" style="color: #94a3b8;"></iconify-icon>
                                                <?php echo htmlspecialchars($v['comprador']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo $v['cantidad_kg']; ?> kg</td>
                                        <td>$<?php echo number_format($v['precio_unitario'], 2); ?></td>
                                        <td class="text-success">$<?php echo number_format($v['ingreso_total'], 2); ?></td>
                                        <td>
                                            <?php echo date('H:i', strtotime($v['fecha_pedido'])); ?> 
                                            <span style="color: #ccc; font-size: 0.7rem;"><?php echo date('d/m/Y', strtotime($v['fecha_pedido'])); ?></span>
                                        </td>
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
    <script>
function descargarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Configuración de la fecha para el título
    const fechaFiltro = "<?php echo $fecha_filtro; ?>";
    const nombreVendedor = "<?php echo $nombre_vendedor_completo; ?>"; // Variable dinámica
    
    // 1. Título del Reporte
    doc.setFontSize(18);
    doc.setTextColor(40, 116, 240); // Azul PescaConecta
    doc.text("Reporte de Ventas - PescaConecta", 14, 20);
    
    // 2. Información del Vendedor y Fecha
    doc.setFontSize(10);
    doc.setTextColor(50);
    doc.text(`Vendedor: ${nombreVendedor}`, 14, 30); // Aquí sale el nombre completo
    doc.text(`Fecha del reporte: ${fechaFiltro}`, 14, 35);

    // 3. Tabla de Ventas
    doc.autoTable({
        html: '#tabla-ventas',
        startY: 48,
        theme: 'grid', // Cambié a 'grid' para que parezca más un reporte oficial
        headStyles: { fillColor: [41, 128, 185], fontSize: 10 },
        styles: { fontSize: 9 },
        didParseCell: function (data) {
            // Limpieza de HTML para la columna de Comprador y Fecha
            if (data.section === 'body' && (data.column.index === 1 || data.column.index === 5)) {
                let text = data.cell.raw.innerText || data.cell.raw.textContent;
                data.cell.text = text.replace(/\s+/g, ' ').trim();
            }
        }
    });

    // 4. Resumen de totales
    const finalY = doc.lastAutoTable.finalY + 10;
    doc.setFontSize(11);
    doc.setTextColor(0);
    doc.text(`Total Vendido: <?php echo number_format($total_kg, 1); ?> Kg`, 14, finalY);
    doc.text(`Ingresos Brutos: $<?php echo number_format($total_ingresos, 2); ?>`, 14, finalY + 6);
    
    // 5. Pie de página
    doc.setFontSize(8);
    doc.setTextColor(150);
    doc.text("Este documento es un comprobante interno de operaciones.", 14, 285);

    doc.save(`Reporte_Ventas_${fechaFiltro}.pdf`);
}
</script>
</body>
</html>