<?php
// Inicia la sesión solo si aún no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carga la conexión PDO ($pdo) a la base de datos registrousuario
require_once __DIR__ . '/conexion.php';

// Variable para almacenar mensajes de error si algo falla en el formulario
$error = '';

// Solo procesa datos cuando el formulario se envía por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Identifica si se envió 'registro' o 'login' desde el campo oculto
    $accion = $_POST['accion'] ?? '';

    // ==========================================
    // 1. PROCESO DE REGISTRO DE NUEVO USUARIO
    // ==========================================
    if ($accion === 'registro') {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmar = $_POST['confirmar_password'] ?? '';

        // Validaciones básicas de campos y formatos
        if (empty($nombre) || empty($email) || empty($password) || empty($confirmar)) {
            $error = "Por favor, completa todos los campos.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "El correo no es válido.";
        } elseif (strlen($password) < 8) {
            $error = "La contraseña debe tener al menos 8 caracteres.";
        } elseif ($password !== $confirmar) {
            $error = "Las contraseñas no coinciden.";
        } else {
            try {
                // Revisa si el correo ya existe en la tabla usuarios
                $stmtCheck = $pdo->prepare("SELECT ID FROM usuarios WHERE email = ? LIMIT 1");
                $stmtCheck->execute([$email]);

                if ($stmtCheck->fetch()) {
                    $error = "Este correo ya está registrado.";
                } else {
                    // Cifra la contraseña con bcrypt antes de guardarla
                    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                    // Inserta el usuario con rol 2 (usuario normal) y estado 1 (activo) por defecto
                    $stmt = $pdo->prepare("INSERT INTO usuarios (Nombre, email, password, cpassword, id_rol, estado) VALUES (?, ?, ?, ?, 2, 1)");
                    $stmt->execute([$nombre, $email, $passwordHash, $passwordHash]);

                    // Regenera el ID de sesión para mayor seguridad y guarda los datos en $_SESSION
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $pdo->lastInsertId();
                    $_SESSION['nombre_usuario'] = $nombre;
                    $_SESSION['id_rol'] = 2;

                    // Redirige al inicio del portafolio
                    header("Location: index.php");
                    exit();
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = "Error al registrar el usuario.";
            }
        }
    }

    // ==========================================
    // 2. PROCESO DE INICIO DE SESIÓN (LOGIN)
    // ==========================================
    if ($accion === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = "Por favor, completa todos los campos.";
        } else {
            try {
                // Busca al usuario por correo trayendo rol y estado
                $stmt = $pdo->prepare("SELECT ID, Nombre, email, password, id_rol, estado FROM usuarios WHERE email = ? LIMIT 1");
                $stmt->execute([$email]);
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verifica que exista el usuario y que la contraseña coincida con el hash guardado
                if (!$usuario || !password_verify($password, $usuario['password'])) {
                    $error = "Credenciales incorrectas.";
                } elseif ((int) $usuario['estado'] === 0) {
                    // Bloquea el acceso si la cuenta fue desactivada desde el panel admin
                    $error = "Tu cuenta está inactiva. Contacta a la administradora.";
                } else {
                    // Inicia sesión guardando ID, nombre y rol (1 = admin, 2 = usuario)
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $usuario['ID'];
                    $_SESSION['nombre_usuario'] = $usuario['Nombre'];
                    $_SESSION['id_rol'] = (int) $usuario['id_rol'];

                    header("Location: index.php");
                    exit();
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = "Error en el inicio de sesión.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Portafolio</title>
    <!-- Estilos generales y librería de íconos -->
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
</head>
<body class="body-login">

    <!-- Fondo animado con emojis -->
    <div class="fondo-animado">
        <div class="elemento e1">🐰</div>
        <div class="elemento zanahoria e2">🥕</div>
        <div class="elemento e3">🐇</div>
        <div class="elemento zanahoria e4">🥕</div>
        <div class="elemento e5">🐰</div>
    </div>

    <div class="login-contenedor-principal">
        <div class="auth-contenido-pagina">
            
            <!-- Enlace de regreso a index.php -->
            <a href="index.php" class="auth-regresar">← Volver al inicio</a>

            <div class="auth-titulo-box">
                <h2>¡Hola, <span>bienvenida</span>! 🌸</h2>
                <p>Ingresa o regístrate para descargar materiales</p>
            </div>

            <!-- Muestra el mensaje de error si ocurrió alguno en PHP -->
            <?php if (!empty($error)): ?>
                <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 12px; font-size: 0.85rem; text-align: center; margin-bottom: 20px; font-weight: 700; border: 2px solid #ffcdd2;">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <!-- Pestañas para cambiar entre Registro e Iniciar Sesión -->
            <div class="auth-pestanas">
                <button type="button" class="pestana-btn activo" id="tabRegistro" onclick="cambiarFormulario('registro')">Registrarse</button>
                <button type="button" class="pestana-btn" id="tabLogin" onclick="cambiarFormulario('login')">Iniciar Sesión</button>
            </div>

            <!-- Formulario que envía los datos a login.php -->
            <form class="auth-form" method="POST" action="login.php">
                <!-- Campo oculto que indica a PHP qué bloque ejecutar ('registro' o 'login') -->
                <input type="hidden" name="accion" id="inputAccion" value="registro">
                
                <!-- Campo Nombre (obligatorio solo en registro) -->
                <div class="form-grupo" id="grupoNombre">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre..." required>
                </div>

                <!-- Campo Email -->
                <div class="form-grupo">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="tucorreo@email.com" required>
                </div>

                <!-- Campo Password -->
                <div class="form-grupo">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <!-- Campo Confirmar Password (obligatorio solo en registro) -->
                <div class="form-grupo" id="grupoConfirmar">
                    <label for="confirmar">Confirmar Password</label>
                    <input type="password" id="confirmar" name="confirmar_password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-enviar-auth" id="btnSubmit">Registrarse</button>
            </form>

            <div class="auth-advertencia">
                <p>✨ Nota: Es necesario iniciar sesión o registrarse para desbloquear la descarga de proyectos y reportes.</p>
            </div>
        </div>
    </div>

    <script>
        // Alterna la vista y el atributo "required" según si el usuario elige 'login' o 'registro'
        function cambiarFormulario(tipo) {
            const tabRegistro = document.getElementById('tabRegistro');
            const tabLogin = document.getElementById('tabLogin');
            const grupoNombre = document.getElementById('grupoNombre');
            const grupoConfirmar = document.getElementById('grupoConfirmar');
            const inputNombre = document.getElementById('nombre');
            const inputConfirmar = document.getElementById('confirmar');
            const btnSubmit = document.getElementById('btnSubmit');
            const inputAccion = document.getElementById('inputAccion');

            if (tipo === 'login') {
                tabLogin.classList.add('activo');
                tabRegistro.classList.remove('activo');
                grupoNombre.style.display = 'none';
                grupoConfirmar.style.display = 'none';
                // Quita 'required' para que el navegador no bloquee el envío por campos ocultos
                inputNombre.removeAttribute('required');
                inputConfirmar.removeAttribute('required');
                btnSubmit.textContent = 'Iniciar Sesión';
                inputAccion.value = 'login';
            } else {
                tabRegistro.classList.add('activo');
                tabLogin.classList.remove('activo');
                grupoNombre.style.display = 'flex';
                grupoConfirmar.style.display = 'flex';
                // Restaura 'required' para los campos de registro
                inputNombre.setAttribute('required', 'required');
                inputConfirmar.setAttribute('required', 'required');
                btnSubmit.textContent = 'Registrarse';
                inputAccion.value = 'registro';
            }
        }
    </script>
</body>
</html>