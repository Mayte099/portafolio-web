<?php
session_start();
require_once __DIR__ . '/../conexion/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar_password'] ?? '';

    // Validar campos vacíos
    if (empty($nombre) || empty($email) || empty($password) || empty($confirmar)) {
        header("Location: ../views/registro.php?error=campos_vacios");
        exit();
    }

    // Validar que las contraseñas coincidan
    if ($password !== $confirmar) {
        header("Location: ../views/registro.php?error=no_coinciden");
        exit();
    }

    try {
        // Verificar si el correo ya existe (Sentencia preparada)
        $sqlCheck = "SELECT id FROM usuarios WHERE email = ?";
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->execute([$email]);
        
        if ($stmtCheck->rowCount() > 0) {
            header("Location: ../views/registro.php?error=correo_existente");
            exit();
        }

        // Cifrar contraseña con bcrypt
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Insertar nuevo usuario mediante sentencia preparada
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $email, $passwordHash]);

        // Autenticar automáticamente al registrarse e iniciar sesión
        session_regenerate_id(true);[cite: 5]
        $_SESSION['usuario_id'] = $pdo->lastInsertId();
        $_SESSION['nombre_usuario'] = $nombre;

        header("Location: ../index.php?registro=exito");
        exit();

    } catch (PDOException $e) {
        header("Location: ../views/registro.php?error=bd");
        exit();
    }
}