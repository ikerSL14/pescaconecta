<?php
session_start();
require_once 'db.php';

// Detectar estado de sesión
$is_logged = isset($_SESSION['user_id']);
$user_tipo = $is_logged ? $_SESSION['user_tipo'] : null;
$user_nombre = $is_logged ? explode(' ', $_SESSION['user_nombre'])[0] : '';

// Configuración del Hero según el rol
$hero_config = [
    'guest' => [
        'title' => 'La mejor red de pescadería',
        'desc' => 'Conecta con el marketplace donde pescadores y compradores impulsan la economía local.',
        'btn_text' => 'Comenzar ahora',
        'btn_link' => 'login.php',
        'img' => 'https://images.unsplash.com/photo-1641756570812-37d56ae67ab3?q=80&w=871&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
    ],
    'vendedor' => [
        'title' => '¡Hola de nuevo, ' . $user_nombre . '! 👋',
        'desc' => 'Tu mercancía no espera. Administra tus existencias, controla tus ventas y haz crecer tu negocio hoy mismo desde tu panel.',
        'btn_text' => 'Ir a mi Panel de Control',
        'btn_link' => 'dashboards/vendedor/inicio.php',
        'img' => 'https://images.unsplash.com/photo-1516715094483-75da7dee9758?q=80&w=1374&auto=format&fit=crop'
    ],
    'comprador' => [
        'title' => 'La pesca del día te espera, ' . $user_nombre,
        'desc' => 'Descubre el fruto del esfuerzo de nuestros productores locales. Opciones frescas, de calidad y al mejor precio de la región.',
        'btn_text' => 'Explorar Productos',
        'btn_link' => 'dashboards/comprador/inicio.php',
        'img' => 'https://images.unsplash.com/photo-1551730459-92db2a308d6a?q=80&w=1200&auto=format&fit=crop'
    ]
];

// Elegir configuración activa
$current_hero = $is_logged ? $hero_config[$user_tipo] : $hero_config['guest'];

// Obtener los últimos 10 productos (Ruta de uploads en raíz)
$query = "SELECT p.*, u.nombre as v_nombre, u.apellido_paterno as v_paterno 
          FROM productos p 
          JOIN usuarios u ON p.id_vendedor = u.id 
          WHERE p.estado = 'disponible' 
          ORDER BY p.id DESC 
          LIMIT 10";
