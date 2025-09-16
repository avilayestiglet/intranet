<?php
// Iniciar la sesión antes de cualquier salida
include_once('../header/header.php');

// Verificar login
if (empty($_SESSION['usuario'])) { 
    header("location:error.php?mensaje=Usted No posee permisos para entrar a esta página.&tipoError=UsuarioSinPermiso&area=Bibliotecas");
    exit();
}

// Verificar si se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location:biblioteca.php?cedula=" . $_SESSION['cedula'] . "&error=No se especificó una biblioteca para editar");
    exit();
}

// Conexión a la base de datos
require("../config/conexionMySql.php");
$MySql = new Conectar();

// Establecer el conjunto de caracteres a UTF-8
$MySql->select("SET NAMES 'utf8'");

$id = $_GET['id'];

// Función para obtener datos de la biblioteca
function obtenerBiblioteca($id, $MySql) {
    $consulta = "SELECT * FROM biblioteca WHERE id = '$id'";
    return $MySql->select($consulta);
}

$biblioteca = obtenerBiblioteca($id, $MySql);

// Verificar que la biblioteca existe
if (mysqli_num_rows($biblioteca) == 0) {
    header("location:biblioteca.php?cedula=" . $_SESSION['cedula'] . "&error=La biblioteca no existe");
    exit();
}

$biblioteca = mysqli_fetch_assoc($biblioteca);
$mensaje_exito = null;
$error_db = null;

// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y limpiar los campos
    $fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : $biblioteca['fecha'];
    $nombre = isset($_POST['biblioteca']) ? trim($_POST['biblioteca']) : $biblioteca['biblioteca'];
    $zona = isset($_POST['zona']) ? trim($_POST['zona']) : $biblioteca['zona'];
    $sala = isset($_POST['sala_inventariar']) ? trim($_POST['sala_inventariar']) : $biblioteca['sala_inventariar'];
    $jefe = isset($_POST['jefe_biblioteca']) ? trim($_POST['jefe_biblioteca']) : $biblioteca['jefe_biblioteca'];
    $cargo = isset($_POST['cargo']) ? trim($_POST['cargo']) : $biblioteca['cargo'];
    $correo_jefe = isset($_POST['correo_electronico_jefe']) ? trim($_POST['correo_electronico_jefe']) : $biblioteca['correo_electronico_jefe'];
    $coordinador = isset($_POST['coordinador_subred']) ? trim($_POST['coordinador_subred']) : $biblioteca['coordinador_subred'];
    $correo_coord = isset($_POST['correo_electronico_coordinador']) ? trim($_POST['correo_electronico_coordinador']) : $biblioteca['correo_electronico_coordinador'];
    $subred = isset($_POST['subred']) ? trim($_POST['subred']) : $biblioteca['subred'];

    // Validaciones
    $errores = [];
    if (empty($fecha)) $errores[] = "La fecha es obligatoria.";
    if (empty($nombre)) $errores[] = "El nombre de la biblioteca es obligatorio.";
    if (empty($zona)) $errores[] = "La zona es obligatoria.";
    if (empty($jefe)) $errores[] = "El nombre del jefe es obligatorio.";
    if (!filter_var($correo_jefe, FILTER_VALIDATE_EMAIL)) $errores[] = "Correo del jefe no es válido.";
    if (!filter_var($correo_coord, FILTER_VALIDATE_EMAIL)) $errores[] = "Correo del coordinador no es válido.";

    if (empty($errores)) {
        // Escapar datos
        foreach (['nombre', 'zona', 'sala', 'jefe', 'cargo', 'correo_jefe', 'coordinador', 'correo_coord', 'subred'] as $campo) {
            $$campo = str_replace("'", "\'", $$campo);
        }

        // Actualizar
        $consulta = "UPDATE biblioteca SET 
                        fecha = '$fecha',
                        biblioteca = '$nombre',
                        zona = '$zona',
                        sala_inventariar = '$sala',
                        jefe_biblioteca = '$jefe',
                        cargo = '$cargo',
                        correo_electronico_jefe = '$correo_jefe',
                        coordinador_subred = '$coordinador',
                        correo_electronico_coordinador = '$correo_coord',
                        subred = '$subred'
                     WHERE id = '$id'";

        $resultado = $MySql->select($consulta);

        if ($resultado) {
            $mensaje_exito = "Datos de la biblioteca actualizados correctamente.";
            $biblioteca = obtenerBiblioteca($id, $MySql);
            $biblioteca = mysqli_fetch_assoc($biblioteca);
        } else {
            $error_db = "Error al actualizar los datos de la biblioteca.";
        }
    }
}
?>

