<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Obtener datos del usuario
$stmt = $pdo->prepare("SELECT nombre, apellido_paterno, apellido_materno, email, tipo, fecha_registro FROM usuarios WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("Usuario no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="comprador.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .profile-main {
            padding: 120px 20px 60px;
            max-width: 800px;
            margin: 0 auto;
        }

        .profile-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 10px 10px -5px rgba(0,0,0,0.04);
            border: 1px solid #f1f5f9;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 3rem;
            box-shadow: 0 10px 15px -3px rgba(46, 204, 113, 0.3);
        }

        .profile-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            margin-left: 4px;
        }

        .form-input {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc;
            color: #334155;
        }

        .form-input:focus {
            outline: none;
            border-color: #2ecc71;
            background: white;
            box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
        }

        .form-input[readonly], .form-input:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
            border-color: #f1f5f9;
        }

        /* Estilo cuando está en modo edición */
        .editing .form-input:not([data-permanent]) {
            background: white;
            border-color: #2ecc71;
        }

        .profile-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-profile {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-edit { background: #1e293b; color: white; }
        .btn-edit:hover { background: #0f172a; }

        .btn-save { background: #2ecc71; color: white; display: none; }
        .btn-save:hover { background: #27ae60; transform: translateY(-2px); }

        .btn-cancel { background: #f1f5f9; color: #64748b; display: none; }

        @media (max-width: 600px) {
            .profile-form { grid-template-columns: 1fr; }
            .profile-card { padding: 25px; }
        }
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
        <div class="nav-right">
            <a href="inicio.php" class="nav-link"><iconify-icon icon="material-symbols:home-rounded"></iconify-icon></a>
            <a href="historial.php" class="nav-link"><iconify-icon icon="solar:history-bold-duotone"></iconify-icon></a>
            <div class="cart-wrapper">
                <div class="nav-link cart-icon" onclick="toggleCart()" style="cursor: pointer;">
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
                        <div class="cart-total"><span>Total:</span> <strong id="cartTotalText">$0.00</strong></div>
                    </div>
                </div>
            </div>
            <a href="perfil.php" class="nav-link active"><iconify-icon icon="qlementine-icons:user-16"></iconify-icon></a>
            <a href="../../logout.php" class="btn-logout hide-mobile">
                <iconify-icon icon="solar:logout-2-bold" width="15px"></iconify-icon>
                <span>Salir</span>
            </a>
        </div>
    </nav>

    <main class="profile-main">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['nombre'], 0, 1)); ?>
                </div>
                <h2 style="color: #1e293b; margin-top: 10px;">Configuración de Perfil</h2>
                <p style="color: #94a3b8; font-size: 0.9rem;">Gestiona tu información personal</p>
            </div>

            <form id="profileForm" class="profile-form">
                <div class="form-group full-width">
                    <label class="form-label">Nombre(s)</label>
                    <input type="text" name="nombre" class="form-input" value="<?php echo $user['nombre']; ?>" readonly required>
                </div>

                <div class="form-group">
                    <label class="form-label">Apellido Paterno</label>
                    <input type="text" name="apellido_paterno" class="form-input" value="<?php echo $user['apellido_paterno']; ?>" readonly required>
                </div>
                <div class="form-group">
                    <label class="form-label">Apellido Materno</label>
                    <input type="text" name="apellido_materno" class="form-input" value="<?php echo $user['apellido_materno']; ?>" readonly required>
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-input" value="<?php echo $user['email']; ?>" readonly required>
                </div>

                <div class="form-group">
                    <label class="form-label">Nueva Contraseña</label>
                    <input type="password" id="new_pass" name="new_pass" class="form-input" placeholder="••••••••" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" id="confirm_pass" class="form-input" placeholder="••••••••" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">Tipo de Usuario</label>
                    <input type="text" class="form-input" value="<?php echo $user['tipo']; ?>" data-permanent disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Fecha de Registro</label>
                    <input type="text" class="form-input" value="<?php echo date('d/m/Y', strtotime($user['fecha_registro'])); ?>" data-permanent disabled>
                </div>

                <div class="profile-actions">
                    <button type="button" id="btnCancel" class="btn-profile btn-cancel" onclick="toggleEditMode(false)">Cancelar</button>
                    <button type="button" id="btnEdit" class="btn-profile btn-edit" onclick="toggleEditMode(true)">
                        <iconify-icon icon="solar:pen-bold"></iconify-icon> Editar Perfil
                    </button>
                    <button type="submit" id="btnSave" class="btn-profile btn-save">
                        <iconify-icon icon="solar:check-read-bold"></iconify-icon> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // LÓGICA DEL CARRITO (La que ya tienes)
        let carrito = JSON.parse(localStorage.getItem('pesca_carrito')) || [];
        document.addEventListener('DOMContentLoaded', () => { updateCartUI(); });
        function toggleCart() { document.getElementById('cartDropdown').classList.toggle('show'); }
        window.addEventListener('click', (e) => {
            const wrapper = document.querySelector('.cart-wrapper');
            if (wrapper && !wrapper.contains(e.target)) document.getElementById('cartDropdown').classList.remove('show');
        });

        function updateCartUI() {
            const container = document.getElementById('cartItemsContainer');
            const countBadge = document.getElementById('cartCount');
            const totalText = document.getElementById('cartTotalText');
            container.innerHTML = '';
            let total = 0;
            if (carrito.length === 0) {
                container.innerHTML = '<div class="empty-cart-msg">Vacío</div>';
            } else {
                carrito.forEach((item, index) => {
                    total += item.total;
                    container.innerHTML += `<div class="cart-item">
                        <img src="../../uploads/productos/${item.imagen}" class="cart-item-img">
                        <div class="cart-item-info">
                            <div class="cart-item-title">${item.nombre}</div>
                            <div class="cart-item-price">$${item.total.toFixed(2)}</div>
                        </div>
                    </div>`;
                });
            }
            countBadge.innerText = carrito.length;
            totalText.innerText = '$' + total.toFixed(2);
        }

        // LÓGICA DE EDICIÓN DE PERFIL
        function toggleEditMode(enable) {
            const form = document.getElementById('profileForm');
            const inputs = form.querySelectorAll('.form-input:not([data-permanent])');
            const btnEdit = document.getElementById('btnEdit');
            const btnSave = document.getElementById('btnSave');
            const btnCancel = document.getElementById('btnCancel');

            if (enable) {
                form.classList.add('editing');
                inputs.forEach(input => input.removeAttribute('readonly'));
                btnEdit.style.display = 'none';
                btnSave.style.display = 'flex';
                btnCancel.style.display = 'flex';
            } else {
                form.classList.remove('editing');
                inputs.forEach(input => input.setAttribute('readonly', true));
                btnEdit.style.display = 'flex';
                btnSave.style.display = 'none';
                btnCancel.style.display = 'none';
                form.reset(); // Revierte cambios visuales
            }
        }

        // Envío del formulario
        document.getElementById('profileForm').onsubmit = async function(e) {
    e.preventDefault();
    
    const pass = document.getElementById('new_pass').value;
    const confirm = document.getElementById('confirm_pass').value;

    if (pass !== "" && pass !== confirm) {
        Swal.fire({
            icon: 'warning',
            title: 'Contraseñas no coinciden',
            text: 'Asegúrate de escribir la misma contraseña en ambos campos.',
            confirmButtonColor: '#f39c12'
        });
        return;
    }

    const formData = new FormData(this);
    
    try {
        const response = await fetch('actualizar_perfil.php', {
            method: 'POST',
            body: formData
        });
        const res = await response.json();
        
        if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: '¡Perfil Actualizado!',
                text: 'Tus datos se guardaron correctamente.',
                confirmButtonColor: '#2ecc71'
            }).then(() => {
                window.location.href = 'perfil.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'No se pudo actualizar',
                text: res.message
            });
        }
    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Error de servidor',
            text: 'Ocurrió un error al procesar la solicitud.'
        });
    }
};
    </script>
</body>
</html>