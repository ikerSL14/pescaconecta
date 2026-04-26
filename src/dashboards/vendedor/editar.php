<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    header("Location: ../../index.php");
    exit();
}

$id_vendedor = $_SESSION['user_id'];
$id_producto = $_GET['id'] ?? null;

if (!$id_producto) {
    header("Location: productos.php");
    exit();
}

// Obtener datos del producto y verificar que pertenezca al vendedor
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ? AND id_vendedor = ?");
$stmt->execute([$id_producto, $id_vendedor]);
$p = $stmt->fetch();

if (!$p) {
    echo "Producto no encontrado o no tienes permiso.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="vendedor.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            <div class="form-card">
                <!-- Flecha para Regresar -->
                <div style="margin-bottom: 20px;">
                    <a href="productos.php" style="text-decoration: none; color: #4facfe; display: flex; align-items: center; gap: 5px; font-weight: 500;">
                        <iconify-icon icon="famicons:chevron-back-sharp" font-size="24px" width="24px"></iconify-icon>
                        Regresar a mis productos
                    </a>
                </div>

                <h2><iconify-icon icon="lucide:edit" style="vertical-align: middle; margin-right:0.2rem;"></iconify-icon> Editar producto</h2>
                
                <form id="formEditar" enctype="multipart/form-data">
                    <!-- ID Oculto para la consulta SQL -->
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

                    <div class="form-grid">
                        <div class="form-group full">
                            <label>Nombre del producto</label>
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($p['nombre']); ?>" required>
                        </div>

                        <div class="form-group full">
                            <label>Descripción detallada</label>
                            <textarea name="descripcion" rows="3"><?php echo htmlspecialchars($p['descripcion']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Precio por Kg ($)</label>
                            <input type="number" name="precio" step="0.01" value="<?php echo $p['precio_kg']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Cantidad disponible (Kg)</label>
                            <input type="number" name="cantidad" value="<?php echo $p['stock_kg']; ?>" required>
                        </div>

                        <div class="form-group full">
                            <label>Tipo de producto</label>
                            <select name="tipo_producto" required>
                                <option value="pescado" <?php echo ($p['categoria'] == 'pescado') ? 'selected' : ''; ?>>Pescado</option>
                                <option value="marisco" <?php echo ($p['categoria'] == 'marisco') ? 'selected' : ''; ?>>Marisco</option>
                                <option value="molusco" <?php echo ($p['categoria'] == 'molusco') ? 'selected' : ''; ?>>Molusco</option>
                                <option value="otro" <?php echo ($p['categoria'] == 'otro') ? 'selected' : ''; ?>>Otro</option>
                            </select>
                        </div>

                        <div class="form-group full">
                            <label>Imagen del producto (Dejar vacío para mantener la actual)</label>
                            <div class="image-upload-wrapper">
                                <div class="preview-box" id="previewContainer">
                                    <!-- Mostramos la imagen actual por defecto -->
                                    <img src="../../uploads/productos/<?php echo $p['imagen_url']; ?>" alt="Preview">
                                </div>
                                <div style="flex:1">
                                    <input type="file" name="imagen" id="imagenInput" accept="image/*">
                                    <p style="font-size: 0.75rem; color: #888; margin-top: 5px;">Formatos aceptados: JPG, PNG. Máx 2MB.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-publish">Guardar cambios</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Lógica para el preview de la imagen (cambia cuando seleccionas una nueva)
        const imagenInput = document.getElementById('imagenInput');
        const previewContainer = document.getElementById('previewContainer');

        imagenInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => previewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('formEditar').addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Actualizando...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            const formData = new FormData(this);

            fetch('actions/editar_producto.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Actualizado!',
                        text: data.message,
                        confirmButtonColor: '#4facfe'
                    }).then(() => { window.location.href = 'productos.php'; });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => Swal.fire('Error', 'No se pudo conectar con el servidor', 'error'));
        });
    </script>
</body>
</html>