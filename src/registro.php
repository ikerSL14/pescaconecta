<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - PescaConecta</title>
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

        /* Ajuste específico para la pill del logo */
        .logo-pill {
            padding: 5px 12px 5px 6px; /* Menos espacio a la izquierda para el botón circular */
        }

        .pill-logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pill-logo img { width: 50px; height: 50px; }
.pill-logo span { font-weight: 700; color: var(--primary); font-size: 0.95rem; }

/* Botón atrás estilo circular dentro de la pill */
.back-btn {
    width: 38px;
    height: 38px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    text-decoration: none;
    font-size: 1.3rem;
    transition: 0.3s;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
}

.back-btn:hover { background: var(--primary); color: white; }

/* Botones de navegación */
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
            padding: 50px 8% 40px;
            position: relative;
        }

        .right-side {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1543140313-318677635120?q=80&w=1527&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') center center/cover no-repeat;
            position: relative;
            padding: 0 9.5%;
        }

        .right-side::after {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(45deg, rgba(37, 124, 199, 0.6), rgba(0, 242, 254, 0.4));
        }

        /* --- FORM ELEMENTS --- */
        .back-btn {
           
            width: 45px;
            height: 45px;
            background: #ffffff;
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

        .form-header { text-align: center; margin-bottom: 40px; }
        .form-header h2 { font-size: 2.2rem; color: var(--text-dark); }
        .form-header p { color: var(--text-gray); }

        /* --- STEPPER --- */
        .stepper {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
            position: relative;
        }

        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #eee;
            color: #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            position: relative;
            z-index: 2;
            transition: 0.4s;
        }

        .step-circle.active {
            background: var(--navbar-gradient);
            color: white;
            box-shadow: 0 5px 15px rgba(37, 124, 199, 0.3);
        }

        /* --- INPUTS --- */
        .form-step { display: none; }
        .form-step.active { display: block; animation: fadeIn 0.5s ease; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .input-group { margin-bottom: 20px; position: relative; }
        .input-group input, .input-group select {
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
        }

        /* --- BUTTONS --- */
        .btn-next {
            background: var(--navbar-gradient);
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 50px; /* Pill style for next */
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            opacity: 0.3;
            pointer-events: none;
        }

        .btn-next.enabled { opacity: 1; pointer-events: auto; }

        .btn-submit {
            background: var(--primary); /* Rectangular style for final */
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover { background: #1a5a92; }

        .footer-link {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .footer-link a { color: var(--primary); text-decoration: none; font-weight: 600; }

        /* --- RESPONSIVE OPTIMIZADO --- */
@media (max-width: 900px) {
    .right-side { display: none; }
    .left-side { padding: 120px 5% 40px; }
}

@media (max-width: 768px) {
    .pill-nav {
        top: 15px;
        padding: 0 15px;
    }

    /* OCULTAR TEXTO EN MÓVILES */
    .btn-text, .desktop-text span {
        display: none;
    }

    .pill {
        padding: 6px 10px; /* Reducimos el padding al mínimo */
        gap: 5px;
    }

    .nav-right-group {
        gap: 8px;
    }

    .nav-btn {
        padding: 6px; /* Botón casi circular para iconos */
    }

    .pill-logo img {
        width: 28px;
        height: 28px;
    }
    
    .logo-pill {
        padding: 4px;
        gap: 8px;
    }
}
    </style>
</head>
<body>

    <nav class="pill-nav">
    <div class="pill logo-pill">
        <a href="login.php" class="back-btn">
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
            <a href="login.php" class="nav-btn">
                <iconify-icon icon="solar:user-bold"></iconify-icon> 
                <span class="btn-text">Entrada</span>
            </a>
            <a href="registro.php" class="nav-btn active">
                <iconify-icon icon="solar:user-plus-bold"></iconify-icon> 
                <span class="btn-text">Registro</span>
            </a>
        </div>
    </div>
</nav>

    <main class="split-screen">
        <div class="left-side">
            

            <div class="form-header">
                <h2>Crear cuenta</h2>
                <p>Cuéntanos sobre ti</p>
            </div>

            <div class="stepper">
                <div class="step-circle active" id="step1-circle">
                    <iconify-icon icon="solar:user-circle-bold"></iconify-icon>
                </div>
                <div class="step-circle" id="step2-circle">
                    <iconify-icon icon="solar:key-minimalistic-bold"></iconify-icon>
                </div>
            </div>

            <form id="formRegistro">
                <div class="form-step active" id="step1">
                    <div class="input-group">
                        <input type="text" name="nombre" id="nombre" placeholder="Nombre(s)" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="apellido_paterno" id="ap_paterno" placeholder="Apellido Paterno" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="apellido_materno" id="ap_materno" placeholder="Apellido Materno" required>
                    </div>
                    <button type="button" class="btn-next" id="nextBtn">Siguiente</button>
                </div>

                <div class="form-step" id="step2">
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Correo electrónico" required>
                    </div>
                    <div class="input-group pass-container">
                        <input type="password" name="password" id="pass" placeholder="Contraseña" required>
                        <iconify-icon icon="lucide:eye" class="toggle-password" onclick="toggle('pass', this)"></iconify-icon>
                    </div>
                    <div class="input-group pass-container">
                        <input type="password" name="confirm_password" id="confirm_pass" placeholder="Confirmar contraseña" required>
                        <iconify-icon icon="lucide:eye" class="toggle-password" onclick="toggle('confirm_pass', this)"></iconify-icon>
                    </div>
                    <div class="input-group">
                        <select name="tipo" required>
                            <option value="" disabled selected>Tipo de cuenta</option>
                            <option value="vendedor">Vendedor (Ofrezco productos)</option>
                            <option value="comprador">Comprador (Busco productos)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">Registrarse ahora</button>
                </div>

                <div class="footer-link">
                    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
                </div>
            </form>
        </div>

        <div class="right-side"></div>
    </main>

    <script>
        // Lógica de validación para el botón "Siguiente"
        const nextBtn = document.getElementById('nextBtn');
        const inputsStep1 = ['nombre', 'ap_paterno', 'ap_materno'];
        
        function checkStep1() {
            const allFilled = inputsStep1.every(id => document.getElementById(id).value.trim() !== "");
            if(allFilled) {
                nextBtn.classList.add('enabled');
            } else {
                nextBtn.classList.remove('enabled');
            }
        }

        inputsStep1.forEach(id => {
            document.getElementById(id).addEventListener('input', checkStep1);
        });

        // Cambio de fases
        nextBtn.addEventListener('click', () => {
            document.getElementById('step1').classList.remove('active');
            document.getElementById('step2').classList.add('active');
            document.getElementById('step2-circle').classList.add('active');
        });

        // Mostrar/Ocultar Contraseña
        function toggle(id, el) {
            const input = document.getElementById(id);
            const isPass = input.type === "password";
            input.type = isPass ? "text" : "password";
            el.setAttribute('icon', isPass ? 'lucide:eye-off' : 'lucide:eye');
        }

        // AJAX - Manteniendo tu lógica original funcional
        document.getElementById('formRegistro').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('auth_registro.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Logrado!',
                        text: data.message,
                        timer: 2500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message,
                        confirmButtonColor: '#257cc7'
                    });
                }
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No pudimos conectar con el servidor.' });
            });
        });
    </script>
</body>
</html>