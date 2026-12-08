<?php
// Inicia la sesión si aún no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluye la conexión PDO ($pdo) a la base de datos
require_once __DIR__ . '/conexion.php';

// Verifica que haya sesión iniciada y que el rol sea 1 (administrador)
if (!isset($_SESSION['usuario_id']) || (int)($_SESSION['id_rol'] ?? 2) !== 1) {
    header("Location: index.php");
    exit();
}

// Solo procesa la petición si llegó mediante formulario POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtiene y valida que el ID enviado sea un número entero
    $idObjetivo = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$idObjetivo) {
        $_SESSION['admin_error'] = "ID de usuario inválido.";
        header("Location: admin.php");
        exit();
    }

    // Evita que la administradora cambie o desactive su propia cuenta desde aquí
    if ($idObjetivo === (int) $_SESSION['usuario_id']) {
        $_SESSION['admin_error'] = "No puedes cambiar el estado de tu propia cuenta de administradora.";
        header("Location: admin.php");
        exit();
    }

    try {
        // Consulta el estado actual del usuario objetivo
        $stmt = $pdo->prepare("SELECT estado FROM usuarios WHERE ID = :id LIMIT 1");
        $stmt->execute([':id' => $idObjetivo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            $_SESSION['admin_error'] = "El usuario no existe.";
        } else {
            // Alterna el estado: si está en 1 (Activo) pasa a 0 (Inactivo), y viceversa
            $nuevoEstado = ((int) $usuario['estado'] === 1) ? 0 : 1;

            // Actualiza el estado en la base de datos usando consulta preparada
            $upd = $pdo->prepare("UPDATE usuarios SET estado = :estado WHERE ID = :id");
            $upd->execute([
                ':estado' => $nuevoEstado,
                ':id'     => $idObjetivo
            ]);

            // Guarda un mensaje de éxito en sesión para mostrarlo en admin.php
            $_SESSION['admin_exito'] = ($nuevoEstado === 1)
                ? "Usuario marcado como Activo."
                : "Usuario marcado como Inactivo.";
        }
    } catch (PDOException $e) {
        // Registra el error real en el log del servidor y muestra un mensaje seguro
        error_log($e->getMessage());
        $_SESSION['admin_error'] = "Error al actualizar el estado.";
    }
}

// Regresa siempre al panel de administración
header("Location: admin.php");
exit();