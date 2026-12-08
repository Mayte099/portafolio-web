<?php


$host = "localhost";
$db= "registrousuario";
$user = "root";
$pass ="";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

}catch (PDOException $e){
    error_log($e->getMessage());
    exit("error de conexion con el servidor.");
}

// if(basename($_SERVER["SCRIPT_FILENAME"])=== basename(__FILE__)){
//     echo "<h2>bienvenido al servidor</h2>";
//     echo "<p>conexion a la base de datos<b>" . htmlspecialchars($db) . "</b> establecida correctamente.</p>";
// }