$stmt = $pdo->query($query);
$productos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PescaConecta - Marketplace Local</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        :root {
            --primary: #00c3ff;
            --primary-dark: #031e36;
            --navbar-gradient: linear-gradient(90deg, #257cc7 0%, #03ccd6 100%); /* Azul celeste moderno */
            --text-light: #ffffff;
            --text-dark: #2c3e50;
            --bg-light: #f9fbff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }

        /* --- NAVBAR --- */
        .navbar {
            background: var(--navbar-gradient);
            padding: 0.7rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-light);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar-logo { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 1.2rem; }
        /* Placeholder para tu logo */
        .logo-placeholder {
            width: 40px;
            height: 40px;
            background: transparent;
            border-radius: 50%;
            margin-left: 20px;
            margin-right: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
        }
        .logo-placeholder img { width: 65px; height: 65px;}

        .btn-nav-auth {
            background: rgb(255, 255, 255);
            color: var(--primary-dark);
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(5px);
        }

        .btn-nav-auth:hover { background: #264779; color: white}

        /* --- HERO --- */
        .hero {
            height: 100vh;
            background: linear-gradient(to right, rgba(3, 30, 54, 0.7), rgba(3, 30, 54, 0.5)), url('<?php echo $current_hero['img']; ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 8%;
        }

        .hero-content { max-width: 550px; color: white; animation: fadeInUp 0.8s ease-out; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-content h1 { font-size: 3rem; line-height: 1.1; margin-bottom: 20px; font-weight: 700; }
        .hero-content p { font-size: 1.1rem; margin-bottom: 30px; opacity: 0.9; line-height: 1.6; }

        /* --- AJUSTES NAVBAR --- */
.nav-links {
    display: flex;
    gap: 30px;
    margin-right: 5rem;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    opacity: 0.85;
    transition: 0.3s;
    position: relative;
}

.nav-links a:hover { opacity: 1; }
.nav-links a::after {
    content: '';
    position: absolute; width: 0; height: 2px;
    bottom: -5px; left: 0; background: white;
    transition: 0.3s;
}
.nav-links a:hover::after { width: 100%; }


.hero-container {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    align-items: center;
    gap: 50px;
    width: 100%;
}

.hero-badge {
    background: rgba(0, 195, 255, 0.2);
    color: var(--primary);
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
    display: inline-block;
    border: 1px solid rgba(0, 195, 255, 0.3);
}

/* --- VISUAL DE RED (DERECHA) --- */
.hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

.network-orbit {
    position: relative;
    width: 400px;
    height: 400px;
}

.node {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    z-index: 2;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.node-main {
    width: 130px; height: 130px;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(135deg, #00c3ff, #1187ee);
}
.node-main img { width: 80%; }

/* Posiciones de los nodos */
.node-1 { width: 60px; height: 60px; top: 10%; left: 10%; font-size: 2.1rem; }
.node-2 { width: 50px; height: 50px; top: 15%; right: 10%; font-size: 1.5rem; }
.node-3 { width: 70px; height: 70px; bottom: 15%; left: 5%; font-size: 1.8rem;  }
.node-4 { width: 55px; height: 55px; bottom: 10%; right: 15%; font-size: 1.6rem; }
.node-5 { width: 65px; height: 65px; top: 45%; right: -5%; font-size: 1.9rem;  color: var(--primary); }

/* Animaciones de flotación */
.float-anim { animation: float 4s ease-in-out infinite; }
.float-anim-delayed { animation: float 5s ease-in-out infinite 1s; }

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.network-svg {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 1;
}

/* Responsivo */
@media (max-width: 1024px) {
    .hero-container { grid-template-columns: 1fr; text-align: center; }
    .hero-visual { display: none; }
    .nav-links { display: none; }
    .hero-content { margin: 0 auto; }
}
        .btn-hero {
            background: #1187ee;
            color: white;
            text-decoration: none;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 10px 20px rgba(0, 195, 255, 0.3);
        }

        .btn-hero:hover { background: var(--primary); transform: scale(1.05); box-shadow: 0 15px 25px rgba(0, 195, 255, 0.4); }

        /* --- RECIENTES --- */
        .latest-section { padding: 5rem 10%; }
        .section-label { 
            display: inline-block; background: #e0f7ff; color: #007bbd; 
            padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; 
            font-weight: 700; text-transform: uppercase; margin-bottom: 15px;
        }
        .latest-section h2 { font-size: 2rem; margin-bottom: 40px; color: var(--primary-dark); }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #eee;
        }

        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

        .card-img { height: 200px; width: 100%; position: relative; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }
        .price-tag {
            position: absolute; top: 15px; right: 15px;
            background: white; color: var(--primary-dark);
            padding: 5px 12px; border-radius: 10px; font-weight: 700;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card-body { padding: 20px; }
        .card-body .seller { font-size: 0.75rem; color: #999; margin-bottom: 5px; display: block; }
        .card-body h3 { font-size: 1.2rem; margin-bottom: 10px; color: var(--primary-dark); }
        .card-body p { font-size: 0.9rem; color: #666; line-height: 1.5; margin-bottom: 20px; }

        .btn-view {
            width: 100%; display: block; text-align: center;
            background: #f0f4f8; color: var(--primary-dark);
            text-decoration: none; padding: 10px; border-radius: 12px;
            font-weight: 600; transition: 0.3s;
        }
        .btn-view:hover { background: var(--primary-dark); color: white; }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.5rem; }
            .navbar { padding: 0.7rem 1rem; }
            .brand-text { display: none; }
        }
        /* --- SECCIÓN VENTAJAS (PARALLAX) --- */
.parallax-section {
    position: relative;
    min-height: 500px;
    background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1469&auto=format&fit=crop'); /* Imagen de apretón de manos/negocios */
    background-attachment: fixed; /* El efecto Parallax */
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 80px 10%;
    overflow: hidden;
}

/* Capa oscura para legibilidad */
.parallax-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(3, 30, 54, 0.75); /* Azul muy oscuro semitransparente */
    z-index: 1;
}

.parallax-content {
    position: relative;
    z-index: 2;
    width: 100%;
    text-align: center;
    color: white;
}

.section-header-alt h2 {
    font-size: 2.5rem;
    margin-top: 10px;
    margin-bottom: 50px;
    font-weight: 700;
}

.badge-light {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Grid de Ventajas */
.advantages-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}

.advantage-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: 0.3s;
}

.advantage-item:hover {
    transform: translateY(-10px);
}

.advantage-circle {
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
    transition: 0.4s;
}

.advantage-circle iconify-icon {
    font-size: 3rem;
    color: var(--primary);
}

.advantage-item:hover .advantage-circle {
    background: var(--primary);
    border-color: var(--primary);
    box-shadow: 0 0 30px rgba(0, 195, 255, 0.5);
}

.advantage-item:hover .advantage-circle iconify-icon {
    color: white;
}

.advantage-item h3 {
    font-size: 1.4rem;
    margin-bottom: 10px;
}

.advantage-item p {
    font-size: 0.95rem;
    opacity: 0.8;
    max-width: 250px;
    line-height: 1.5;
}

/* --- RESPONSIVE VENTAJAS --- */
@media (max-width: 992px) {
    .advantages-grid {
        grid-template-columns: 1fr; /* Una sola columna en tablets y móviles */
        gap: 60px;
    }
    
    .parallax-section {
        background-attachment: scroll; /* Desactivar parallax en móviles para mejor rendimiento */
        padding: 60px 5%;
    }

    .section-header-alt h2 {
        font-size: 2rem;
    }
}
/* --- SECCIÓN CÓMO FUNCIONA --- */
.how-it-works {
    padding: 80px 10%;
    background: #ffffff;
    text-align: center;
}

.how-it-works .section-header {
    margin-bottom: 60px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.how-it-works h2 {
    font-size: 2.5rem;
    color: var(--primary-dark);
    margin-bottom: 15px;
    font-weight: 700;
}

.how-it-works p {
    color: #666;
    font-size: 1.1rem;
    line-height: 1.6;
}

/* Contenedor de Cards */
.roles-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 40px;
    max-width: 1000px;
    margin: 0 auto;
}

.role-card {
    background: #fdfdfd;
    padding: 50px 40px;
    border-radius: 30px;
    border: 1px solid #eee;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 0 5px 5px rgba(0, 0, 0, 0.22);
}

.role-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
    border-color: var(--primary);
}

/* Círculo de Icono */
.role-icon-circle {
    width: 90px;
    height: 90px;
    background: #f0f9ff;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 25px;
    transition: 0.3s;
}

.role-icon-circle iconify-icon {
    font-size: 2.8rem;
    color: var(--primary);
}

.role-card:hover .role-icon-circle {
    background: var(--primary);
}

.role-card:hover .role-icon-circle iconify-icon {
    color: white;
}

.role-card h3 {
    font-size: 1.6rem;
    color: var(--primary-dark);
    margin-bottom: 15px;
    font-weight: 700;
}

.role-card p {
    font-size: 0.95rem;
    color: #777;
    line-height: 1.7;
    margin-bottom: 30px;
}

/* Etiqueta de pie */
.role-tag {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--primary);
    letter-spacing: 1px;
    padding: 8px 20px;
    background: #e6f7ff;
    border-radius: 50px;
}

/* --- RESPONSIVE CÓMO FUNCIONA --- */
@media (max-width: 768px) {
    .roles-container {
        grid-template-columns: 1fr; /* Una card sobre otra en móvil */
    }
    
    .role-card {
        padding: 40px 20px;
    }

    .how-it-works h2 {
        font-size: 2rem;
    }
}
/* --- SECCIÓN REGIÓN --- */
.region-section {
    padding: 80px 10%;
    background: var(--bg-light);
}

.region-section .section-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 50px;
}

.region-section h2 {
    font-size: 2.5rem;
    color: var(--primary-dark);
    margin-bottom: 15px;
}

/* Borde degradado para el Mapa */
.map-wrapper {
    max-width: 1000px;
    margin: 0 auto;
}

.map-gradient-border {
    padding: 8px; /* El grosor del borde */
    background: var(--navbar-gradient); /* Usamos tu degradado de la navbar */
    border-radius: 24px;
    box-shadow: 0 15px 35px rgba(0, 195, 255, 0.2);
    overflow: hidden;
    line-height: 0; /* Elimina espacio extra debajo del iframe */
}

.map-gradient-border iframe {
    border-radius: 18px;
    display: block;
}

/* --- FOOTER --- */
.main-footer {
    background: var(--primary-dark);
    color: white;
    padding: 40px 10%;
    text-align: center;
}

.footer-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 1.2rem;
}

.footer-logo img {
    width: 40px;
}

.main-footer p {
    font-size: 0.9rem;
    opacity: 0.6;
}

.footer-social {
    display: flex;
    gap: 20px;
    font-size: 1.5rem;
}

.footer-social a {
    color: white;
    opacity: 0.7;
    transition: 0.3s;
}

.footer-social a:hover {
    color: var(--primary);
    opacity: 1;
}

/* --- RESPONSIVE FINAL --- */
@media (max-width: 768px) {
    .region-section {
        padding: 60px 5%;
    }
    
    .region-section h2 {
        font-size: 2rem;
    }

    .map-gradient-border iframe {
        height: 300px;
    }
}
/* --- SECCIÓN QUIÉNES SOMOS --- */
.about-section {
    padding: 100px 10%;
    background: #ffffff;
}

.about-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
}

