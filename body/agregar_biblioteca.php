<?php 
// Header
include_once('../header/header.php');

// Variable para controlar redirecciones y mensajes
$redireccion = null;
$mensaje_exito = null;
$error_db = null;

if (empty($_SESSION['usuario'])) {
    // En lugar de header(), usamos JavaScript para redirigir
    $redireccion = "error.php?mensaje=" . urlencode("Usted No posee permisos para entrar a esta página.") . "&tipoError=" . "UsuarioSinPermiso" . "&area=" . "Biblioteca";
}

// Solo continuamos si el usuario está autenticado y no hay redirección pendiente
if (!$redireccion) {
    // Verificar si el formulario fue enviado
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Conexión a la base de datos
        require_once("../config/conexionMySql.php");
        $MySql = new Conectar();
        
        // Establecer el conjunto de caracteres a UTF-8
        $MySql->select("SET NAMES 'utf8'");

        // Recibir y validar datos del formulario
        $fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';
        $biblioteca = isset($_POST['biblioteca']) ? trim($_POST['biblioteca']) : '';
        $zona = isset($_POST['zona']) ? trim($_POST['zona']) : '';
        $jefe_biblioteca = isset($_POST['jefe_biblioteca']) ? trim($_POST['jefe_biblioteca']) : '';
        $cargo = isset($_POST['cargo']) ? trim($_POST['cargo']) : '';
        $correo_electronico_jefe = isset($_POST['correo_electronico_jefe']) ? trim($_POST['correo_electronico_jefe']) : '';
        $coordinador_subred = isset($_POST['coordinador_subred']) ? trim($_POST['coordinador_subred']) : '';
        $correo_electronico_coordinador = isset($_POST['correo_electronico_coordinador']) ? trim($_POST['correo_electronico_coordinador']) : '';
        $subred = isset($_POST['subred']) ? trim($_POST['subred']) : '';

        // Validación básica
        $errores = [];

        if (empty($fecha)) {
            $errores[] = "La fecha es obligatoria";
        }

        if (empty($biblioteca)) {
            $errores[] = "La biblioteca es obligatoria";
        }

        if (empty($zona)) {
            $errores[] = "La zona es obligatoria";
        }

        if (empty($jefe_biblioteca)) {
            $errores[] = "El jefe de biblioteca es obligatorio";
        }

        if (empty($cargo)) {
            $errores[] = "El cargo del jefe de biblioteca es obligatorio";
        }

        if (empty($correo_electronico_jefe)) {
            $errores[] = "El correo electrónico del jefe es obligatorio";
        }

        if (empty($coordinador_subred)) {
            $errores[] = "El coordinador de la subred es obligatorio";
        }

        if (empty($correo_electronico_coordinador)) {
            $errores[] = "El correo electrónico del coordinador es obligatorio";
        }

        if (empty($subred)) {
            $errores[] = "La subred es obligatoria";
        }

        // Si no hay errores, guardar en la base de datos
        if (empty($errores)) {
            // Preparar consulta SQL - escapar datos para prevenir inyección SQL
            $fecha = str_replace("'", "\'", $fecha);
            $biblioteca = str_replace("'", "\'", $biblioteca);
            $zona = str_replace("'", "\'", $zona);
            $jefe_biblioteca = str_replace("'", "\'", $jefe_biblioteca);
            $cargo = str_replace("'", "\'", $cargo);
            $correo_electronico_jefe = str_replace("'", "\'", $correo_electronico_jefe);
            $coordinador_subred = str_replace("'", "\'", $coordinador_subred);
            $correo_electronico_coordinador = str_replace("'", "\'", $correo_electronico_coordinador);
            $subred = str_replace("'", "\'", $subred);

            $consulta = "INSERT INTO biblioteca (fecha, biblioteca, zona, jefe_biblioteca, cargo, correo_electronico_jefe, coordinador_subred, correo_electronico_coordinador, subred)
                        VALUES ('$fecha', '$biblioteca', '$zona', '$jefe_biblioteca', '$cargo', '$correo_electronico_jefe', '$coordinador_subred', '$correo_electronico_coordinador', '$subred')";

            $resultado = $MySql->select($consulta);

            if ($resultado) {
                // En lugar de header(), configuramos una redirección JavaScript
                $redireccion = "biblioteca.php?cedula=" . $_SESSION['cedula'] . "&mensaje=" . urlencode("Biblioteca agregada correctamente");
            } else {
                $error_db = "Error al guardar la biblioteca en la base de datos";
            }
        }
    }
}

