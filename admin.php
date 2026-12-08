<?php
// Inicia la sesión solo si aún no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Evita que el navegador guarde en caché páginas protegidas o datos sensibles
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Carga la conexión PDO ($pdo) desde la raíz del proyecto
require_once __DIR__ . '/conexion.php';

// Control de acceso: si no hay sesión o el rol no es 1 (admin), regresa a index.php
if (!isset($_SESSION['usuario_id']) || (int)($_SESSION['id_rol'] ?? 2) !== 1) {
    header("Location: index.php");
    exit();
}

// Recupera mensajes flash (de una petición anterior) y los limpia para no repetirlos
$mensajeExito = $_SESSION['admin_exito'] ?? '';
$mensajeError = $_SESSION['admin_error'] ?? '';
unset($_SESSION['admin_exito'], $_SESSION['admin_error']);

// Página actual para conservarla en redirecciones si es necesario
$paginaActual = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT) ?: 1;
if ($paginaActual < 1) {
    $paginaActual = 1;
}
$urlPagina = "admin.php?pagina=" . $paginaActual;

// ==========================================
// 0. AGREGAR NUEVO USUARIO (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $nombreNuevo = trim($_POST['nombre'] ?? '');
    $emailNuevo  = trim($_POST['email'] ?? '');
    $passNueva   = $_POST['password'] ?? '';
    $rolNuevo    = filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT);

    // Valida campos obligatorios, formato de correo, longitud de contraseña y rol válido (1 o 2)
    if (empty($nombreNuevo) || empty($emailNuevo) || empty($passNueva)) {
        $_SESSION['admin_error'] = "Completa nombre, correo y contraseña para agregar un usuario.";
    } elseif (!filter_var($emailNuevo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['admin_error'] = "El correo electrónico no es válido.";
    } elseif (strlen($passNueva) < 8) {
        $_SESSION['admin_error'] = "La contraseña debe tener al menos 8 caracteres.";
    } elseif (!in_array($rolNuevo, [1, 2], true)) {
        $_SESSION['admin_error'] = "Selecciona un rol válido (Admin o Usuario normal).";
    } else {
        try {
            // Verifica que el correo no esté ya registrado en la tabla usuarios
            $stmtExiste = $pdo->prepare("SELECT ID FROM usuarios WHERE email = :email LIMIT 1");
            $stmtExiste->execute([':email' => $emailNuevo]);

            if ($stmtExiste->fetch()) {
                $_SESSION['admin_error'] = "Ese correo ya está registrado.";
            } else {
                // Cifra la contraseña con bcrypt y guarda el nuevo usuario con estado 1 (Activo)
                $hashPass = password_hash($passNueva, PASSWORD_BCRYPT);
                $ins = $pdo->prepare("
                    INSERT INTO usuarios (Nombre, email, password, cpassword, id_rol, estado)
                    VALUES (:nombre, :email, :pass, :cpass, :id_rol, 1)
                ");
                $ins->execute([
                    ':nombre' => $nombreNuevo,
                    ':email'  => $emailNuevo,
                    ':pass'   => $hashPass,
                    ':cpass'  => $hashPass,
                    ':id_rol' => $rolNuevo
                ]);

                $_SESSION['admin_exito'] = "Usuario agregado correctamente.";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['admin_error'] = "Error al agregar el usuario.";
        }
    }

    header("Location: " . $urlPagina);
    exit();
}

// ==========================================
// 1. ELIMINAR USUARIO (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $idEliminar = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$idEliminar) {
        $_SESSION['admin_error'] = "ID de usuario no válido.";
    } elseif ($idEliminar === (int) $_SESSION['usuario_id']) {
        // Evita borrar tu propia cuenta mientras estás conectado
        $_SESSION['admin_error'] = "No puedes eliminar tu propia cuenta.";
    } else {
        try {
            $del = $pdo->prepare("DELETE FROM usuarios WHERE ID = :id");
            $del->execute([':id' => $idEliminar]);
            $_SESSION['admin_exito'] = "Usuario eliminado correctamente.";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['admin_error'] = "No se pudo eliminar el usuario.";
        }
    }

    header("Location: " . $urlPagina);
    exit();
}

