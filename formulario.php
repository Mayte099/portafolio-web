<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!-- Permite que la página se adapte correctamente al ancho de celulares y pantallas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Portafolio</title>
    <!-- Hoja de estilos general y librería de íconos -->
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
</head>
<body class="body-login">

    <!-- Capa decorativa con emojis flotantes de fondo -->
    <div class="fondo-animado">
        <div class="elemento e1">🐰</div>
        <div class="elemento zanahoria e2">🥕</div>
        <div class="elemento e3">🐇</div>
        <div class="elemento zanahoria e4">🥕</div>
        <div class="elemento e5">🐰</div>
    </div>

    <!-- Contenedor principal centrado de la vista de acceso -->
    <div class="login-contenedor-principal">
        <div class="auth-contenido-pagina">
            
            <!-- Enlace para regresar a la página principal -->
            <a href="index.php" class="auth-regresar">← Volver al inicio</a>

            <!-- Pestañas para alternar entre el formulario de registro y el de inicio de sesión -->
            <div class="auth-pestanas">
                <button class="pestana-btn activo" id="tabRegistro" onclick="cambiarFormulario('registro')">Registrarse</button>
                <button class="pestana-btn" id="tabLogin" onclick="cambiarFormulario('login')">Iniciar Sesión</button>
            </div>

            <!-- Formulario principal; al enviarse ejecuta realizarAccion(event) en JavaScript -->
            <form class="auth-form" id="formAcceso" onsubmit="realizarAccion(event)">
                
                <!-- Campo de nombre (solo visible en modo registro) -->
                <div class="form-grupo" id="grupoNombre">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" placeholder="Tu nombre...">
                </div>

                <!-- Campo de correo electrónico -->
                <div class="form-grupo">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="tucorreo@email.com" required>
                </div>

                <!-- Campo de contraseña -->
                <div class="form-grupo">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="••••••••" required>
                </div>

                <!-- Campo para confirmar contraseña (solo visible en modo registro) -->
                <div class="form-grupo" id="grupoConfirmar">
                    <label for="confirmar">Confirmar Password</label>
                    <input type="password" id="confirmar" placeholder="••••••••">
                </div>

                <!-- Botón que envía el formulario; su texto cambia según la pestaña activa -->
                <button type="submit" class="btn-enviar-auth" id="btnSubmit">Registrarse</button>
            </form>

        </div>
    </div>

    <script>
    // Guarda el modo activo ('registro' o 'login') para saber qué mensaje mostrar
    let modoActual = 'registro';

    // Cambia visualmente el formulario según la pestaña seleccionada
    function cambiarFormulario(tipo) {
        modoActual = tipo;

        // Obtiene las pestañas, los campos exclusivos de registro y el botón de envío
        const tabRegistro = document.getElementById('tabRegistro');
        const tabLogin = document.getElementById('tabLogin');
        const grupoNombre = document.getElementById('grupoNombre');
        const grupoConfirmar = document.getElementById('grupoConfirmar');
        const btnSubmit = document.getElementById('btnSubmit');

        if (tipo === 'login') {
            // Marca la pestaña de login como activa y oculta Nombre y Confirmar Password
            tabLogin.classList.add('activo');
            tabRegistro.classList.remove('activo');
            grupoNombre.style.display = 'none';
            grupoConfirmar.style.display = 'none';
            btnSubmit.textContent = 'Iniciar Sesión';
        } else {
            // Marca la pestaña de registro como activa y muestra Nombre y Confirmar Password
            tabRegistro.classList.add('activo');
            tabLogin.classList.remove('activo');
            grupoNombre.style.display = 'flex';
            grupoConfirmar.style.display = 'flex';
            btnSubmit.textContent = 'Registrarse';
        }
    }

    // Maneja el envío del formulario sin recargar antes de guardar en localStorage
    function realizarAccion(event) {
        // Evita el comportamiento por defecto del formulario
        event.preventDefault();
        
        // Guarda en localStorage que la sesión está iniciada dentro del navegador
        localStorage.setItem("sesionIniciada", "true");
        
        // Si se ingresó un nombre, también lo guarda en localStorage
        const nombreInput = document.getElementById('nombre').value;
        if (nombreInput) {
            localStorage.setItem("nombreUsuario", nombreInput);
        }

        // Muestra un mensaje según la acción y redirige a index.php
        alert(modoActual === 'registro' ? "¡Registro exitoso! Ya puedes descargar tus archivos 📥✨" : "¡Bienvenida de nuevo! ✨");
        window.location.href = "index.php";
    }
    </script>
</body>
</html>