<?php
session_start();

// Verificar permisos
if (empty($_SESSION['usuario'])) { 	
    header("location:error.php?mensaje=" . "Usted No posee permisos para entrar a esta página." . "&tipoError=" . "UsuarioSinPermiso" . "&area=" . "Libros");
    exit();
}

// Verificar si se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location:libros.php?error=No se especificó un libro para desactivar");
    exit();
}

// Conexión a la base de datos
require("../config/conexionMySql.php");
$MySql = new Conectar();

$id = $_GET['id'];

// Actualizar el estado del libro (toggle entre 0 y 1)
$consulta = "UPDATE libros SET estatus = !estatus WHERE id = '$id'";
$resultado = $MySql->select($consulta);
$cedula = $_SESSION['cedula'];
$pagina = $_SESSION['pagina'];

if ($resultado) {
    header("location:libros.php?cedula=$cedula&pagina=$pagina&mensaje=El libro ha sido actualizado correctamente");
} else {
    header("location:libros.php?cedula=$cedula&pagina=$pagina&error=Error al actualizar el estado del libro");
}
?>