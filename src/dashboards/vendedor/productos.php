<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    header("Location: ../../index.php");
    exit();
}

$id_vendedor = $_SESSION['user_id'];
// Cargamos todos los productos para que JS pueda filtrarlos
$query = "SELECT * FROM productos WHERE id_vendedor = ? ORDER BY id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$id_vendedor]);
$productos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Productos - PescaConecta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendedor.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            <!-- Buscador -->
            <!-- Buscador -->
            <div class="search-container">
                <input type="text" id="liveSearch" class="search-input" 
                    placeholder="Buscar por nombre o descripción...">
                <button class="btn-search">
                    <iconify-icon icon="icon-park-outline:search" font-size="20px" width="25px"></iconify-icon>
                </button>
            </div>

            <!-- Contenedor para cuando no hay coincidencias (se activa por JS) -->
            <div id="noResults" style="display: none; grid-column: span 3; text-align: center; padding: 3rem;">
                <iconify-icon icon="solar:mround-alt-arrow-right-broken" font-size="60px" style="color: #ccc;"></iconify-icon>
                <p style="color: #999; margin-top: 10px;">No hay productos que coincidan con tu búsqueda.</p>
            </div>

            <!-- Grid de Productos -->
            <div class="products-grid">
                <?php if (count($productos) > 0): ?>
                    <?php foreach ($productos as $p): ?>
                        <div class="product-card">
                            <img src="../../uploads/productos/<?php echo $p['imagen_url']; ?>" class="product-img">
                            
                            <div class="product-info">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                    <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
                                    <span class="status-badge status-<?php echo $p['estado']; ?>">
                                        <?php echo $p['estado']; ?>
                                    </span>
                                </div>
                                
                                <p><?php echo htmlspecialchars($p['descripcion']); ?></p>
                                
                                <div class="product-meta">
                                    <span>$<?php echo number_format($p['precio_kg'], 2); ?> /Kg</span>
                                    <span>Cantidad: <?php echo $p['stock_kg']; ?> Kg</span>
                                </div>

                                <div class="card-actions">
                                    <a href="editar.php?id=<?php echo $p['id']; ?>" class="btn-action btn-edit" title="Editar">
                                        <iconify-icon icon="solar:pen-new-square-bold"></iconify-icon>
                                    </a>

                                    <?php if ($p['estado'] === 'oculto'): ?>
                                        <!-- Botón de Reactivar (Si está oculto) -->
                                        <button class="btn-action btn-reactivate btn-status-toggle" 
                                                data-id="<?php echo $p['id']; ?>" 
                                                data-nombre="<?php echo htmlspecialchars($p['nombre']); ?>"
                                                data-action="reactivar"
                                                title="Reactivar producto">
                                            <iconify-icon icon="fa7-solid:arrow-rotate-back"></iconify-icon>
                                        </button>
                                    <?php else: ?>
                                        <!-- Botón de Ocultar (Si está disponible) -->
                                        <button class="btn-action btn-cancel btn-status-toggle" 
                                                data-id="<?php echo $p['id']; ?>" 
                                                data-nombre="<?php echo htmlspecialchars($p['nombre']); ?>"
                                                data-action="ocultar"
                                                title="Ocultar producto">
                                            <iconify-icon icon="pajamas:cancel"></iconify-icon>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: span 3; text-align: center; padding: 3rem;">
                        <iconify-icon icon="solar:box-minimalistic-broken" font-size="60px" style="color: #ccc;"></iconify-icon>
                        <p style="color: #999; margin-top: 10px;">No se encontraron productos.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('liveSearch');
    const cards = document.querySelectorAll('.product-card');
    const noResults = document.getElementById('noResults');
    const grid = document.querySelector('.products-grid');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        let hasMatches = false;

        cards.forEach(card => {
            // Obtenemos el texto del título y la descripción
            const title = card.querySelector('h3').textContent.toLowerCase();
            const desc = card.querySelector('p').textContent.toLowerCase();

            // Si el término está en el título o descripción
            if (title.includes(searchTerm) || desc.includes(searchTerm)) {
                card.style.display = 'flex'; // O el display original
                hasMatches = true;
            } else {
                card.style.display = 'none';
            }
        });

        // Mostrar u ocultar el mensaje de "No resultados"
        noResults.style.display = hasMatches ? 'none' : 'block';
    });

    // Delegación de eventos para los botones de estado (Ocultar/Reactivar)
    document.querySelector('.products-grid').addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-status-toggle');
        if (!btn) return;

        const id = btn.dataset.id;
        const nombre = btn.dataset.nombre;
        const action = btn.dataset.action; // 'ocultar' o 'reactivar'
        const card = btn.closest('.product-card');
        const badge = card.querySelector('.status-badge');

        const config = {
            ocultar: {
                title: '¿Ocultar producto?',
                text: `"${nombre}" dejará de ser visible.`,
                confirmText: 'Sí, ocultar',
                icon: 'warning',
                url: 'actions/ocultar_producto.php',
                newStatus: 'oculto',
                newClass: 'status-badge status-oculto',
                btnClass: 'btn-action btn-reactivate btn-status-toggle',
                btnIcon: 'solar:refresh-circle-bold',
                btnTitle: 'Reactivar producto',
                nextAction: 'reactivar'
            },
            reactivar: {
                title: '¿Reactivar producto?',
                text: `"${nombre}" será visible nuevamente.`,
                confirmText: 'Sí, reactivar',
                icon: 'question',
                url: 'actions/reactivar_producto.php',
                newStatus: 'disponible',
                newClass: 'status-badge status-disponible',
                btnClass: 'btn-action btn-cancel btn-status-toggle',
                btnIcon: 'pajamas:cancel',
                btnTitle: 'Ocultar producto',
                nextAction: 'ocultar'
            }
        };

        const c = config[action];

        Swal.fire({
            title: c.title,
            text: c.text,
            icon: c.icon,
            showCancelButton: true,
            confirmButtonColor: action === 'ocultar' ? '#ff4757' : '#2ecc71',
            confirmButtonText: c.confirmText
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('id', id);

                fetch(c.url, { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        // 1. Actualizar Badge
                        badge.textContent = c.newStatus;
                        badge.className = c.newClass;

                        // 2. Transformar el botón para la acción opuesta
                        btn.className = c.btnClass;
                        btn.title = c.btnTitle;
                        btn.dataset.action = c.nextAction;
                        btn.innerHTML = `<iconify-icon icon="${c.btnIcon}"></iconify-icon>`;

                        Swal.fire('¡Hecho!', data.message, 'success');
                    }
                });
            }
        });
    });
});
</script>
</body>
</html>