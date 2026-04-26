<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PescaConecta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #257cc7;
            --accent: #00f2fe;
            --navbar-gradient: linear-gradient(90deg, #257cc7 0%, #00f2fe 100%);
            --text-dark: #2d3436;
            --text-gray: #636e72;
            --bg-light: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

        body {
            background-color: #f8fbff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- NAVIGATION PILLS --- */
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
        }

        .nav-right-group {
            display: flex;
            gap: 12px;
            pointer-events: auto;
            margin-right: 0.9rem;
        }

        .pill {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 6px 18px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.4);
            pointer-events: auto;
            transition: 0.3s;
        }

        .logo-pill {
            padding: 5px 12px 5px 6px;
        }

        .pill-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pill-logo img { width: 50px; height: 50px; }
        .pill-logo span { font-weight: 700; color: var(--primary); font-size: 0.95rem; }

        .back-btn {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            text-decoration: none;
            font-size: 1.5rem;
            transition: 0.3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
        }

        .back-btn:hover { background: var(--primary); color: white; }

        .nav-btn {
            text-decoration: none;
            color: var(--text-gray);
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 50px;
            transition: 0.3s;
        }

        .nav-btn iconify-icon { font-size: 1.2rem; }

        .nav-btn.active {
            background: var(--navbar-gradient);
            color: white;
        }

        .nav-btn:hover:not(.active) { color: var(--primary); }

        /* --- MAIN LAYOUT --- */
        .split-screen {
            display: flex;
            min-height: 100vh;
        }

        .left-side {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 8% 40px;
            position: relative;
        }

        .right-side {
            flex: 1;
            /* Tu imagen original de pesca */
            background: url('https://images.unsplash.com/photo-1596519398082-726c1594c985?q=80&w=1527&auto=format&fit=crop') center center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 10%;
        }

        .right-side::after {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            /* Ajusté un poco la opacidad del overlay para que el texto resalte mejor */
            background: linear-gradient(135deg, rgba(0, 119, 181, 0.8) 0%, rgba(0, 0, 0, 0.87) 100%);
            z-index: 1;
        }

        .right-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: left;
        }

        .right-content h3 {
            font-size: 2.8rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .right-content p {
            font-size: 1.1rem;
            font-weight: 300;
            line-height: 1.6;
            opacity: 0.95;
        }

        /* --- FORM ELEMENTS --- */
        .form-header { text-align: center; margin-bottom: 40px; }
        .form-header h2 { font-size: 2.2rem; color: var(--text-dark); margin-bottom: 10px; }
        .form-header p { color: var(--text-gray); }

        /* --- INPUTS --- */
        .input-group { margin-bottom: 20px; position: relative; }
        .input-group input {
            width: 100%;
            padding: 15px 20px;
            background: #f9fbff;
            border: 2px solid #edf2f7;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .input-group input:focus { border-color: var(--primary); background: white; }

        .pass-container { position: relative; }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-gray);
            font-size: 1.2rem;
            transition: 0.3s;
        }

        .toggle-password:hover { color: var(--primary); }

        /* --- BUTTONS --- */
        .btn-submit {
            background: var(--navbar-gradient);
            box-shadow: 0 4px 10px rgba(79, 172, 254, 0.3);
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {

            box-shadow: 0 6px 15px rgba(79, 172, 254, 0.5);

            transform: translateY(-2px);

        }

        .footer-link {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .footer-link a { color: var(--primary); text-decoration: none; font-weight: 600; }
        .footer-link a:hover { text-decoration: underline; }

        /* --- RESPONSIVE OPTIMIZADO --- */
        @media (max-width: 900px) {
            .right-side { display: none; }
            .left-side { padding: 120px 5% 40px; }
            .nav-right-group { margin-right: 0px; }
        }

        @media (max-width: 768px) {
            .pill-nav {
                top: 15px;
                padding: 0 15px;
            }
            .btn-text, .desktop-text span { display: none; }
            .pill { padding: 6px 10px; gap: 5px; }
            .nav-right-group { gap: 8px; }
            .nav-btn { padding: 6px; }
            .pill-logo img { width: 28px; height: 28px; }
            .logo-pill { padding: 4px; gap: 8px; }
            .back-btn { width: 38px; height: 38px; font-size: 1.3rem; }
        }
    </style>
</head>
<body>

    <nav class="pill-nav">
        <div class="pill logo-pill">
            <a href="index.php" class="back-btn">
                <iconify-icon icon="solar:alt-arrow-left-linear"></iconify-icon>
            </a>
            <div class="pill-logo desktop-text">
                <img src="imgs/pclogo.png" alt="Logo">
            </div>
        </div>
        
        <div class="nav-right-group">
            <div class="pill">
                <a href="index.php" class="nav-btn">
                    <iconify-icon icon="solar:home-smile-bold"></iconify-icon> 
                    <span class="btn-text">Sitio principal</span>
                </a>
            </div>
            <div class="pill">
                <a href="login.php" class="nav-btn active">
                    <iconify-icon icon="solar:user-bold"></iconify-icon> 
                    <span class="btn-text">Entrada</span>
                </a>
                <a href="registro.php" class="nav-btn">
                    <iconify-icon icon="solar:user-plus-bold"></iconify-icon> 
                    <span class="btn-text">Registro</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="split-screen">
        <div class="left-side">
            <div class="form-header">
                <h2>Inicio de sesión</h2>
                <p>¡Bienvenido de vuelta!</p>
            </div>

            <form id="formLogin">
                <div class="input-group">
                    <input type="email" name="email" placeholder="Correo electrónico" required>
                </div>
                
                <div class="input-group pass-container">
                    <input type="password" name="password" id="password" placeholder="Contraseña" required>
                    <iconify-icon icon="lucide:eye" class="toggle-password" id="togglePassword"></iconify-icon>
                </div>

                <button type="submit" class="btn-submit">Entrar</button>

                <div class="footer-link">
                    <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
                </div>
            </form>
        </div>

        <div class="right-side">
            <div class="right-content">
                <h3>El anzuelo perfecto para tu negocio digital...</h3>
                <p>Únete a la red comercial más grande de la región. Conecta directamente con proveedores y compradores, gestiona tu inventario en tiempo real y haz crecer tus ventas de forma segura y rápida.</p>
            </div>
        </div>
    </main>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');

        // Lógica del ojo adaptada a los iconos Lucide del nuevo diseño
        togglePassword.addEventListener('click', function() {
            const isPass = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPass ? 'text' : 'password');
            this.setAttribute('icon', isPass ? 'lucide:eye-off' : 'lucide:eye');
        });

        // Envío de Formulario con AJAX (Mantenido intacto)
        document.getElementById('formLogin').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('auth_login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Acceso concedido',
                        text: data.message,
                        heightAuto: false,
                        timerProgressBar: true,
                        timer: 1700,
                        showConfirmButton: false
                    }).then(() => {
                        // Lógica de redirección inteligente:
                        if (data.tipo === 'vendedor') {
                            window.location.href = 'dashboards/vendedor/inicio.php';
                        } else if (data.tipo === 'comprador') {
                            window.location.href = 'dashboards/comprador/inicio.php';
                        } else {
                            // Por si tienes un admin o algún otro rol en el futuro
                            window.location.href = 'index.php'; 
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de acceso',
                        text: data.message,
                        heightAuto: false,
                        confirmButtonColor: '#257cc7' // Color principal actualizado
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error de red',
                    text: 'No se pudo conectar con el servidor.',
                    heightAuto: false,
                    confirmButtonColor: '#257cc7'
                });
            });
        });
    </script>
</body>
</html>