.about-visual {
    position: relative;
    height: 500px;
}

.img-box {
    border-radius: 20px;
    overflow: hidden;
    position: absolute;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.box-large {
    width: 70%;
    height: 400px;
    top: 0;
    left: 0;
    z-index: 1;
}

.box-small {
    width: 60%;
    height: 300px;
    bottom: 0;
    right: 0;
    z-index: 2;
    border: 8px solid white; /* Efecto de separación visual */
}

.about-text h2 {
    font-size: 2.5rem;
    color: var(--primary-dark);
    margin-bottom: 20px;
    font-weight: 700;
}

.about-text p {
    color: #555;
    line-height: 1.8;
    margin-bottom: 20px;
    font-size: 1.05rem;
}

/* --- SECCIÓN TESTIMONIOS --- */
.testimonials-section {
    padding: 100px 10%;
    background: #f4f7f9; /* Fondo grisáceo muy claro */
    text-align: center;
}

.testimonial-container {
    max-width: 900px;
    margin: 0 auto;
}

.quote-icon {
    font-size: 4rem;
    color: var(--primary);
    margin-bottom: 30px;
    opacity: 0.4;
}

.testimonial-text {
    font-size: 1.6rem;
    color: var(--primary-dark);
    font-style: italic;
    line-height: 1.5;
    margin-bottom: 40px;
    font-weight: 500;
}

.testimonial-user {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.user-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--primary);
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-details h4 {
    font-size: 1.2rem;
    color: var(--primary-dark);
}

.user-details span {
    font-size: 0.9rem;
    color: #888;
}

/* --- RESPONSIVE ADICIONAL --- */
@media (max-width: 992px) {
    .about-container {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 40px;
    }

    .about-visual {
        height: 400px;
        max-width: 500px;
        margin: 0 auto;
    }

    .about-text .section-label {
        margin: 0 auto 15px;
    }

    .testimonial-text {
        font-size: 1.3rem;
    }
}

/* --- NAVIGATION PILLS BASE --- */
.pill-nav {
    position: fixed;
    top: 20px;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 5%;
    z-index: 1000;
    pointer-events: none;
    margin-left:2rem;
}

.nav-right-group {
    display: flex;
    gap: 12px;
    pointer-events: auto;
}

.pill {
    background: var(--navbar-gradient);
    backdrop-filter: blur(10px);
    padding: 6px 18px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    pointer-events: auto;
    transition: 0.3s;
}

/* --- ESTILOS DE LOS BOTONES Y LINKS DENTRO DE LAS PILLS --- */
.logo-pill { padding: 5px 18px 5px 6px; }
.pill-logo { display: flex; align-items: center; gap: 10px; padding-left: 1rem; padding-top: 0.4rem;
padding-bottom: 0.4rem;}
.pill-logo img { width: 55px; height: 25px; }
.pill-logo span { font-weight: 800; color: white; font-size: 1rem; }

.nav-btn {
    text-decoration: none;
    color: white;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 50px;
    transition: 0.3s;
    cursor: pointer;
}

.nav-btn iconify-icon { font-size: 1.2rem; }

.nav-btn.active {
    background: var(--navbar-gradient, linear-gradient(135deg, #1e3a63, #3a6b9c));
    color: white;
}

.nav-btn:hover:not(.active) { color: #264779; background: rgb(43, 223, 230); }

/* Ocultar elementos para lógica responsiva */
.show-on-mobile { display: none; }

/* --- MOBILE SIDE MENU --- */
.mobile-side-menu {
    position: fixed;
    top: 0;
    right: -300px;
    width: 280px;
    height: 100vh;
    background: white;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    z-index: 1001;
    transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    padding: 25px 20px;
}

.mobile-side-menu.open { right: 0; }

.menu-header { 
    display: flex; justify-content: space-between; align-items: center; 
    border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px; 
}
.menu-title { font-weight: 800; font-size: 1.2rem; color: var(--primary-dark); }
.close-menu-btn { background: none; border: none; font-size: 2rem; color: #888; cursor: pointer; transition: 0.3s; }
.close-menu-btn:hover { color: #f44336; }

.menu-links { display: flex; flex-direction: column; gap: 10px; }
.menu-links a { 
    text-decoration: none; color: #444; font-weight: 600; font-size: 1.05rem; 
    display: flex; align-items: center; gap: 12px; padding: 12px; 
    border-radius: 12px; transition: 0.2s; 
}
.menu-links a:hover { background: rgba(38, 71, 121, 0.08); color: var(--primary); }
.menu-links iconify-icon { font-size: 1.4rem; color: var(--primary); }

.menu-overlay { 
    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
    background: rgba(0,0,0,0.4); backdrop-filter: blur(3px);
    z-index: 1000; opacity: 0; visibility: hidden; transition: 0.3s; 
}
.menu-overlay.show { opacity: 1; visibility: visible; }

/* --- RESPONSIVIDAD --- */
@media (max-width: 992px) {
    .hide-on-mobile { display: none; } /* Oculta la pill central */
    .show-on-mobile { display: flex; } /* Muestra el botón hamburguesa */
    .btn-text { display: none; } /* Oculta texto de entrar/registro, deja solo iconos */
    
    .pill-nav { top: 15px; padding: 0 15px; margin-left: 0px;}
    .pill { padding: 6px 10px; gap: 5px; }
    .nav-btn { padding: 8px; }
    .desktop-text { display: none; } /* Oculta el nombre al lado del logo para ahorrar espacio */
    .pill-logo{padding-left:10px; padding-right: 10px;}
    .pill-logo img { width: 35px; height: 20px; }
}
    </style>
</head>
<body>

    <div class="menu-overlay" id="menuOverlay" onclick="toggleMobileMenu()"></div>

<div class="mobile-side-menu" id="mobileMenu">
    <div class="menu-header">
        <span class="menu-title">PescaConecta</span>
        <button class="close-menu-btn" onclick="toggleMobileMenu()">
            <iconify-icon icon="solar:close-circle-linear"></iconify-icon>
        </button>
    </div>
    <div class="menu-links">
        <a href="#productos" onclick="toggleMobileMenu()"><iconify-icon icon="solar:box-bold-duotone"></iconify-icon> Productos</a>
        <a href="#ventajas" onclick="toggleMobileMenu()"><iconify-icon icon="solar:star-bold-duotone"></iconify-icon> Ventajas</a>
        <a href="#funcionamiento" onclick="toggleMobileMenu()"><iconify-icon icon="solar:settings-bold-duotone"></iconify-icon> Cómo funciona</a>
        <a href="#region" onclick="toggleMobileMenu()"><iconify-icon icon="solar:map-point-bold-duotone"></iconify-icon> Región</a>
    </div>
</div>

<nav class="pill-nav">
    <div class="pill logo-pill">
        <div class="pill-logo">
            <img src="imgs/pclogowhite.png" alt="Logo PescaConecta">
            <span class="desktop-text">PescaConecta</span>
        </div>
    </div>
    
    <div class="pill middle-pill hide-on-mobile">
        <a href="#productos" class="nav-btn">
            <iconify-icon icon="solar:box-bold-duotone"></iconify-icon> 
            <span>Productos</span>
        </a>
        <a href="#ventajas" class="nav-btn">
            <iconify-icon icon="solar:star-bold-duotone"></iconify-icon> 
            <span>Ventajas</span>
        </a>
        <a href="#funcionamiento" class="nav-btn">
            <iconify-icon icon="solar:settings-bold-duotone"></iconify-icon> 
            <span>Cómo funciona</span>
        </a>
        <a href="#region" class="nav-btn">
            <iconify-icon icon="solar:map-point-bold-duotone"></iconify-icon> 
            <span>Región</span>
        </a>
    </div>
    
    <div class="nav-right-group">
        <div class="pill auth-pill">
            <?php if (isset($is_logged) && $is_logged): ?>
                <a href="panel.php" class="nav-btn active">
                    <iconify-icon icon="solar:user-bold-duotone"></iconify-icon> 
                    <span class="btn-text">Ir al panel</span>
                </a>
            <?php else: ?>
                <a href="login.php" class="nav-btn">
                    <iconify-icon icon="solar:user-bold"></iconify-icon> 
                    <span class="btn-text">Entrar</span>
                </a>
                <a href="registro.php" class="nav-btn">
                    <iconify-icon icon="solar:user-plus-bold"></iconify-icon> 
                    <span class="btn-text">Registro</span>
                </a>
            <?php endif; ?>
        </div>

        <div class="pill mobile-menu-btn show-on-mobile">
            <button class="nav-btn" onclick="toggleMobileMenu()" style="background:transparent; border:none; padding: 6px;">
                <iconify-icon icon="solar:hamburger-menu-linear" style="font-size: 1.5rem;"></iconify-icon>
            </button>
        </div>
    </div>
</nav>

<header class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-badge">Explora el comercio local</span>
            <h1><?php echo $current_hero['title']; ?></h1>
            <p><?php echo $current_hero['desc']; ?></p>
            <a href="<?php echo $current_hero['btn_link']; ?>" class="btn-hero">
                <?php echo $current_hero['btn_text']; ?>
                <iconify-icon icon="solar:alt-arrow-right-bold-duotone"></iconify-icon>
            </a>
        </div>

        <div class="hero-visual">
            <div class="network-orbit">
                <div class="node node-main">
                    <img src="imgs/pclogowhite.png" alt="PC">
                </div>
                
                <div class="node node-1 float-anim">
                    <iconify-icon icon="solar:user-circle-bold-duotone"></iconify-icon>
                </div>
                <div class="node node-2 float-anim-delayed">
                    <iconify-icon icon="solar:box-bold-duotone"></iconify-icon>
                </div>
                <div class="node node-3 float-anim">
                    <iconify-icon icon="solar:user-hand-up-bold-duotone"></iconify-icon>
                </div>
                <div class="node node-4 float-anim-delayed">
                    <iconify-icon icon="solar:shop-bold-duotone"></iconify-icon>
                </div>
                <div class="node node-5 float-anim">
                    <iconify-icon icon="solar:dollar-bold-duotone"></iconify-icon>
                </div>

                <svg class="network-svg" viewBox="0 0 400 400">
                    <path d="M200,200 L100,100 M200,200 L300,100 M200,200 L100,300 M200,200 L300,300 M200,200 L350,200" stroke="rgba(255,255,255,0.2)" stroke-width="2" stroke-dasharray="5,5" />
                </svg>
            </div>
        </div>
    </div>
</header>

    <section class="latest-section" id="productos">
        <span class="section-label">Mercado en vivo</span>
        <h2>Lo más reciente</h2>

        <div class="products-grid">
            <?php foreach ($productos as $p): ?>
                <article class="product-card">
                    <div class="card-img">
                        <span class="price-tag">$<?php echo number_format($p['precio_kg'], 2); ?>/Kg</span>
                        <img src="uploads/productos/<?php echo $p['imagen_url']; ?>" alt="<?php echo $p['nombre']; ?>">
                    </div>
                    <div class="card-body">
                        <span class="seller">
                            <iconify-icon icon="solar:shop-bold" style="vertical-align: middle;"></iconify-icon> 
                            <?php echo $p['v_nombre'] . ' ' . $p['v_paterno']; ?>
                        </span>
                        <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
                        <p><?php echo mb_strimwidth($p['descripcion'], 0, 80, "..."); ?></p>
                        <a href="login.php" class="btn-view">Ver detalles</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="about-section" id="about-us">
    <div class="about-container">
        <div class="about-visual">
            <div class="img-box box-large">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1470&auto=format&fit=crop" alt="Innovación">
            </div>
            <div class="img-box box-small">
                <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=1470&auto=format&fit=crop" alt="Tecnología">
            </div>
        </div>

        <div class="about-text">
            <span class="section-label">Nuestra Esencia</span>
            <h2>¿Quiénes somos?</h2>
            <p>Somos <strong>PescaConecta</strong>, una plataforma tecnológica nacida en el corazón de Tabasco con la misión de modernizar el sector pesquero local. Creemos en el poder de la tecnología para acortar distancias entre el productor y el consumidor final.</p>
            <p>Nuestro equipo trabaja para brindar un ecosistema digital transparente, seguro y eficiente, donde la calidad del producto y el esfuerzo del pescador sean los verdaderos protagonistas de la economía regional.</p>
        </div>
    </div>
</section>

    <section class="parallax-section" id="ventajas">
    <div class="parallax-overlay"></div>
    <div class="parallax-content">
        <div class="section-header-alt">
            <span class="badge-light">¿Por qué elegirnos?</span>
            <h2>Ventajas de PescaConecta</h2>
        </div>

        <div class="advantages-grid">
            <div class="advantage-item">
                <div class="advantage-circle">
                    <iconify-icon icon="solar:shield-check-bold-duotone"></iconify-icon>
                </div>
                <h3>Seguridad Total</h3>
                <p>Transacciones protegidas y usuarios verificados para tu tranquilidad.</p>
            </div>

            <div class="advantage-item">
                <div class="advantage-circle">
                    <iconify-icon icon="solar:users-group-rounded-bold-duotone"></iconify-icon>
                </div>
                <h3>Comercio Local</h3>
                <p>Impulsamos la economía de la región conectando directamente a la fuente.</p>
            </div>

            <div class="advantage-item">
                <div class="advantage-circle">
                    <iconify-icon icon="solar:delivery-bold-duotone"></iconify-icon>
                </div>
                <h3>Frescura Garantizada</h3>
                <p>Del mar a tu mesa en tiempo récord, sin intermediarios innecesarios.</p>
            </div>
        </div>
    </div>
</section>
<section class="how-it-works" id="funcionamiento">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Tu camino en la red</span>
            <h2>¿Cómo funciona?</h2>
            <p>Es simple: Solo tienes que registrarte y elegir tu tipo de cuenta para comenzar a disfrutar de los beneficios de PescaConecta.</p>
        </div>

        <div class="roles-container">
            <div class="role-card">
                <div class="role-icon-wrapper">
                    <div class="role-icon-circle">
                        <iconify-icon icon="solar:cart-large-minimalistic-bold-duotone"></iconify-icon>
                    </div>
                </div>
                <h3>Cuenta Comprador</h3>
                <p>Accede a un catálogo exclusivo de productos frescos directamente de los pescadores. Compara precios, verifica la calidad y apoya al comercio local con cada compra.</p>
                <div class="role-tag">Quiero comprar</div>
            </div>

            <div class="role-card">
                <div class="role-icon-wrapper">
                    <div class="role-icon-circle">
                        <iconify-icon icon="solar:clapperboard-edit-bold-duotone"></iconify-icon>
                    </div>
                </div>
                <h3>Cuenta Vendedor</h3>
                <p>Digitaliza tu negocio. Gestiona tus inventarios, publica tus productos en tiempo real y conecta con cientos de clientes interesados en la mejor pesca de la región.</p>
                <div class="role-tag">Quiero vender</div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-section">
    <div class="testimonial-container">
        <div class="testimonial-content">
            <div class="quote-icon">
                <iconify-icon icon="gridicons:quote"></iconify-icon>
            </div>
            
            <p class="testimonial-text">
                "PescaConecta ha impulsado significativamente la economía local al brindar un espacio seguro donde compradores y vendedores de pescado podemos realizar nuestras actividades sin complicaciones. Es la herramienta que nuestra región necesitaba para prosperar."
            </p>

            <div class="testimonial-user">
                <div class="user-avatar">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1374&auto=format&fit=crop" alt="Testimonio">
                </div>
                <div class="user-details">
                    <h4>Juan Carlos Hernández</h4>
                    <span>Comerciante en Villahermosa, Tabasco</span>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="region-section" id="region">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Cobertura</span>
            <h2>Nuestra Región</h2>
            <p>Actualmente operamos con orgullo en el estado de Tabasco, conectando las comunidades costeras con el mercado local. En PescaConecta, nuestra visión es expandirnos a nuevas fronteras, llevando esta red de comercio justo a regiones más allá del estado.</p>
        </div>

        <div class="map-wrapper">
            <div class="map-gradient-border">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1944260.4561602774!2d-93.17405627500001!3d17.867503126910282!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85edfb5f8f78cb4f%3A0xd426cb11d9866b44!2sTabasco!5e0!3m2!1ses-419!2smx!4v1777016519246!5m2!1ses-419!2smx" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-logo">
            <img src="imgs/pclogowhite.png" alt="Logo">
            <span>PescaConecta</span>
        </div>
        <p>© <?php echo date('Y'); ?> PescaConecta - Marketplace de Pesca Local. Todos los derechos reservados.</p>
        <div class="footer-social">
            <a href="#"><iconify-icon icon="solar:letter-bold"></iconify-icon></a>
            <a href="#"><iconify-icon icon="solar:phone-calling-bold"></iconify-icon></a>
        </div>
    </div>
</footer>
<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const overlay = document.getElementById('menuOverlay');
        
        menu.classList.toggle('open');
        overlay.classList.toggle('show');
    }
</script>
</body>
</html>