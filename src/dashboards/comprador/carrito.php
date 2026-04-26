<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'comprador') {
    header("Location: ../../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Obtener datos del usuario para el formulario
$stmtUser = $pdo->prepare("SELECT nombre, apellido_paterno, apellido_materno, email FROM usuarios WHERE id = ?");
$stmtUser->execute([$user_id]);
$userData = $stmtUser->fetch();
$nombreCompleto = $userData['nombre'] . ' ' . $userData['apellido_paterno'] . ' ' . $userData['apellido_materno'];

// 2. Obtener productos del carrito (JOIN con productos para fotos y precios)
$queryCart = "SELECT c.*, p.nombre, p.imagen_url, p.precio_kg 
              FROM carrito c 
              JOIN productos p ON c.id_producto = p.id 
              WHERE c.id_comprador = ?";
$stmtCart = $pdo->prepare($queryCart);
$stmtCart->execute([$user_id]);
$itemsCarrito = $stmtCart->fetchAll();

$totalGeneral = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra - PescaConecta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Productos - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="comprador.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Botón de cancelar carrito */
.btn-cancel-all {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff1f2;
    color: #e11d48;
    border: 1px solid #fda4af;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-cancel-all:hover {
    background: #ffe4e6;
    transform: translateY(-2px);
}

/* Modal de Pago */
.payment-modal {
    max-width: 400px;
    border-radius: 16px;
    padding: 25px;
}

.card-icons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px 0;
    font-size: 2rem;
}

.payment-inputs {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
}

.payment-inputs input {
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
}

.payment-row {
    display: flex;
    gap: 10px;
}

.payment-row input {
    width: 50%;
}

.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn-cancel {
    background: #f1f5f9;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    color: #64748b;
}

.btn-buy {
    background: #2ecc71;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}
    </style>
</head>
<body style="background-color: #ffffff;">

    <nav class="top-navbar">
        <div class="nav-left">
            <div class="role-badge">
                <iconify-icon icon="solar:user-circle-bold-duotone"></iconify-icon>
                <span>Comprador</span>
            </div>
        </div>
        <div class="nav-right">
            <a href="inicio.php" class="nav-link" title="Volver a la tienda">
                <iconify-icon icon="material-symbols:home-rounded"></iconify-icon>
            </a>
            <a href="historial.php" class="nav-link" title="Historial de compras">
                <iconify-icon icon="solar:history-bold-duotone"></iconify-icon>
            </a>
            <a href="" class="nav-link active" title="Historial de compras">
                <iconify-icon icon="solar:cart-large-2-linear"></iconify-icon>
            </a>
            <a href="perfil.php" class="nav-link">
                <iconify-icon icon="qlementine-icons:user-16"></iconify-icon>
            </a>
            <a href="../../logout.php" class="btn-logout">
                <iconify-icon icon="solar:logout-2-bold" width="15px"></iconify-icon>
                <span>Salir</span>
            </a>
        </div>
    </nav>

    <main class="checkout-wrapper">
        <div class="checkout-container">
            
            <div class="checkout-left">
                <div class="section-title">
                    <h1>Confirmar compra</h1>
                    <p>Revisa los detalles y completa tu pago de forma segura.</p>
                </div>

                <div class="summary-card">
                    <h3>Está comprando:</h3>
                    <div class="checkout-items">
                        <?php if(empty($itemsCarrito)): ?>
                            <p>No hay productos en el carrito.</p>
                        <?php else: ?>
                            <?php foreach($itemsCarrito as $item): 
                                $subtotal = $item['cantidad_kg'] * $item['precio_kg'];
                                $totalGeneral += $subtotal;
                            ?>
                            <div class="checkout-item">
                                <img src="../../uploads/productos/<?php echo $item['imagen_url']; ?>" alt="">
                                <div class="item-details">
                                    <span class="item-name"><?php echo $item['nombre']; ?></span>
                                    <span class="item-qty"><?php echo $item['cantidad_kg']; ?> Kg</span>
                                </div>
                                <div class="item-price">$<?php echo number_format($subtotal, 2); ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="checkout-total-bar">
                        <div class="total-info">
                            <span>Total a pagar:</span>
                            <strong>$<?php echo number_format($totalGeneral, 2); ?></strong>
                        </div>
                        <button class="btn-cancel-all" onclick="cancelarCarrito()">
                            <iconify-icon icon="solar:trash-bin-minimalistic-linear"></iconify-icon>
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>

            <div class="checkout-right">
                <form id="formFinalizarCompra" class="delivery-form">
                    <h3>Datos de entrega</h3>
                    
                    <div class="input-group">
                        <label>Nombre completo</label>
                        <input type="text" value="<?php echo $nombreCompleto; ?>" readonly class="readonly-input">
                    </div>

                    <div class="input-group">
                        <label>Correo electrónico</label>
                        <input type="email" value="<?php echo $userData['email']; ?>" readonly class="readonly-input">
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label>Teléfono de contacto</label>
                            <input type="tel" id="tel_contacto" required placeholder="Ej. 9933123456">
                        </div>
                        <div class="input-group">
                            <label>Día de entrega</label>
                            <input type="date" id="fecha_entrega" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Dirección de entrega</label>
                        <textarea id="direccion_entrega" required placeholder="Calle, número, colonia y referencias..."></textarea>
                    </div>

                    <div class="payment-method-selector" id="paymentBtn" onclick="openPaymentModal()">
                        <div class="payment-info">
                            <iconify-icon icon="solar:card-2-linear" id="paymentIconMain"></iconify-icon>
                            <span id="paymentStatusText">Ingresar método de pago</span>
                        </div>
                        <iconify-icon icon="solar:alt-arrow-right-linear" id="paymentArrow"></iconify-icon>
                    </div>

                    <button type="submit" class="btn-confirm-order" id="btnConfirmarFinal" disabled>
                        Confirmar compra
                    </button>
                </form>
            </div>
        </div>
    </main>

    <div id="paymentModal" class="modal">
        <div class="modal-content payment-modal">
            <h2>Método de pago</h2>
            <div class="card-icons">
                <iconify-icon icon="logos:visa"></iconify-icon>
                <iconify-icon icon="logos:mastercard"></iconify-icon>
                <iconify-icon icon="logos:pichincha-bank-icon" title="Transferencia"></iconify-icon>
            </div>
            
            <div class="payment-inputs">
                <input type="text" id="cardNum" placeholder="Número de tarjeta" maxlength="16">
                <div class="input-row payment-row">
                    <input type="text" id="cardExp" placeholder="MM/AA" maxlength="5">
                    <input type="text" id="cardCvv" placeholder="CVV" maxlength="3">
                </div>
                <input type="text" id="cardHolder" placeholder="Nombre del titular">
            </div>

            <div class="modal-actions">
                <button class="btn-cancel" onclick="closePaymentModal()">Cancelar</button>
                <button class="btn-buy" onclick="savePaymentMethod()">Guardar datos</button>
            </div>
        </div>
    </div>

</body>
<script>
    let pagoVerificado = false;

function openPaymentModal() {
    document.getElementById('paymentModal').style.display = 'block';
}

function closePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
}

function savePaymentMethod() {
    // Aquí podrías validar que los inputs de la tarjeta no estén vacíos
    pagoVerificado = true;
    
    // Cambiar visualmente el contenedor
    const btn = document.getElementById('paymentBtn');
    btn.classList.add('verified');
    document.getElementById('paymentStatusText').innerText = "Método de pago verificado";
    document.getElementById('paymentIconMain').setAttribute('icon', 'solar:check-circle-bold');
    
    // Habilitar el botón final
    document.getElementById('btnConfirmarFinal').disabled = false;
    
    closePaymentModal();
}

function cancelarCarrito() {
    if(confirm("¿Estás seguro de que deseas vaciar el carrito?")) {
        // Limpiar LocalStorage y redirigir
        localStorage.removeItem('pesca_carrito');
        window.location.href = 'limpiar_carrito.php'; // Archivo que haga el DELETE en la BD
    }
}

// Envío del pedido a la BD
document.getElementById('formFinalizarCompra').onsubmit = async function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('btnConfirmarFinal');
    btn.disabled = true;
    btn.innerText = "Procesando...";

    const datosPedido = {
        telefono: document.getElementById('tel_contacto').value,
        fecha: document.getElementById('fecha_entrega').value,
        direccion: document.getElementById('direccion_entrega').value
    };

    try {
        const response = await fetch('procesar_pedido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datosPedido)
        });

        const resultado = await response.json();

        if (response.ok && resultado.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: '¡Pedido realizado!',
                text: 'Tu compra se ha procesado con éxito.',
                confirmButtonColor: '#2ecc71'
            }).then(() => {
                localStorage.removeItem('pesca_carrito');
                window.location.href = 'historial.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error en el pedido',
                text: resultado.message || "No se pudo procesar el pedido.",
                confirmButtonColor: '#e74c3c'
            });
            btn.disabled = false;
            btn.innerText = "Confirmar compra";
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: 'No pudimos conectar con el servidor.',
            confirmButtonColor: '#e74c3c'
        });
        btn.disabled = false;
        btn.innerText = "Confirmar compra";
    }
};
</script>
</html>