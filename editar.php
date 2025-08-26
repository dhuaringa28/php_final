<?php
$host = 'localhost';
$dbname = 'gestion_usuarios';
$username = 'root';
$password = '';

// Conecto con la base de datos
try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// actualizar el usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    
    if (!empty($nombre) && !empty($correo) && !empty($id)) {
        try {
            $statement = $conexion->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
            $statement->execute([$nombre, $correo, $id]);
            header("Location: gestion_usuarios.php");
            exit;
        } catch (PDOException $e) {
            die("Error al actualizar: " . $e->getMessage());
        }
    }
}

// para editar el usuario
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $statement = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
    $statement->execute([$id]);
    $usuario = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        header("Location: gestion_usuarios.php");
        exit;
    }
} else {
    header("Location: gestion_usuarios.php");
    exit;
}

require "editar.view.php";
?>