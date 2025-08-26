<?php
$host = 'localhost';
$dbname = 'gestion_usuarios';
$username = 'root';
$password = '';

// Conecto con la base de datos gestion_usuarios
try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// aqui agrego un nuevo usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    if (!empty($nombre) && !empty($correo)) {
        $statement = $conexion->prepare("INSERT INTO usuarios (nombre, correo) VALUES (?, ?)");
        $statement->execute([$nombre, $correo]);
        header("Location: gestion_usuarios.php");
        exit;
    }
}

// aqui elimino el usuario
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $statement = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    $statement->execute([$id]);
    header("Location: gestion_usuarios.php");
    exit;
}

// para la lista de todos los usuarios
$statement = $conexion->query("SELECT * FROM usuarios");
$usuarios = $statement->fetchAll(PDO::FETCH_ASSOC);

require "gestion_usuarios.view.php";
?>