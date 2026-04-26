<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'comprador') {
    header("Location: ../../index.php");
    exit();
}

// --- LÓGICA DE PAGINACIÓN ---
$productos_por_pagina = 8;
$pagina_actual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;
$offset = ($pagina_actual - 1) * $productos_por_pagina;

// Consulta de productos disponibles
// Consulta con JOIN para traer datos del vendedor
$query = "SELECT p.*, 
                 u.nombre as v_nombre, 
                 u.apellido_paterno as v_paterno, 
                 u.apellido_materno as v_materno
          FROM productos p
          JOIN usuarios u ON p.id_vendedor = u.id
          WHERE p.estado = 'disponible' 
          ORDER BY p.id DESC 
          LIMIT $productos_por_pagina OFFSET $offset";
$stmt = $pdo->query($query);
$productos = $stmt->fetchAll();

// Contar total para paginación
$total_productos = $pdo->query("SELECT COUNT(*) FROM productos WHERE estado = 'disponible'")->fetchColumn();
$total_paginas = ceil($total_productos / $productos_por_pagina);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Productos - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="comprador.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <nav class="top-navbar">
        <div class="nav-left">
           
            
            <div class="role-badge">
                <iconify-icon icon="solar:user-circle-bold-duotone"></iconify-icon>
                <span>Comprador</span>
            </div>
        </div>

        <div class="nav-center">
            <div class="search-bar">
                <iconify-icon icon="solar:magnifer-linear"></iconify-icon>
                <input type="text" id="liveSearch" placeholder="Buscar productos frescos...">
            </div>
        </div>

        <div class="nav-right">
            <a href="inicio.php" class="nav-link active" title="Página de compras">
                <iconify-icon icon="material-symbols:home-rounded"></iconify-icon>
            </a>
            <a href="historial.php" class="nav-link" title="Historial de compras">
                <iconify-icon icon="solar:history-bold-duotone"></iconify-icon>
            </a>
            <div class="cart-wrapper">
                <div class="nav-link cart-icon" onclick="toggleCart()" style="cursor: pointer;">
                    <iconify-icon icon="solar:cart-large-2-linear"></iconify-icon>
                    <span class="cart-count" id="cartCount">0</span>
                </div>
                
                <div class="cart-dropdown" id="cartDropdown">
                    <div class="cart-header">
                        <h3>Tu Carrito</h3>
                        <iconify-icon icon="solar:close-circle-linear" onclick="toggleCart()" style="cursor:pointer; font-size: 1.2rem; color: #888;"></iconify-icon>
                    </div>
                    
                    <div class="cart-items" id="cartItemsContainer">
                        <div class="empty-cart-msg">Tu carrito está vacío</div>
                    </div>
                    
                    <div class="cart-footer">
                        <a href="carrito.php" class="btn-pay disabled" id="btnPagar" onclick="procederAlPago(event)">Pagar</a>
                        
                        <div class="cart-total">
                            <span>Total a pagar:</span>
                            <strong id="cartTotalText">$0.00</strong>
                        </div>
                    </div>
                </div>
            </div>
            <a href="perfil.php" class="nav-link">
                <iconify-icon icon="qlementine-icons:user-16"></iconify-icon>
            </a>
            <a href="../../logout.php" class="btn-logout hide-mobile">
                <iconify-icon icon="solar:logout-2-bold" width="15px"></iconify-icon>
                <span>Salir</span>
            </a>
        </div>
    </nav>

    <div class="main-wrapper">
        <header class="hero-section">
            <div class="hero-overlay">
                <div class="hero-content">
                    <h1>¡Bienvenido, <?php echo explode(' ', $_SESSION['user_nombre'])[0]; ?>!</h1>
                    <p>Encuentra los productos del mar más frescos directamente de los mejores vendedores locales, solo aquí en PescaConecta.</p>
                </div>
            </div>
        </header>

        <main class="page-content">
            <div class="section-header">
                <h2>Productos Disponibles</h2>
                <p>Mostrando <?php echo count($productos); ?> resultados</p>
            </div>

            <div class="products-grid" id="productsGrid">
                <?php foreach ($productos as $p): ?>
                <div class="product-card" onclick="openModal(<?php echo htmlspecialchars(json_encode($p)); ?>)">
                    <div class="card-img">
                        <img src="../../uploads/productos/<?php echo $p['imagen_url']; ?>" alt="<?php echo $p['nombre']; ?>">
                        <div class="price-tag">$<?php echo number_format($p['precio_kg'], 2); ?> <span>/Kg</span></div>
                    </div>
                    <div class="card-info">
                        <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
                        <p class="desc"><?php echo mb_strimwidth($p['descripcion'], 0, 45, "..."); ?></p>
                        <button class="btn-buy" onclick="event.stopPropagation(); openBuyModal(<?php echo htmlspecialchars(json_encode($p)); ?>)">
                            <iconify-icon icon="solar:cart-plus-bold"></iconify-icon>
                            Comprar
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($total_paginas > 1): ?>
            <div class="pagination">
                <a href="?p=<?php echo max(1, $pagina_actual - 1); ?>" class="page-btn <?php echo ($pagina_actual == 1) ? 'disabled' : ''; ?>">
                    <iconify-icon icon="solar:alt-arrow-left-linear"></iconify-icon>
                </a>

                <?php
                // Lógica para mostrar 4 elementos (números)
                $inicio = max(1, $pagina_actual - 1);
                $fin = min($total_paginas, $inicio + 3);
                if ($fin - $inicio < 3) $inicio = max(1, $fin - 3);

                for ($i = $inicio; $i <= $fin; $i++):
                ?>
                    <a href="?p=<?php echo $i; ?>" class="page-num <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <a href="?p=<?php echo min($total_paginas, $pagina_actual + 1); ?>" class="page-btn <?php echo ($pagina_actual == $total_paginas) ? 'disabled' : ''; ?>">
                    <iconify-icon icon="solar:alt-arrow-right-linear"></iconify-icon>
                </a>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-body" id="modalBody">
                </div>
        </div>
    </div>

    <div id="buyModal" class="modal" style="z-index: 10002;">
        <div class="modal-content buy-modal-content">
            <h2 id="buyProductName">Nombre del Producto</h2>
            <p class="stock-info">Stock disponible: <span id="buyStockLimit">0</span> Kg</p>
            
            <div class="quantity-control">
                <label for="buyKg">Cantidad (Kg):</label>
                <input type="number" id="buyKg" min="1" value="1" step="0.5" oninput="updateTotalPrice()">
            </div>

            <div class="total-price-box">
                <span>Total estimado:</span>
                <span id="buyTotalPrice" class="modal-price">$0.00</span>
            </div>

            <div class="modal-actions">
                <button class="btn-cancel" onclick="closeBuyModal()">Cancelar</button>
                <button class="btn-buy big" onclick="confirmAddToCart()">Agregar al Carrito</button>
            </div>
        </div>
    </div>

    <script>
        // Variable para el estado del carrito actual en la vista