<div class="container my-4">
    <h2 class="mb-3" style="background-color:#3B3B3B; color:white; padding: 8px 15px; border-radius:4px;">Editar Biblioteca</h2>

    <?php if (isset($mensaje_exito)): ?>
        <div class="alert alert-success">
            <?php echo $mensaje_exito; ?>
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
                       value="<?php echo isset($_POST['fecha']) ? $_POST['fecha'] : $biblioteca['fecha']; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="biblioteca" class="form-label">Nombre de Biblioteca *</label>
                <input type="text" class="form-control" id="biblioteca" name="biblioteca" 
                       value="<?php echo isset($_POST['biblioteca']) ? $_POST['biblioteca'] : $biblioteca['biblioteca']; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="zona" class="form-label">Zona *</label>
                <input type="text" class="form-control" id="zona" name="zona" 
                       value="<?php echo isset($_POST['zona']) ? $_POST['zona'] : $biblioteca['zona']; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="jefe_biblioteca" class="form-label">Jefe de Biblioteca *</label>
                <input type="text" class="form-control" id="jefe_biblioteca" name="jefe_biblioteca" 
                       value="<?php echo isset($_POST['jefe_biblioteca']) ? $_POST['jefe_biblioteca'] : $biblioteca['jefe_biblioteca']; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="cargo" class="form-label">Cargo</label>
                <input type="text" class="form-control" id="cargo" name="cargo" 
                       value="<?php echo isset($_POST['cargo']) ? $_POST['cargo'] : $biblioteca['cargo']; ?>">
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="correo_electronico_jefe" class="form-label">Correo del Jefe *</label>
                <input type="email" class="form-control" id="correo_electronico_jefe" name="correo_electronico_jefe" 
                       value="<?php echo isset($_POST['correo_electronico_jefe']) ? $_POST['correo_electronico_jefe'] : $biblioteca['correo_electronico_jefe']; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="coordinador_subred" class="form-label">Coordinador de Subred</label>
                <input type="text" class="form-control" id="coordinador_subred" name="coordinador_subred" 
                       value="<?php echo isset($_POST['coordinador_subred']) ? $_POST['coordinador_subred'] : $biblioteca['coordinador_subred']; ?>">
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="correo_electronico_coordinador" class="form-label">Correo del Coordinador</label>
                <input type="email" class="form-control" id="correo_electronico_coordinador" name="correo_electronico_coordinador" 
                       value="<?php echo isset($_POST['correo_electronico_coordinador']) ? $_POST['correo_electronico_coordinador'] : $biblioteca['correo_electronico_coordinador']; ?>">
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="subred" class="form-label">Subred</label>
                <input type="text" class="form-control" id="subred" name="subred" 
                       value="<?php echo isset($_POST['subred']) ? $_POST['subred'] : $biblioteca['subred']; ?>">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2" style="min-width: 260px; position: relative; top: 28px; margin-top: 1.5rem;">
            <a href="biblioteca.php?cedula=<?php echo $_SESSION['cedula']; ?>"
               class="btn btn-warning" style="min-width: 260px;">
                Regresar
            </a>
             <button type="submit" class="btn btn-primary" style="min-width: 260px;">
                Guardar Registro
            </button>
        </div>
    </form>
</div>

<?php
  // Footer
  include_once('../footer/footer.php');
?>