// ==========================================
// 2. EDITAR USUARIO Y CONTRASEÑA OPCIONAL (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'editar') {
    $idEditar   = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nombreEdit = trim($_POST['nombre'] ?? '');
    $emailEdit  = trim($_POST['email'] ?? '');
    $rolEdit    = filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT);
    $nuevaPass  = $_POST['nueva_password'] ?? '';

    if (!$idEditar || empty($nombreEdit) || empty($emailEdit) || !in_array($rolEdit, [1, 2], true)) {
        $_SESSION['admin_error'] = "Completa nombre, correo y rol válido para editar.";
    } elseif (!filter_var($emailEdit, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['admin_error'] = "El correo electrónico no es válido.";
    } elseif (!empty($nuevaPass) && strlen($nuevaPass) < 8) {
        // Solo valida longitud si se escribió una contraseña nueva
        $_SESSION['admin_error'] = "La nueva contraseña debe tener al menos 8 caracteres.";
    } else {
        try {
            if (!empty($nuevaPass)) {
                // Si se escribió contraseña nueva, se cifra con bcrypt y se actualiza
                $hashNueva = password_hash($nuevaPass, PASSWORD_BCRYPT);
                $upd = $pdo->prepare("
                    UPDATE usuarios
                    SET Nombre = :nombre, email = :email, id_rol = :id_rol, password = :pass, cpassword = :cpass
                    WHERE ID = :id
                ");
                $upd->execute([
                    ':nombre' => $nombreEdit,
                    ':email'  => $emailEdit,
                    ':id_rol' => $rolEdit,
                    ':pass'   => $hashNueva,
                    ':cpass'  => $hashNueva,
                    ':id'     => $idEditar
                ]);
            } else {
                // Si se deja vacía, se conservan password y cpassword actuales
                $upd = $pdo->prepare("
                    UPDATE usuarios
                    SET Nombre = :nombre, email = :email, id_rol = :id_rol
                    WHERE ID = :id
                ");
                $upd->execute([
                    ':nombre' => $nombreEdit,
                    ':email'  => $emailEdit,
                    ':id_rol' => $rolEdit,
                    ':id'     => $idEditar
                ]);
            }

            // Si el admin editó su propio registro, sincroniza los datos en la sesión activa
            if ($idEditar === (int) $_SESSION['usuario_id']) {
                $_SESSION['nombre_usuario'] = $nombreEdit;
                $_SESSION['id_rol'] = $rolEdit;
            }

            $_SESSION['admin_exito'] = "Usuario actualizado correctamente.";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['admin_error'] = "Error al actualizar el usuario.";
        }
    }

    header("Location: " . $urlPagina);
    exit();
}

// ==========================================
// 3. PAGINACIÓN Y CONSULTAS (5 POR PÁGINA)
// ==========================================
$porPagina = 5;

// Cuenta el total de usuarios para saber cuántas páginas existen
$totalUsuarios = (int) $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$totalPaginas = max(1, (int) ceil($totalUsuarios / $porPagina));

// Ajusta la página si el usuario escribe un número mayor al total de páginas
if ($paginaActual > $totalPaginas) {
    $paginaActual = $totalPaginas;
    $urlPagina = "admin.php?pagina=" . $paginaActual;
}

// Calcula desde qué registro empezar según la página actual
$offset = ($paginaActual - 1) * $porPagina;

// Si viene ?editar=ID en la URL, carga los datos de ese usuario para el formulario
$usuarioEditar = null;
$idEditarGet = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
if ($idEditarGet) {
    $stmtEdit = $pdo->prepare("SELECT ID, Nombre, email, id_rol, estado FROM usuarios WHERE ID = :id LIMIT 1");
    $stmtEdit->execute([':id' => $idEditarGet]);
    $usuarioEditar = $stmtEdit->fetch(PDO::FETCH_ASSOC);
}

// Consulta únicamente los 5 usuarios correspondientes a la página actual (sin contraseña)
$stmt = $pdo->prepare("SELECT ID, Nombre, email, id_rol, estado FROM usuarios ORDER BY ID ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios - Portafolio</title>
    <!-- Hoja de estilos principal y librería de íconos -->
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <style>
        /* Fondo degradado pastel para la vista de administración */
        body.admin-pastel-page {
            min-height: 100vh;
            padding: 36px 16px 50px;
            background: linear-gradient(135deg, #fff5f8 0%, #fde8f1 55%, #fff0f6 100%);
            position: relative;
        }

        /* Tarjeta principal blanca con borde rosa */
        .panel-card {
            position: relative;
            z-index: 2;
            max-width: 1020px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.94);
            border: 2px solid #f8bbd0;
            border-radius: 22px;
            padding: 32px 28px 26px;
            box-shadow: 0 14px 32px rgba(236, 64, 122, 0.12);
        }

        .panel-titulo {
            margin: 0 0 24px;
            text-align: center;
            font-size: 1.7rem;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #ad1457;
            text-transform: uppercase;
        }

        /* Mensajes de éxito y error */
        .alerta {
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 0.9rem;
            font-weight: 700;
            text-align: center;
        }

        .alerta-ok {
            background: #fce4ec;
            color: #880e4f;
            border: 1.5px solid #f48fb1;
        }

        .alerta-err {
            background: #ffe4e6;
            color: #9f1239;
            border: 1.5px solid #fda4af;
        }

        /* Cajas de formularios (agregar y editar) */
        .form-box {
            background: #fff7fa;
            border: 1.5px solid #f8bbd0;
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .form-box-titulo {
            margin: 0 0 12px;
            font-size: 0.95rem;
            font-weight: 800;
            color: #ad1457;
        }

        .form-fila {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1 1 170px;
        }

        .campo label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #ad1457;
        }

        .campo input,
        .campo select {
            padding: 8px 11px;
            border: 1.5px solid #f8bbd0;
            border-radius: 10px;
            font-size: 0.9rem;
            background: #ffffff;
            color: #3b232e;
        }

        /* Tabla responsiva y celdas separadas */
        .tabla-scroll {
            width: 100%;
            overflow-x: auto;
        }

        table.tabla-panel {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 10px;
            text-align: center;
        }

        table.tabla-panel thead th {
            background-color: #26292e;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 12px 10px;
            border-radius: 10px;
            white-space: nowrap;
        }

        table.tabla-panel tbody td {
            background-color: #ffffff;
            border: 1.5px solid #fce4ec;
            border-radius: 10px;
            padding: 9px 10px;
            font-size: 0.9rem;
            color: #2d1b24;
            vertical-align: middle;
            white-space: nowrap;
        }

        /* Estilos del switch deslizante para Activo / Inactivo */
        .switch-contenedor {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }

        .switch-toggle {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 24px;
        }

        .switch-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .switch-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #e1bee7;
            border: 1.5px solid #ce93d8;
            transition: 0.25s ease;
            border-radius: 999px;
        }

        /* Círculo blanco que se mueve dentro del switch */
        .switch-slider::before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 2.5px;
            background-color: #ffffff;
            transition: 0.25s ease;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        /* Cuando el checkbox está marcado (estado = 1 / Activo) */
        .switch-toggle input:checked + .switch-slider {
            background-color: #ec407a;
            border-color: #ec407a;
        }

        .switch-toggle input:checked + .switch-slider::before {
            transform: translateX(22px);
        }

        .switch-texto {
            font-size: 0.82rem;
            font-weight: 700;
            min-width: 54px;
            text-align: left;
        }

        .switch-texto.activo {
            color: #ad1457;
        }

        .switch-texto.inactivo {
            color: #6a1b9a;
        }

        /* Botones de acción */
        .btn-editar {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-editar:hover {
            background-color: #1d4ed8;
        }

        .btn-eliminar {
            display: inline-block;
            background-color: #dc3545;
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-eliminar:hover {
            background-color: #b91c1c;
        }

        .btn-guardar {
            background-color: #ec407a;
            color: #ffffff;
            border: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-guardar:hover {
            background-color: #d81b60;
        }

        .btn-cancelar {
            background-color: #fce4ec;
            color: #ad1457;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.88rem;
        }

        /* Controles de paginación */
        .paginacion-box {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
        }

        .paginacion-info {
            font-size: 0.86rem;
            font-weight: 700;
            color: #7b4b60;
        }

        .paginacion-botones {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .btn-pag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border-radius: 10px;
            background-color: #ffffff;
            color: #ad1457;
            border: 1.5px solid #f8bbd0;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 700;
            transition: all 0.15s ease;
        }

        .btn-pag:hover {
            background-color: #fce4ec;
        }

        .btn-pag.activa {
            background: linear-gradient(135deg, #f06292 0%, #ec407a 100%);
            color: #ffffff;
            border-color: #ec407a;
        }

        .btn-pag.deshabilitada {
            opacity: 0.45;
            pointer-events: none;
        }

        /* Pie de la tarjeta con botones de volver y cerrar sesión */
        .pie-panel {
            margin-top: 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
        }

        .btn-volver-pastel {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 999px;
            background-color: #fce4ec;
            color: #ad1457;
            border: 1.5px solid #f48fb1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-volver-pastel:hover {
            background-color: #f8bbd0;
            transform: translateY(-1px);
        }

        .btn-cerrar-pastel {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f06292 0%, #ec407a 100%);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(236, 64, 122, 0.28);
            transition: all 0.2s ease;
        }

        .btn-cerrar-pastel:hover {
            background: linear-gradient(135deg, #ec407a 0%, #c2185b 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(236, 64, 122, 0.36);
        }
    </style>
</head>
<body class="admin-pastel-page">

    <!-- Fondo decorativo flotante -->
    <div class="fondo-animado">
        <div class="elemento e1">🐰</div>
        <div class="elemento zanahoria e2">🥕</div>
        <div class="elemento e3">🐇</div>
        <div class="elemento zanahoria e4">🥕</div>
        <div class="elemento e5">🐰</div>
    </div>

    <div class="panel-card">
        <h1 class="panel-titulo">LISTA DE USUARIOS</h1>

        <!-- Muestra mensajes de retroalimentación si existen -->
        <?php if (!empty($mensajeExito)): ?>
            <div class="alerta alerta-ok"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if (!empty($mensajeError)): ?>
            <div class="alerta alerta-err"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <!-- Formulario para agregar un nuevo usuario y elegir su rol -->
        <div class="form-box">
            <h2 class="form-box-titulo">Agregar nuevo usuario</h2>
            <form method="POST" action="<?= htmlspecialchars($urlPagina, ENT_QUOTES, 'UTF-8'); ?>" class="form-fila">
                <input type="hidden" name="accion" value="crear">

                <div class="campo">
                    <label for="nuevo_nombre">Nombre</label>
                    <input type="text" id="nuevo_nombre" name="nombre" placeholder="Nombre del usuario" required>
                </div>

                <div class="campo">
                    <label for="nuevo_email">Usuario (Email)</label>
                    <input type="email" id="nuevo_email" name="email" placeholder="correo@ejemplo.com" required>
                </div>

                <div class="campo">
                    <label for="nuevo_password">Contraseña</label>
                    <input type="password" id="nuevo_password" name="password" placeholder="Mínimo 8 caracteres" required>
                </div>

                <div class="campo">
                    <label for="nuevo_rol">Rol</label>
                    <select id="nuevo_rol" name="id_rol" required>
                        <option value="2" selected>Usuario normal (2)</option>
                        <option value="1">Admin (1)</option>
                    </select>
                </div>

                <button type="submit" class="btn-guardar">+ Agregar</button>
            </form>
        </div>

        <!-- Formulario visible solo cuando se selecciona un usuario con ?editar=ID -->
        <?php if ($usuarioEditar): ?>
            <div class="form-box">
                <h2 class="form-box-titulo">Editar usuario #<?= (int) $usuarioEditar['ID']; ?></h2>
                <form method="POST" action="<?= htmlspecialchars($urlPagina, ENT_QUOTES, 'UTF-8'); ?>" class="form-fila">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" value="<?= (int) $usuarioEditar['ID']; ?>">

                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($usuarioEditar['Nombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="campo">
                        <label>Usuario (Email)</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($usuarioEditar['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="campo">
                        <label>Nueva contraseña (opcional)</label>
                        <input type="password" name="nueva_password" placeholder="Dejar vacío para no cambiar">
                    </div>

                    <div class="campo">
                        <label>id_rol</label>
                        <select name="id_rol" required>
                            <option value="1" <?= ((int)$usuarioEditar['id_rol'] === 1) ? 'selected' : ''; ?>>1 (admin)</option>
                            <option value="2" <?= ((int)$usuarioEditar['id_rol'] === 2) ? 'selected' : ''; ?>>2 (usuario)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-guardar">Guardar</button>
                    <a href="<?= htmlspecialchars($urlPagina, ENT_QUOTES, 'UTF-8'); ?>" class="btn-cancelar">Cancelar</a>
                </form>
            </div>
        <?php endif; ?>

        <!-- Tabla de usuarios (máximo 5 por página) -->
        <div class="tabla-scroll">
            <table class="tabla-panel">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>id_rol</th>
                        <th>Estado</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="7">No hay usuarios registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $u): ?>
                            <?php $esActivo = ((int) $u['estado'] === 1); ?>
                            <tr>
                                <td><?= (int) $u['ID']; ?></td>
                                <td><?= htmlspecialchars($u['Nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= (int) $u['id_rol']; ?></td>
                                <td>
                                    <!-- Al mover el switch, envía el ID por POST a cambiar_estado.php -->
                                    <form method="POST" action="cambiar_estado.php" class="switch-contenedor" style="margin:0;">
                                        <input type="hidden" name="id" value="<?= (int) $u['ID']; ?>">
                                        <label class="switch-toggle" title="Cambiar estado">
                                            <input
                                                type="checkbox"
                                                <?= $esActivo ? 'checked' : ''; ?>
                                                onchange="this.form.submit()"
                                            >
                                            <span class="switch-slider"></span>
                                        </label>
                                        <span class="switch-texto <?= $esActivo ? 'activo' : 'inactivo'; ?>">
                                            <?= $esActivo ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </form>
                                </td>
                                <td>
                                    <a href="admin.php?pagina=<?= $paginaActual; ?>&editar=<?= (int) $u['ID']; ?>" class="btn-editar">Editar</a>
                                </td>
                                <td>
                                    <!-- Pide confirmación antes de enviar el borrado -->
                                    <form method="POST" action="<?= htmlspecialchars($urlPagina, ENT_QUOTES, 'UTF-8'); ?>" style="margin:0;" onsubmit="return confirm('¿Eliminar este usuario?');">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= (int) $u['ID']; ?>">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Controles de paginación -->
        <div class="paginacion-box">
            <div class="paginacion-info">
                Página <?= $paginaActual; ?> de <?= $totalPaginas; ?> (<?= $totalUsuarios; ?> usuarios)
            </div>

            <div class="paginacion-botones">
                <a
                    href="admin.php?pagina=<?= max(1, $paginaActual - 1); ?>"
                    class="btn-pag <?= ($paginaActual <= 1) ? 'deshabilitada' : ''; ?>"
                >
                    ← Anterior
                </a>

                <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
                    <a
                        href="admin.php?pagina=<?= $p; ?>"
                        class="btn-pag <?= ($p === $paginaActual) ? 'activa' : ''; ?>"
                    >
                        <?= $p; ?>
                    </a>
                <?php endfor; ?>

                <a
                    href="admin.php?pagina=<?= min($totalPaginas, $paginaActual + 1); ?>"
                    class="btn-pag <?= ($paginaActual >= $totalPaginas) ? 'deshabilitada' : ''; ?>"
                >
                    Siguiente →
                </a>
            </div>
        </div>

        <!-- Enlaces inferiores -->
        <div class="pie-panel">
            <a href="index.php" class="btn-volver-pastel">
                <iconify-icon icon="lucide:arrow-left"></iconify-icon> Volver al portafolio
            </a>
            <a href="destruirsesion.php" class="btn-cerrar-pastel">
                <iconify-icon icon="lucide:log-out"></iconify-icon> Cerrar sesión
            </a>
        </div>
    </div>
</body>
</html>