// Intentamos cargar el carrito desde localStorage, si no existe, iniciamos vacío
let carrito = JSON.parse(localStorage.getItem('pesca_carrito')) || [];

// Ejecutamos updateCartUI al cargar la página para que el número rojo aparezca de inmediato
document.addEventListener('DOMContentLoaded', () => {
    updateCartUI();
});

// Función para guardar en LocalStorage (Persistencia)
function saveCart() {
    localStorage.setItem('pesca_carrito', JSON.stringify(carrito));
}

// Abre/Cierra el dropdown del carrito
function toggleCart() {
    document.getElementById('cartDropdown').classList.toggle('show');
}

// Cierra el dropdown si haces click fuera de él
window.addEventListener('click', function(e) {
    const wrapper = document.querySelector('.cart-wrapper');
    const dropdown = document.getElementById('cartDropdown');
    // Si dimos click fuera del envoltorio, ocultarlo
    if (wrapper && !wrapper.contains(e.target)) {
        dropdown.classList.remove('show');
    }
});


// Función encargada de pintar el carrito en el HTML
function updateCartUI() {
    const container = document.getElementById('cartItemsContainer');
    const countBadge = document.getElementById('cartCount');
    const totalText = document.getElementById('cartTotalText');
    const btnPagar = document.getElementById('btnPagar');
    
    container.innerHTML = ''; // Limpiamos contenedor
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
                    <img src="../../uploads/productos/${item.imagen}" class="cart-item-img" alt="${item.nombre}">
                    <div class="cart-item-info">
                        <div class="cart-item-title">${item.nombre}</div>
                        <div class="cart-item-kg">${item.kg} Kg x $${item.precio_kg.toFixed(2)}</div>
                        <div class="cart-item-price">$${item.total.toFixed(2)}</div>
                    </div>
                    <button class="btn-remove-item" onclick="removeFromCart(${index})" title="Eliminar">
                        <iconify-icon icon="solar:trash-bin-trash-bold"></iconify-icon>
                    </button>
                </div>
            `;
        });
    }

    // Actualizamos el globito rojo (cantidad de productos distintos)
    countBadge.innerText = carrito.length;
    // Actualizamos el texto del total
    totalText.innerText = '$' + totalPagar.toFixed(2);
}

// Función para el botón de eliminar del basurero rojo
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
        // Variables globales para la compra actual
let productoSeleccionado = null;

// --- Búsqueda en vivo (Front-end básico) ---
document.getElementById('liveSearch').addEventListener('input', function(e) {
    let term = e.target.value.toLowerCase();
    let cards = document.querySelectorAll('.product-card');
    cards.forEach(card => {
        let name = card.querySelector('h3').innerText.toLowerCase();
        card.style.display = name.includes(term) ? 'block' : 'none';
    });
});

// --- Modal de Detalles del Producto ---
function openModal(p) {
    const body = document.getElementById('modalBody');
    const nombreVendedor = `${p.v_nombre} ${p.v_paterno} ${p.v_materno}`;
    
    body.innerHTML = `
        <div class="modal-flex">
            <img src="../../uploads/productos/${p.imagen_url}" class="modal-img">
            <div class="modal-text">
                <div class="modal-seller">
                    <iconify-icon icon="solar:user-speak-bold-duotone"></iconify-icon>
                    Vendido por: <strong>${nombreVendedor}</strong>
                </div>
                <h2>${p.nombre}</h2>
                <p class="modal-price">$${p.precio_kg} /Kg</p>
                <p class="modal-desc">${p.descripcion}</p>
                <div class="modal-meta">
                    <span><iconify-icon icon="solar:box-bold"></iconify-icon> Stock: ${p.stock_kg} Kg</span>
                </div>
                <button class="btn-buy big" onclick="openBuyModal(${JSON.stringify(p).replace(/"/g, '&quot;')})">Agregar al Carrito</button>
            </div>
        </div>
    `;
    document.getElementById('productModal').style.display = "block";
}

function closeModal() {
    document.getElementById('productModal').style.display = "none";
}

// --- Lógica del Modal de Compra (Cantidad) ---
function openBuyModal(p) {
    productoSeleccionado = p;
    
    document.getElementById('buyProductName').innerText = p.nombre;
    document.getElementById('buyStockLimit').innerText = p.stock_kg;
    
    let inputKg = document.getElementById('buyKg');
    inputKg.value = 1;
    inputKg.max = p.stock_kg;

    // Actualizar precio inicial
    updateTotalPrice();

    document.getElementById('buyModal').style.display = "block";
}

function closeBuyModal() {
    document.getElementById('buyModal').style.display = "none";
    productoSeleccionado = null;
}

function updateTotalPrice() {
    if (!productoSeleccionado) return;

    let input = document.getElementById('buyKg');
    let kg = parseFloat(input.value) || 0;
    
    // Validación visual de stock
    if (kg > productoSeleccionado.stock_kg) {
        kg = productoSeleccionado.stock_kg;
        input.value = kg;
    }

    let total = kg * parseFloat(productoSeleccionado.precio_kg);
    document.getElementById('buyTotalPrice').innerText = '$' + total.toFixed(2);
}

// Modificamos la función para que realmente agregue al carrito
function confirmAddToCart() {
    let kg = parseFloat(document.getElementById('buyKg').value);
    
    if (kg <= 0 || isNaN(kg)) {
        Swal.fire({ icon: 'warning', title: 'Cantidad no válida', text: 'Por favor ingresa los kilos correctamente.' });
        return;
    }

    if (kg > productoSeleccionado.stock_kg) {
        Swal.fire({ icon: 'error', title: 'Sin Stock', text: `Solo hay ${productoSeleccionado.stock_kg} Kg disponibles.` });
        return;
    }

    let item = {
        id: productoSeleccionado.id,
        nombre: productoSeleccionado.nombre,
        imagen: productoSeleccionado.imagen_url,
        kg: kg,
        precio_kg: parseFloat(productoSeleccionado.precio_kg),
        total: kg * parseFloat(productoSeleccionado.precio_kg)
    };

    let indiceExistente = carrito.findIndex(p => p.id === item.id);
    
    if(indiceExistente !== -1) {
        if((carrito[indiceExistente].kg + kg) > productoSeleccionado.stock_kg) {
            Swal.fire({ icon: 'error', title: 'Límite excedido', text: 'No puedes agregar más de lo que hay en stock.' });
            return;
        }
        carrito[indiceExistente].kg += kg;
        carrito[indiceExistente].total = carrito[indiceExistente].kg * carrito[indiceExistente].precio_kg;
    } else {
        carrito.push(item);
    }

    saveCart(); 
    updateCartUI();
    closeBuyModal();
    closeModal();
    
    // Notificación rápida tipo Toast
    const Toast = Swal.mixin({
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
    });
    Toast.fire({ icon: 'success', title: 'Producto añadido' });
    
    document.getElementById('cartDropdown').classList.add('show');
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

        if (response.ok) {
            window.location.href = 'carrito.php';
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Error al sincronizar el carrito con el servidor.' });
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error fatal', text: 'Hubo un problema de conexión.' });
    }
}

// Cerrar modales al hacer clic fuera
window.onclick = function(event) {
    if (event.target == document.getElementById('productModal')) closeModal();
    if (event.target == document.getElementById('buyModal')) closeBuyModal();
}
    </script>
</body>
</html>