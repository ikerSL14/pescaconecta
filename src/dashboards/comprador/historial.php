<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Consultar pedidos unidos con sus detalles y nombres de productos
$query = "SELECT p.*, dp.cantidad_kg, dp.precio_unitario, pr.nombre as producto_nombre, pr.imagen_url as producto_imagen
          FROM pedidos p
          LEFT JOIN detalles_pedido dp ON p.id = dp.id_pedido
          LEFT JOIN productos pr ON dp.id_producto = pr.id
          WHERE p.id_comprador = ? 
          ORDER BY p.fecha_pedido DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupamos los resultados por ID de pedido
$pedidos = [];
foreach ($resultados as $fila) {
    $id_pedido = $fila['id'];
    if (!isset($pedidos[$id_pedido])) {
        $pedidos[$id_pedido] = [
            'id' => $fila['id'],
            'fecha_pedido' => $fila['fecha_pedido'],
            'total_pagado' => $fila['total_pagado'],
            'estado' => $fila['estado'],
            'telefono' => $fila['telefono'],
            'direccion' => $fila['direccion'],
            'fecha_entrega_estimada' => $fila['fecha_entrega_estimada'],
            'items' => []
        ];
    }
    if ($fila['producto_nombre']) {
        $pedidos[$id_pedido]['items'][] = [
            'nombre' => $fila['producto_nombre'],
            'cantidad' => $fila['cantidad_kg'],
            'precio' => $fila['precio_unitario'],
            'imagen' => $fila['producto_imagen'] // <-- Agregamos esto
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Historial - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="comprador.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        .historial-main { padding: 100px 20px 40px; max-width: 900px; margin: 0 auto; }
        .historial-title { font-size: 1.8rem; color: #1e293b; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .historial-grid { display: grid; gap: 20px; }
        
        .historial-card { 
            background: white; border-radius: 20px; padding: 24px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); 
            border: 1px solid #f1f5f9; position: relative;
            transition: transform 0.2s;
        }

        .historial-header { 
            display: flex; justify-content: space-between; align-items: flex-start; 
            border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 15px;
        }

        .historial-id { font-weight: 700; color: #2ecc71; font-size: 1.1rem; }
        .historial-status { 
            padding: 6px 14px; border-radius: 12px; font-size: 0.75rem; 
            font-weight: 700; text-transform: uppercase; 
        }
        .status-pendiente { background: #fffbeb; color: #b45309; }
        .status-completado { background: #f0fdf4; color: #15803d; }

        .historial-body { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); 
            gap: 15px; margin-bottom: 10px;
        }

        .historial-info-label { font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; }
        .historial-info-value { font-size: 0.9rem; color: #334155; display: block; margin-top: 2px; }

        /* Botón Dropdown de Detalles */
        .historial-toggle-btn {
            position: absolute; bottom: 20px; right: 20px;
            background: #f8fafc; border: none; width: 35px; height: 35px;
            border-radius: 10px; cursor: pointer; display: flex;
            align-items: center; justify-content: center;
            transition: all 0.3s ease; color: #64748b;
        }
        .historial-toggle-btn.active { background: #2ecc71; color: white; transform: rotate(180deg); }

        /* Contenedor de productos oculto */
        .historial-details {
            max-height: 0; overflow: hidden; transition: all 0.4s ease;
            background: #f8fafc; border-radius: 12px; margin-top: 10px;
        }
        .historial-details.show { max-height: 500px; padding: 15px; margin-top: 15px; border: 1px solid #e2e8f0; }

        /* Contenedor de imagen y nombre */
.detail-product-info {
    display: flex;
    align-items: center;
    gap: 12px; /* Espacio entre imagen y texto */
}

/* Estilo de la pequeña miniatura */
.detail-img {
    width: 45px;
    height: 45px;
    object-fit: cover; /* Evita que la imagen se deforme */
    border-radius: 8px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
}

/* Ajuste al detail-item para que el contenido se distribuya bien */
.detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center; /* Centra verticalmente imagen y precio */
    padding: 10px 0;
    border-bottom: 1px dashed #e2e8f0;
    font-size: 0.9rem;
}
        .detail-item:last-child { border: none; }
        .detail-name { font-weight: 500; color: #1e293b; }
        .detail-qty { color: #64748b; }

        .historial-empty { text-align: center; padding: 60px; color: #94a3b8; }
    </style>
</head>
<body>

    <nav class="top-navbar">
        <div class="nav-left">
            <div class="role-badge">
                <iconify-icon icon="solar:user-circle-bold-duotone"></iconify-icon>
                <span>Comprador</span>
            </div>
        </div>
        <div class="nav-center"></div>
        <div class="nav-right">
            <a href="inicio.php" class="nav-link">
                <iconify-icon icon="material-symbols:home-rounded"></iconify-icon>
            </a>
            <a href="historial.php" class="nav-link active">
                <iconify-icon icon="solar:history-bold-duotone"></iconify-icon>
            </a>
            <div class="cart-wrapper" style="cursor:pointer;">
                <div class="nav-link cart-icon" onclick="toggleCart()">
                    <iconify-icon icon="solar:cart-large-2-linear"></iconify-icon>
                    <span class="cart-count" id="cartCount">0</span>
                </div>
                <div class="cart-dropdown" id="cartDropdown">
                    <div class="cart-header">
                        <h3>Tu Carrito</h3>
                        <iconify-icon icon="solar:close-circle-linear" onclick="toggleCart()" style="cursor:pointer;"></iconify-icon>
                    </div>
                    <div class="cart-items" id="cartItemsContainer"></div>
                    <div class="cart-footer">
                        <a href="#" class="btn-pay" id="btnPagar" onclick="procederAlPago(event)">Ir al Carrito</a>
                        <div class="cart-total">
                            <span>Total:</span>
                            <strong id="cartTotalText">$0.00</strong>
                        </div>
                    </div>
                </div>
            </div>
            <a href="perfil.php" class="nav-link"><iconify-icon icon="qlementine-icons:user-16"></iconify-icon></a>
            <a href="../../logout.php" class="btn-logout hide-mobile">
                <iconify-icon icon="solar:logout-2-bold" width="15px"></iconify-icon>
                <span>Salir</span>
            </a>
        </div>
    </nav>

    <main class="historial-main">
        <h1 class="historial-title">
            <iconify-icon icon="solar:box-minimalistic-bold-duotone" style="color: #2ecc71;"></iconify-icon>
            Mis Pedidos
        </h1>

        <div class="historial-grid">
            <?php if (!empty($pedidos)): ?>
                <?php foreach ($pedidos as $p): ?>
                    <div class="historial-card">
                        <div class="historial-header">
                            <div>
                                <span class="historial-id">Pedido #<?php echo $p['id']; ?></span>
                                <span class="historial-info-value" style="font-size: 0.8rem; color: #94a3b8;">
                                    <?php echo date('d M, Y - H:i', strtotime($p['fecha_pedido'])); ?>
                                </span>
                            </div>
                            <span class="historial-status status-<?php echo $p['estado']; ?>">
                                <?php echo $p['estado']; ?>
                            </span>
                        </div>

                        <div class="historial-body">
                            <div class="historial-info-item">
                                <span class="historial-info-label">Total</span>
                                <span class="historial-info-value" style="font-weight: 700; color: #1e293b;">
                                    $<?php echo number_format($p['total_pagado'], 2); ?>
                                </span>
                            </div>
                            <div class="historial-info-item">
                                <span class="historial-info-label">Entrega</span>
                                <span class="historial-info-value"><?php echo date('d/m/Y', strtotime($p['fecha_entrega_estimada'])); ?></span>
                            </div>
                            <div class="historial-info-item">
                                <span class="historial-info-label">Contacto</span>
                                <span class="historial-info-value"><?php echo $p['telefono']; ?></span>
                            </div>
                            <div class="historial-info-item" style="grid-column: span 2;">
                                <span class="historial-info-label">Dirección</span>
                                <span class="historial-info-value"><?php echo $p['direccion']; ?></span>
                            </div>
                            
                        </div>

                        <!--<button class="historial-toggle-btn" onclick="toggleDetails(<?php echo $p['id']; ?>, this)">
                            <iconify-icon icon="solar:alt-arrow-down-linear" width="20"></iconify-icon>
                        </button> MODIFICADO: Ahora se muestra todo por default no hay botón -->

                        <div class="historial-details show" id="details-<?php echo $p['id']; ?>">
                            <p style="font-size: 0.8rem; font-weight: 700; margin-bottom: 10px; color: #64748b;">PRODUCTOS EN ESTE PEDIDO:</p>
                            <?php foreach ($p['items'] as $item): ?>
                                <div class="detail-item">
                                    <!-- Contenedor para imagen + nombre -->
                                    <div class="detail-product-info">
                                        <img src="../../uploads/productos/<?php echo $item['imagen']; ?>" 
                                            alt="<?php echo $item['nombre']; ?>" 
                                            class="detail-img">
                                        <span class="detail-name"><?php echo $item['nombre']; ?></span>
                                    </div>
                                    <span class="detail-qty"><?php echo $item['cantidad']; ?> Kg x $<?php echo number_format($item['precio'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="historial-empty">
                    <iconify-icon icon="solar:cart-cross-bold-duotone" style="font-size: 4rem;"></iconify-icon>
                    <p>No tienes pedidos registrados.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        let carrito = JSON.parse(localStorage.getItem('pesca_carrito')) || [];

        document.addEventListener('DOMContentLoaded', () => {
            updateCartUI();
        });

        // FIX: Cambiamos a la clase 'show' para coincidir con el listener de click fuera
        function toggleCart() {
            document.getElementById('cartDropdown').classList.toggle('show');
        }

        /* Dropdown de los detalles del pedido
        MODIFICADO: Ahora se muestra todo por default
        function toggleDetails(id, btn) {
            const details = document.getElementById('details-' + id);
            details.classList.toggle('show');
            btn.classList.toggle('active');
        } */

        window.addEventListener('click', function(e) {
            const wrapper = document.querySelector('.cart-wrapper');
            const dropdown = document.getElementById('cartDropdown');
            if (wrapper && !wrapper.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });

        function updateCartUI() {
            const container = document.getElementById('cartItemsContainer');
            const countBadge = document.getElementById('cartCount');
            const totalText = document.getElementById('cartTotalText');
            const btnPagar = document.getElementById('btnPagar');
            
            container.innerHTML = '';
            let totalPagar = 0;

            if (carrito.length === 0) {
                container.innerHTML = '<div class="empty-cart-msg">Tu carrito está vacío</div>';
                btnPagar.classList.add('disabled');
            } else {
                btnPagar.classList.remove('disabled');
                carrito.forEach((item, index) => {
                    totalPagar += item.total;
                    container.innerHTML += `
                        <div class="cart-item">
                            <img src="../../uploads/productos/${item.imagen}" class="cart-item-img">
                            <div class="cart-item-info">
                                <div class="cart-item-title">${item.nombre}</div>
                                <div class="cart-item-kg">${item.kg} Kg</div>
                                <div class="cart-item-price">$${item.total.toFixed(2)}</div>
                            </div>
                            <button class="btn-remove-item" onclick="removeFromCart(${index})">
                                <iconify-icon icon="solar:trash-bin-trash-bold"></iconify-icon>
                            </button>
                        </div>`;
                });
            }
            countBadge.innerText = carrito.length;
            totalText.innerText = '$' + totalPagar.toFixed(2);
        }

        async function removeFromCart(index) {
    // 1. Identificamos qué producto vamos a borrar antes de quitarlo del array
    const productoAEliminar = carrito[index];

    if (!productoAEliminar) return;

    // 2. Lo borramos del LocalStorage (JS) inmediatamente para que la UI sea rápida
    carrito.splice(index, 1);
    localStorage.setItem('pesca_carrito', JSON.stringify(carrito));
    updateCartUI();

    // 3. ¡Sincronizamos con la Base de Datos!
    try {
        await fetch('eliminar_item_carrito.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_producto: productoAEliminar.id })
        });
        console.log("Sincronizado con la BD");
    } catch (error) {
        console.error("Error al eliminar de la BD:", error);
    }
}

        async function procederAlPago(event) {
            event.preventDefault();
            if (carrito.length === 0) return;
            try {
                const response = await fetch('actualizar_carrito_db.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(carrito)
                });
                if (response.ok) window.location.href = 'carrito.php';
            } catch (error) { console.error("Error:", error); }
        }
    </script>
</body>
</html>