<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><img src="../../../imgs/pclogo2.png"></div>
        <span>PescaConecta</span>
    </div>
    
    <div class="sidebar-separator"></div>

    <nav class="sidebar-menu">
        <a href="inicio.php" class="<?= $current_page == 'inicio.php' ? 'active' : '' ?>">
            <iconify-icon icon="codicon:home"></iconify-icon>
            <span>Inicio</span>
        </a>
        <a href="pedidos.php" class="<?= $current_page == 'pedidos.php' ? 'active' : '' ?>">
            <iconify-icon icon="solar:clipboard-list-broken"></iconify-icon>
            <span>Pedidos</span>
        </a>
        <a href="publicar.php" class="<?= $current_page == 'publicar.php' ? 'active' : '' ?>">
            <iconify-icon icon="solar:add-circle-broken"></iconify-icon>
            <span>Publicar producto</span>
        </a>
        <a href="productos.php" class="<?= $current_page == 'productos.php' ? 'active' : '' ?>">
            <iconify-icon icon="solar:box-broken"></iconify-icon>
            <span>Mis productos</span>
        </a>
        <a href="ventas.php" class="<?= $current_page == 'ventas.php' ? 'active' : '' ?>">
            <iconify-icon icon="solar:wad-of-money-broken"></iconify-icon>
            <span>Mis ventas</span>
        </a>
        <a href="perfil.php" class="<?= $current_page == 'perfil.php' ? 'active' : '' ?>">
            <iconify-icon icon="solar:user-circle-broken"></iconify-icon>
            <span>Perfil</span>
        </a>
    </nav>
</aside>