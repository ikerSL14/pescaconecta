<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}

$id_usuario = $_SESSION['user_id'];

// Obtener datos del usuario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id_usuario]);
$user = $stmt->fetch();

// Generar iniciales para el avatar
$iniciales = strtoupper(substr($user['nombre'], 0, 1) . substr($user['apellido_paterno'], 0, 1));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - PescaConecta</title>
    <link rel="stylesheet" href="vendedor.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>

        <div class="page-content">
            

            <div class="profile-card">
                <div class="profile-banner"></div>
                
                <div class="profile-body">
                    <div class="avatar-section">
                        <div class="user-avatar-large">
                            <?php echo $iniciales; ?>
                        </div>
                        <div class="user-main-info">
                            <h3><?php echo $user['nombre'] . " " . $user['apellido_paterno']; ?></h3>
                            <span>Vendedor Verificado <iconify-icon icon="solar:check-read-bold" style="color: #4facfe; vertical-align: middle;"></iconify-icon></span>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <label><iconify-icon icon="solar:user-bold"></iconify-icon> Nombre Completo</label>
                            <p><?php echo $user['nombre'] . " " . $user['apellido_paterno'] . " " . $user['apellido_materno']; ?></p>
                        </div>
                        <div class="info-item">
                            <label><iconify-icon icon="solar:letter-bold"></iconify-icon> Correo Electrónico</label>
                            <p><?php echo $user['email']; ?></p>
                        </div>
                        <div class="info-item">
                            <label><iconify-icon icon="solar:shield-user-bold"></iconify-icon> Tipo de Cuenta</label>
                            <p style="text-transform: capitalize;"><?php echo $user['tipo']; ?></p>
                        </div>
                        <div class="info-item">
                            <label><iconify-icon icon="solar:calendar-date-bold"></iconify-icon> Miembro desde</label>
                            <p><?php echo date('d \d\e F, Y', strtotime($user['fecha_registro'])); ?></p>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <button class="btn-edit-profile" onclick="openModal()">
                            <iconify-icon icon="solar:pen-new-square-bold"></iconify-icon>
                            Editar Información
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="editModal" class="custom-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Editar Perfil</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="formUpdateUser">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre(s)</label>
                        <input type="text" name="nombre" value="<?php echo $user['nombre']; ?>" required>
                    </div>
                </div>
                <div class="form-row flex">
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" value="<?php echo $user['apellido_paterno']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido Materno</label>
                        <input type="text" name="apellido_materno" value="<?php echo $user['apellido_materno']; ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
                </div>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                <p style="font-size: 0.8rem; color: #888; margin-bottom: 10px;">Dejar en blanco si no deseas cambiar la contraseña:</p>
                <div class="form-row flex">
                    <div class="form-group">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="new_pass" placeholder="********">
                    </div>
                    <div class="form-group">
                        <label>Confirmar Contraseña</label>
                        <input type="password" name="confirm_pass" placeholder="********">
                    </div>
                </div>
                <button type="submit" class="btn-save">Guardar Cambios</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('editModal').style.display = 'flex'; }
        function closeModal() { document.getElementById('editModal').style.display = 'none'; }

        // Cerrar si hace clic fuera del contenido
        window.onclick = function(event) {
            let modal = document.getElementById('editModal');
            if (event.target == modal) closeModal();
        }

        document.getElementById('formUpdateUser').onsubmit = function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            Swal.fire({
                title: 'Guardando...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            fetch('actions/actualizar_perfil.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        heightAuto: false}).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message});
                }
            });
        }
    </script>
</body>
</html>