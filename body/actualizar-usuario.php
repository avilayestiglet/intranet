<?php
session_start();
include_once('../config/conexionMySql.php');

if (!isset($_SESSION['usuario'])) {
    http_response_code(403);
    exit('No autorizado');
}

if (isset($_POST['usuario'], $_POST['clave'], $_POST['cedula'])) {
    $usuarioNuevo = $_POST['usuario'];
    $claveNueva = $_POST['clave'];
    $cedula = $_POST['cedula'];

    $classconec = new Conectar();

    // Actualizar usuario y clave
    $sql = "UPDATE usuario SET usuario = '".addslashes($usuarioNuevo)."', clave = '".addslashes($claveNueva)."' WHERE cedula = '".addslashes($cedula)."'";
    error_log("SQL: $sql");

    if ($classconec->modificar($sql)) {
        // Si el usuario modificado es el de la sesión, actualiza la sesión
        if (isset($_SESSION['cedula']) && $_SESSION['cedula'] == $cedula) {
            $_SESSION['usuario'] = $usuarioNuevo;
        }
        echo 'OK';
    } else {
        error_log("Error MySQL: " . $classconec->error);
        http_response_code(500);
        echo 'Error al actualizar: ' . $classconec->error;
    }

    // Obtener datos actualizados del usuario
    $sqlSelect = "SELECT * FROM usuario WHERE cedula = '".addslashes($cedula)."'";
    $result = $classconec->select($sqlSelect);  // Cambié consulta() por select()

    if ($result) {
        $usuarioData = $result->fetch_assoc();
        // Aquí puedes procesar $usuarioData si es necesario
    } else {
        error_log("Error MySQL: " . $classconec->error);
    }

} else {
    http_response_code(400);
    echo 'Datos incompletos';
}
?>