// Si hay redirección pendiente, usar JavaScript
if ($redireccion) {
    echo "<script type='text/javascript'>window.location.href = '$redireccion';</script>";
}
?>

<?php if ($redireccion): ?>
<!-- Script para redirección -->
<script>
    window.location.href = "<?php echo $redireccion; ?>";
</script>
<?php else: ?>

<div class="container my-4">
    <h2 class="mb-3" style="background-color:#3B3B3B; color:white; padding: 8px 15px; border-radius:4px;">Agregar Registro de Biblioteca</h2>

    <?php if (isset($mensaje_error_acceso)): ?>
        <div class="alert alert-danger">
            <?php echo $mensaje_error_acceso; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($errores) && !empty($errores)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (isset($error_db)): ?>
        <div class="alert alert-danger">
            <?php echo $error_db; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="fecha" class="form-label">Fecha *</label>
                <input type="date" class="form-control" id="fecha" name="fecha"
                    value="<?php echo isset($_POST['fecha']) ? $_POST['fecha'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="biblioteca" class="form-label">Nombre de la Biblioteca *</label>
                <input type="text" class="form-control" id="biblioteca" name="biblioteca"
                    value="<?php echo isset($_POST['biblioteca']) ? $_POST['biblioteca'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="zona" class="form-label">Zona *</label>
                <input type="text" class="form-control" id="zona" name="zona"
                    value="<?php echo isset($_POST['zona']) ? $_POST['zona'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="jefe_biblioteca" class="form-label">Jefe de la Biblioteca *</label>
                <input type="text" class="form-control" id="jefe_biblioteca" name="jefe_biblioteca"
                    value="<?php echo isset($_POST['jefe_biblioteca']) ? $_POST['jefe_biblioteca'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="cargo" class="form-label">Cargo *</label>
                <input type="text" class="form-control" id="cargo" name="cargo"
                    value="<?php echo isset($_POST['cargo']) ? $_POST['cargo'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="correo_electronico_jefe" class="form-label">Correo del Jefe *</label>
                <input type="email" class="form-control" id="correo_electronico_jefe" name="correo_electronico_jefe"
                    value="<?php echo isset($_POST['correo_electronico_jefe']) ? $_POST['correo_electronico_jefe'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="coordinador_subred" class="form-label">Coordinador de Subred *</label>
                <input type="text" class="form-control" id="coordinador_subred" name="coordinador_subred"
                    value="<?php echo isset($_POST['coordinador_subred']) ? $_POST['coordinador_subred'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="correo_electronico_coordinador" class="form-label">Correo del Coordinador *</label>
                <input type="email" class="form-control" id="correo_electronico_coordinador" name="correo_electronico_coordinador"
                    value="<?php echo isset($_POST['correo_electronico_coordinador']) ? $_POST['correo_electronico_coordinador'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="subred" class="form-label">Subred *</label>
                <input type="text" class="form-control" id="subred" name="subred"
                    value="<?php echo isset($_POST['subred']) ? $_POST['subred'] : ''; ?>" required>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2" style="min-width: 260px; position: relative; top: 28px; margin-top: 1.5rem;">
            <a href="biblioteca.php?cedula=<?php echo $_SESSION['cedula']; ?>"
               class="btn btn-warning" style="min-width: 260px;">
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary" style="min-width: 260px;">
                Guardar Registro
            </button>
        </div>
    </form>
</div>

<?php endif; ?>

<?php
  // Footer
  include_once('../footer/footer.php');
?>