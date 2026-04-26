<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    header("Location: ../../index.php");
    exit();
}

$id_vendedor = $_SESSION['user_id'];

// Consultamos los pedidos que contienen productos de este vendedor
// Traemos también el nombre del comprador
$query = "SELECT p.*, u.nombre as c_nombre, u.apellido_paterno as c_ap 
          FROM pedidos p
          JOIN usuarios u ON p.id_comprador = u.id
          WHERE EXISTS (
              SELECT 1 FROM detalles_pedido dp 
              WHERE dp.id_pedido = p.id AND dp.id_vendedor = ?
          )
          ORDER BY p.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$id_vendedor]);
$pedidos = $stmt->fetchAll();

// Para cada pedido, traemos solo los productos que le pertenecen a este vendedor
foreach ($pedidos as &$p) {
    $stmtItems = $pdo->prepare("SELECT dp.*, pr.nombre 
                                FROM detalles_pedido dp
                                JOIN productos pr ON dp.id_producto = pr.id
                                WHERE dp.id_pedido = ? AND dp.id_vendedor = ?");
    $stmtItems->execute([$p['id'], $id_vendedor]);
    $p['mis_productos'] = $stmtItems->fetchAll();
    
    // Calculamos el total que el vendedor recibirá por este pedido
    $totalVendedor = 0;
    foreach ($p['mis_productos'] as $item) {
        $totalVendedor += $item['subtotal'];
    }
    $p['total_vendedor'] = $totalVendedor;
}
unset($p);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Pedidos Recibidos - PescaConecta</title>
    <link rel="stylesheet" href="vendedor.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Reutilizamos y adaptamos tus estilos de historial */
        .historial-grid { display: grid; gap: 20px; margin-top: 20px; }
        .historial-card { 
            background: white; border-radius: 20px; padding: 24px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); 
            border: 1px solid #f1f5f9; position: relative;
        }
        .historial-header { 
            display: flex; justify-content: space-between; align-items: flex-start; 
            border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 15px;
        }
        .historial-id { font-weight: 700; color: #3498db; font-size: 1.1rem; }
        .status-badge { padding: 6px 12px; border-radius: 10px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
        .status-pendiente { background: #fff7ed; color: #9a3412; }
        .status-entregado { background: #f0fdf4; color: #166534; }
        
        .historial-body { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 15px; }
        .info-label { font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; display: block; }
        .info-value { font-size: 0.9rem; color: #334155; font-weight: 500; }

        .btn-confirmar-entrega {
            margin-top: 15px; width: 100%; padding: 10px; border-radius: 12px;
            background: #2ecc71; color: white; border: none; font-weight: 600;
            cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-confirmar-entrega:hover { background: #27ae60; transform: translateY(-2px); }
        
        .historial-details { max-height: 0; overflow: hidden; transition: 0.4s ease; background: #f8fafc; border-radius: 12px; }
        .historial-details.show { max-height: 500px; padding: 15px; margin-top: 15px; border: 1px solid #e2e8f0; }
        .detail-item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #e2e8f0; font-size: 0.85rem; }
        
        .toggle-btn { background: #f1f5f9; border: none; width: 30px; height: 30px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        .toggle-btn.active { transform: rotate(180deg); background: #3498db; color: white; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            <h2 class="historial-title">
                <iconify-icon icon="solar:box-delivery-bold-duotone" style="color: #3498db;"></iconify-icon>
                Gestión de Pedidos
            </h2>

            <div class="search-container" style="margin-top: 20px;">
                <input type="text" id="orderSearch" class="search-input" placeholder="Buscar por nombre del comprador...">
                <button class="btn-search"><iconify-icon icon="icon-park-outline:search"></iconify-icon></button>
            </div>

            <div class="historial-grid" id="pedidosGrid">
                <?php if (!empty($pedidos)): ?>
                    <?php foreach ($pedidos as $p): ?>
                        <div class="historial-card" data-comprador="<?= strtolower($p['c_nombre'] . ' ' . $p['c_ap']) ?>">
                            <div class="historial-header">
                                <div>
                                    <span class="historial-id">Pedido #<?= $p['id'] ?></span>
                                    <span class="info-value" style="display:block; font-size: 0.75rem; color: #94a3b8;">
                                        Recibido: <?= date('d/m/Y H:i', strtotime($p['fecha_pedido'])) ?>
                                    </span>
                                </div>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <span class="status-badge status-<?= $p['estado'] ?>" id="status-text-<?= $p['id'] ?>">
                                        <?= $p['estado'] ?>
                                    </span>
                                    <button class="toggle-btn" onclick="toggleDetails(<?= $p['id'] ?>, this)">
                                        <iconify-icon icon="solar:alt-arrow-down-linear"></iconify-icon>
                                    </button>
                                </div>
                            </div>

                            <div class="historial-body">
                                <div>
                                    <span class="info-label">Comprador</span>
                                    <span class="info-value"><?= $p['c_nombre'] . ' ' . $p['c_ap'] ?></span>
                                </div>
                                <div>
                                    <span class="info-label">Entrega</span>
                                    <span class="info-value" style="color: #e67e22; font-weight: 700;">
                                        <?= date('d/m/Y', strtotime($p['fecha_entrega_estimada'])) ?>
                                    </span>
                                </div>
                                <div>
                                    <span class="info-label">Contacto</span>
                                    <span class="info-value"><?= $p['telefono'] ?></span>
                                </div>
                                <div>
                                    <span class="info-label">Mi Ganancia</span>
                                    <span class="info-value" style="color: #2ecc71; font-weight: 800;">
                                        $<?= number_format($p['total_vendedor'], 2) ?>
                                    </span>
                                </div>
                                <div style="grid-column: span 2;">
                                    <span class="info-label">Dirección de Envío</span>
                                    <span class="info-value"><?= $p['direccion'] ?></span>
                                </div>
                            </div>

                            <div class="historial-details" id="details-<?= $p['id'] ?>">
                                <p style="font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 8px;">MIS PRODUCTOS EN ESTE PEDIDO:</p>
                                <?php foreach ($p['mis_productos'] as $item): ?>
                                    <div class="detail-item">
                                        <span><?= $item['nombre'] ?></span>
                                        <span class="info-value"><?= $item['cantidad_kg'] ?> Kg x $<?= number_format($item['precio_unitario'], 2) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if ($p['estado'] === 'pendiente'): ?>
                                <button class="btn-confirmar-entrega" id="btn-entregar-<?= $p['id'] ?>" 
                                        onclick="confirmarEntrega(<?= $p['id'] ?>)">
                                    <iconify-icon icon="solar:check-circle-bold" width="20"></iconify-icon>
                                    Confirmar Entrega
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align:center; padding: 50px;">
                        <iconify-icon icon="solar:box-minimalistic-broken" font-size="60px" style="color: #ccc;"></iconify-icon>
                        <p style="color: #999;">Aún no tienes pedidos asignados.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Buscador en tiempo real
        document.getElementById('orderSearch').addEventListener('input', function() {
            const term = this.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.historial-card');
            cards.forEach(card => {
                const comprador = card.dataset.comprador;
                card.style.display = comprador.includes(term) ? 'block' : 'none';
            });
        });

        function toggleDetails(id, btn) {
            document.getElementById('details-' + id).classList.toggle('show');
            btn.classList.toggle('active');
        }

        async function confirmarEntrega(id) {
            const result = await Swal.fire({
                title: '¿Confirmar entrega?',
                text: "El pedido marcará como entregado para este cliente.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2ecc71',
                confirmButtonText: 'Sí, entregado'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch('actions/actualizar_estado_pedido.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id_pedido: id, nuevo_estado: 'entregado' })
                    });
                    const res = await response.json();

                    if (res.status === 'success') {
                        Swal.fire('¡Éxito!', 'Pedido actualizado.', 'success');
                        // Actualizar UI sin recargar
                        document.getElementById('status-text-' + id).textContent = 'entregado';
                        document.getElementById('status-text-' + id).className = 'status-badge status-entregado';
                        document.getElementById('btn-entregar-' + id).remove();
                    }
                } catch (error) {
                    Swal.fire('Error', 'No se pudo actualizar el estado.', 'error');
                }
            }
        }
    </script>
</body>
</html>