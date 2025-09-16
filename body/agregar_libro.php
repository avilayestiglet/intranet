<?php
// Header
include_once('../header/header.php');

// Variable para controlar redirecciones y mensajes
$redireccion = null;
$mensaje_exito = null;
$error_db = null;

if (empty($_SESSION['usuario'])) { 
    // En lugar de header(), usamos JavaScript para redirigir
    $redireccion = "error.php?mensaje=" . urlencode("Usted No posee permisos para entrar a esta página.") . "&tipoError=" . "UsuarioSinPermiso" . "&area=" . "Libros";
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
        $titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
        $cota = isset($_POST['cota']) ? trim($_POST['cota']) : '';
        $anio_publicacion = isset($_POST['anio_publicacion']) ? trim($_POST['anio_publicacion']) : '';
        $editorial = isset($_POST['editorial']) ? trim($_POST['editorial']) : '';
        $autor = isset($_POST['autor']) ? trim($_POST['autor']) : '';
        $area = isset($_POST['area']) ? trim($_POST['area']) : '';
        $cantidad_paginas = isset($_POST['cantidad_paginas']) ? trim($_POST['cantidad_paginas']) : '';
        $contenido = isset($_POST['contenido']) ? trim($_POST['contenido']) : '';
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
        $id_biblioteca = isset($_POST['biblioteca']) ? (int)$_POST['biblioteca'] : 0;
        $sala = isset($_POST['sala']) ? trim($_POST['sala']) : ''; // <-- AQUI se recibe sala

        // Validación básica
        $errores = [];
        
        if (empty($titulo)) {
            $errores[] = "El título es obligatorio";
        }
        
        if (empty($cota)) {
            $errores[] = "La cota es obligatoria";
        }
        
        if (empty($anio_publicacion)) {
            $errores[] = "El año de publicación es obligatorio";
        } else {
            // Validar diferentes formatos de fecha
            $es_valido = false;
            
            // Expresión regular para validar el formato YYYY-MM-DD
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $anio_publicacion, $matches)) {
                $anio = intval($matches[1]);
                $mes = intval($matches[2]);
                $dia = intval($matches[3]);
                
                // Verificar que la fecha sea válida
                if (checkdate($mes, $dia, $anio)) {
                    $es_valido = true;
                }
            }
            
            // // Si el formato no es válido
            // if (!$es_valido) {
            //     $errores[] = "El formato de fecha debe ser YYYY-MM-DD (por ejemplo: 2023-05-25)";
            // }
        }
        
        if (empty($autor)) {
            $errores[] = "El autor es obligatorio";
        }

        if (empty($sala)) {
            $errores[] = "La sala es obligatoria"; // <-- Validación para sala
        }
        
        // Si no hay errores, guardar en la base de datos
        if (empty($errores)) {
            // Preparar consulta SQL - escapar datos para prevenir inyección SQL
            $titulo = str_replace("'", "\'", $titulo);
            $cota = str_replace("'", "\'", $cota);
            $anio_publicacion = str_replace("'", "\'", $anio_publicacion);
            $editorial = str_replace("'", "\'", $editorial);
            $autor = str_replace("'", "\'", $autor);
            $area = str_replace("'", "\'", $area);
            $cantidad_paginas= str_replace("'", "\'", $cantidad_paginas);
            $contenido = str_replace("'", "\'", $contenido);
            $descripcion = str_replace("'", "\'", $descripcion);
            $id_biblioteca = str_replace("'", "\'", $id_biblioteca);
            $sala = str_replace("'", "\'", $sala);


           
            
            $consulta = "INSERT INTO libros (titulo, cota, año_publicacion, editorial, autor, area, cantidad_paginas, contenido, descripcion, estatus, id_biblioteca, sala) 
            VALUES ('$titulo', '$cota', '$anio_publicacion', '$editorial', '$autor', '$area', '$cantidad_paginas', '$contenido', '$descripcion', 1, $id_biblioteca, '$sala')";
            
            $resultado = $MySql->select($consulta);
            
            if ($resultado) {
                // En lugar de header(), configuramos una redirección JavaScript
                $redireccion = "libros.php?cedula=" . $_SESSION['cedula'] . "&mensaje=" . urlencode("Libro agregado correctamente");
            } else {
                $error_db = "Error al guardar el libro en la base de datos ";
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
    <h2 class="mb-3" style="background-color:#3B3B3B; color:white; padding: 4px 8px; border-radius:4px;">Agregar Nuevo Libro</h2>

    <?php if (isset($mensaje_exito)): ?>
        <div class="alert alert-success"><?php echo $mensaje_exito; ?></div>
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
        <div class="alert alert-danger"><?php echo $error_db; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" class="form-control" id="titulo" name="titulo" 
                    value="<?php echo isset($_POST['titulo']) ? $_POST['titulo'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="cota" class="form-label">Cota *</label>
                <input type="text" class="form-control" id="cota" name="cota" 
                    value="<?php echo isset($_POST['cota']) ? $_POST['cota'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="sala" class="form-label">Sala *</label>
                <select class="form-control" id="sala" name="sala" required>
                    <option value="">Seleccione una sala</option>
                    <?php
                    $salas = ['Sala Infantil', 'Sala General', 'Sala de Humanidades', 'Sala de Literatura', 'Sala de Historia', 'Sala de Artes', 'Sala de Ciencias'];
                    foreach ($salas as $sala) {
                        $selected = (isset($_POST['sala']) && $_POST['sala'] == $sala) ? 'selected' : '';
                        echo "<option value=\"$sala\" $selected>$sala</option>";
                    }
                    ?>
                </select>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="anio_publicacion" class="form-label">Año de Publicación *</label>
                <input type="text" class="form-control" id="anio_publicacion" name="anio_publicacion"
                    value="<?php echo isset($_POST['anio_publicacion']) ? $_POST['anio_publicacion'] : ''; ?>" 
                    maxlength="4" pattern="\d{4}" inputmode="numeric" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="editorial" class="form-label">Editorial</label>
                <input type="text" class="form-control" id="editorial" name="editorial" 
                    value="<?php echo isset($_POST['editorial']) ? $_POST['editorial'] : ''; ?>">
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="autor" class="form-label">Autor *</label>
                <input type="text" class="form-control" id="autor" name="autor" 
                    value="<?php echo isset($_POST['autor']) ? $_POST['autor'] : ''; ?>" required>
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="area" class="form-label">Área</label>
                <input type="text" class="form-control" id="area" name="area" 
                    value="<?php echo isset($_POST['area']) ? $_POST['area'] : ''; ?>">
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="cantidad_paginas" class="form-label">Cantidad de Páginas *</label>
                <input list="opciones_paginas" class="form-control" id="cantidad_paginas" name="cantidad_paginas"
                    value="<?php echo isset($_POST['cantidad_paginas']) ? $_POST['cantidad_paginas'] : ''; ?>"
                    pattern="\d+|No se visualiza" title="Ingrese un número o seleccione 'No se visualiza'" required>
                <datalist id="opciones_paginas">
                    <option value="No se visualiza">
                </datalist>
            </div>

            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="contenido" class="form-label">Contenido</label>
                <input type="text" class="form-control" id="contenido" name="contenido" 
                    value="<?php echo isset($_POST['contenido']) ? $_POST['contenido'] : ''; ?>">
            </div>
            <div style="flex: 1 1 45%; min-width: 250px;">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" 
                    value="<?php echo isset($_POST['descripcion']) ? $_POST['descripcion'] : ''; ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="biblioteca" class="form-label">Biblioteca *</label>
            <select class="form-control" id="biblioteca" name="biblioteca" required>
                <option value="">Seleccionar Biblioteca</option>
                <?php
                $conexion = mysqli_connect("localhost", "root", "", "intranet");
                if (!$conexion) {
                    die("Conexión fallida: " . mysqli_connect_error());
                }
                mysqli_set_charset($conexion, 'utf8');
                $consulta_bibliotecas = "SELECT id, biblioteca, fecha FROM biblioteca";
                $resultado_bibliotecas = mysqli_query($conexion, $consulta_bibliotecas);

                while ($biblioteca = mysqli_fetch_assoc($resultado_bibliotecas)) :
                    $selected = (isset($_POST['biblioteca']) && $_POST['biblioteca'] == $biblioteca['id']) ? 'selected' : '';
                    echo "<option value=\"{$biblioteca['id']}\" $selected>{$biblioteca['biblioteca']} - {$biblioteca['fecha']}</option>";
                endwhile;

                mysqli_close($conexion);
                ?>
            </select>
        </div>

        <div class="d-flex justify-content-center gap-2" style="min-width: 260px; margin-top: 1rem;">
            <a href="libros.php?cedula=<?php echo $_SESSION['cedula']; ?>" class="btn btn-warning" style="min-width: 260px;">
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary" style="min-width: 260px;">
                Guardar Libro
            </button>
        </div>
    </form>
</div>

<?php endif; ?>



<?php
  // Footer
  include_once('../footer/footer.php');
?>