<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'vendedor') {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Producto - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- CSS Global -->
    <link rel="stylesheet" href="vendedor.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            <div class="form-card">
                <h2><iconify-icon icon="solar:box-plus-broken" style="vertical-align: middle;"></iconify-icon> Publicar nuevo producto</h2>
                
                <form id="formPublicar" enctype="multipart/form-data">
                    <div class="form-grid">
                        <!-- Nombre -->
                        <div class="form-group full">
                            <label>Nombre del producto</label>
                            <input type="text" name="nombre" placeholder="Ej: Robalo fresco del golfo" required>
                        </div>

                        <!-- Descripción -->
                        <div class="form-group full">
                            <label>Descripción detallada</label>
                            <textarea name="descripcion" rows="3" placeholder="Describe el estado, origen, etc."></textarea>
                        </div>

                        <!-- Fila: Precio y Cantidad -->
                        <div class="form-group">
                            <label>Precio por Kg ($)</label>
                            <input type="number" name="precio" step="0.01" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>Cantidad disponible (Kg)</label>
                            <input type="number" name="cantidad" placeholder="0" required>
                        </div>

                        <!-- Tipo de producto -->
                        <div class="form-group full">
                            <label>Tipo de producto</label>
                            <select name="tipo_producto" required>
                                <option value="" disabled selected>Selecciona una categoría</option>
                                <option value="pescado">Pescado</option>
                                <option value="marisco">Marisco</option>
                                <option value="molusco">Molusco</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <!-- Subir Imagen con Preview -->
                        <div class="form-group full">
                            <label>Imagen del producto</label>
                            <div class="image-upload-wrapper">
                                <div class="preview-box" id="previewContainer">
                                    <iconify-icon icon="solar:gallery-wide-broken" font-size="40px"></iconify-icon>
                                </div>
                                <div style="flex:1">
                                    <input type="file" name="imagen" id="imagenInput" accept="image/*" required>
                                    <p style="font-size: 0.75rem; color: #888; margin-top: 5px;">Formatos aceptados: JPG, PNG. Máx 2MB.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-publish">Publicar producto ahora</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Lógica para el preview de la imagen
        const imagenInput = document.getElementById('imagenInput');
        const previewContainer = document.getElementById('previewContainer');

        imagenInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.innerHTML = `<iconify-icon icon="solar:gallery-wide-broken" font-size="40px"></iconify-icon>`;
            }
        });

        document.getElementById('formPublicar').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Mostramos un estado de "Cargando"
            Swal.fire({
                title: 'Publicando...',
                text: 'Subiendo producto a la red',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            const formData = new FormData(this);

            fetch('publicar_producto.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Listo!',
                        text: data.message,
                        confirmButtonColor: '#4facfe'
                    }).then(() => {
                        window.location.href = 'inicio.php'; // Redirigir al dashboard
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#ff4757'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error de red',
                    text: 'No se pudo conectar con el servidor.'
                });
            });
        });
    </script>
    
</body>
</html>