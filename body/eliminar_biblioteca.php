<?php
// Header
include_once('../header/header.php');

// Variable para controlar redirecciones y mensajes
$redireccion = null;
$mensaje = null;
$tipo_mensaje = null;

// Verificar login
if (empty($_SESSION['usuario'])) {    
    // Redirigir si el usuario no está autenticado
    $redireccion = "error.php?mensaje=" . urlencode("Usted No posee permisos para entrar a esta página.") . "&tipoError=" . "UsuarioSinPermiso" . "&area=" . "Biblioteca";
}

// Solo continuamos si el usuario está autenticado y no hay redirección pendiente
if (!$redireccion) {
    // Verificar si se recibió un ID
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        $redireccion = "biblioteca.php?cedula=" . $_SESSION['cedula'] . "&error=" . urlencode("No se especificó un registro de biblioteca para eliminar");
    } else {
        // Conexión a la base de datos
        require_once("../config/conexionMySql.php");
        $MySql = new Conectar();
        
        $id = $_GET['id'];
        
        // Verificar si el registro de biblioteca existe
        $consulta = "SELECT * FROM biblioteca WHERE id = '$id'";
        $resultado = $MySql->select($consulta);
        
        if (mysqli_num_rows($resultado) == 0) {
            $redireccion = "biblioteca.php?cedula=" . $_SESSION['cedula'] . "&error=" . urlencode("El registro de biblioteca no existe");
        } else {
            $registro = mysqli_fetch_assoc($resultado);
            
            // Verificar si se confirmó la eliminación
            if (isset($_POST['confirmar']) && $_POST['confirmar'] == 'si') {
                // Opción 1: Eliminación física del registro
                $consulta = "DELETE FROM biblioteca WHERE id = '$id'";
                
                // Opción 2: Eliminación lógica (cambiar estatus a inactivo)
                // $consulta = "UPDATE biblioteca SET estatus = 0 WHERE id = '$id'";
                
                $resultado = $MySql->select($consulta);
                
                if ($resultado) {
                    $redireccion = "biblioteca.php?cedula=" . $_SESSION['cedula'] . "&mensaje=" . urlencode("Registro de biblioteca eliminado correctamente");
                } else {
                    $mensaje = "Error al eliminar el registro de la base de datos";
                    $tipo_mensaje = "danger";
                }
            }
        }
    }
}
?>

<?php if ($redireccion): ?>
<!-- Script para redirección -->
<script>
    window.location.href = "<?php echo $redireccion; ?>";
</script>
<?php else: ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Eliminar Registro de Biblioteca</h4>
                </div>
                <div class="card-body">
                    <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="alert alert-warning">
                        <p><strong>¡Atención!</strong> Está a punto de eliminar el siguiente registro de biblioteca:</p>
                        <h5><?php echo $registro['biblioteca']; ?></h5>
                        <p>Zona: <?php echo $registro['zona']; ?><br>
                        Sala a Inventariar: <?php echo $registro['sala_inventariar']; ?></p>
                        <p>Esta acción no se puede deshacer. ¿Está seguro que desea continuar?</p>
                    </div>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="confirmar" value="si">
                        
                        <div class="mb-3 text-end">
                            <a href="biblioteca.php?cedula=<?php echo $_SESSION['cedula']; ?>" class="btn btn-secondary" style="margin-right: 10px;">Cancelar</a>
                            <button type="submit" class="btn btn-danger">Eliminar Registro</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<?php
  // Footer
  include_once('../footer/footer.php');
?>
