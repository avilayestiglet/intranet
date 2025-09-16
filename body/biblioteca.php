<?php
// Header
include_once('../header/header.php');

// Validar sesión
if (empty($_SESSION['usuario'])) { 	
    header("location:error.php?mensaje=Usted No posee permisos para entrar a esta página.&tipoError=UsuarioSinPermiso&area=Datos_Personales");
    exit();
}

if ($_GET['cedula'] != $_SESSION['cedula']) {
    header("location:error.php?mensaje=Está intentando acceder a los datos de otro usuario.&tipoError=AccesoRestringido&area=Biblioteca");
    exit();
}

// Conexión a la base de datos
$host = "localhost";
$usuario = "root";
$contraseña = "";
$base_datos = "intranet";

$conexion = mysqli_connect($host, $usuario, $contraseña, $base_datos);
if (!$conexion) {
    die("Error al conectar a la base de datos: " . mysqli_connect_error());
}
mysqli_set_charset($conexion, "utf8");

// Obtener datos del usuario
$cedula = $_SESSION['cedula'];
$query = "SELECT * FROM biblioteca WHERE id='$cedula'";
$resultado = mysqli_query($conexion, $query);
$datos = mysqli_fetch_array($resultado);

// Procesar fecha de usuario
$formatoNuevo = array();
if (!empty($datos['fecha'])) {
    $date = explode('-', $datos['fecha']);
    $formatoNuevo['fecha'] = (count($date) == 3) ? $date[2] . "-" . $date[1] . "-" . $date[0] : "Fecha inválida";
} else {
    $formatoNuevo['fecha'] = "No fue suministrado/No posee";
}

// Paginación
$resultadosPorPagina = 4;
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($paginaActual < 1) $paginaActual = 1;

// Buscar condiciones dinámicas
$condiciones = array();

if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = mysqli_real_escape_string($conexion, $_GET['buscar']);
    $condiciones[] = "(biblioteca LIKE '%$buscar%' OR zona LIKE '%$buscar%' OR jefe_biblioteca LIKE '%$buscar%')";
}

if (isset($_GET['fecha']) && !empty($_GET['fecha'])) {
    $fecha = mysqli_real_escape_string($conexion, $_GET['fecha']);
    $condiciones[] = "DATE(fecha) = '$fecha'";
}

// Armar cláusula WHERE si hay condiciones
$condicionBusqueda = "";
if (count($condiciones) > 0) {
    $condicionBusqueda = " WHERE " . implode(" AND ", $condiciones);
}

// Obtener total de registros con las condiciones
$queryTotal = "SELECT COUNT(*) as total FROM biblioteca" . $condicionBusqueda;
$resultadoTotal = mysqli_query($conexion, $queryTotal);
$datoTotal = mysqli_fetch_assoc($resultadoTotal);
$totalRegistros = $datoTotal['total'];

// Calcular paginación
$totalPaginas = ceil($totalRegistros / $resultadosPorPagina);
if ($paginaActual > $totalPaginas && $totalPaginas > 0) $paginaActual = $totalPaginas;
$offset = ($paginaActual - 1) * $resultadosPorPagina;

// Consultar los datos a mostrar
$queryBibliotecas = "SELECT * FROM biblioteca" . $condicionBusqueda . " ORDER BY id DESC LIMIT $offset, $resultadosPorPagina";
$resultadoBibliotecas = mysqli_query($conexion, $queryBibliotecas);
?>

<div class="container-fluid text-center">
    <h1 class="my-4">Bibliotecas</h1>
    
    <div class="panel-body">
        <div class="col-md-1 column"></div>
        <div class="col-md-10 column">
            <div class="panel panel-sp">
                <div class="panel-heading"></div>
                <div class="panel-body">
                    <!-- Buscador -->
                    <div class="d-flex justify-content-start mb-5 text-left">
                        <form class="form-inline" method="GET" action=""> 
                            <input type="hidden" name="cedula" value="<?php echo $_GET['cedula']; ?>">
                            <input type="text" class="form-control" placeholder="Buscar biblioteca..." 
                                   name="buscar" id="buscar" 
                                   value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
    
                            <!-- Campo para buscar por fecha -->
                            <input type="date" class="form-control" placeholder="Buscar por fecha..." 
                                   name="fecha" id="fecha" 
                                   value="<?php echo isset($_GET['fecha']) ? $_GET['fecha'] : ''; ?>">
    
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            <a href="agregar_biblioteca.php" class="btn btn-success">Agregar</a>
                          <a href="biblioteca_pdf.php" class="btn btn-danger">PDF</a>
                        </form>
                    </div>
                    
                    <!-- Tabla de Bibliotecas -->
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Biblioteca</th>
                                <th>Zona</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: white;">
                            <?php if (mysqli_num_rows($resultadoBibliotecas) > 0) { ?>
                                <?php while ($biblio = mysqli_fetch_assoc($resultadoBibliotecas)) { ?>
                                    <tr>
                                        <td><?php echo $biblio['fecha']; ?></td>
                                        <td><?php echo $biblio['biblioteca']; ?></td>
                                        <td><?php echo $biblio['zona']; ?></td>
                                        <td style="width: 13%;">
                                            <!-- Ver -->
                                            <button class="btn btn-info" data-toggle="modal" data-target="#modal_<?php echo $biblio['id']; ?>">
                                                <i class="fa fa-eye custom-icon"></i> 
                                            </button>

                                            <!-- Editar -->
                                            <a class="btn btn-warning text-white" 
                                               href="editar_biblioteca.php?id=<?php echo $biblio['id']; ?>&cedula=<?php echo $_GET['cedula']; ?>">
                                                <i class="fa fa-pencil custom-icon" style="color:white;"></i>
                                            </a>

                                            <!-- Eliminar -->
                                            <a href="eliminar_biblioteca.php?id=<?php echo $biblio['id']; ?>" class="btn btn-danger">
                                                <i class="fa fa-trash custom-icon" style="color:white;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <!-- Modal Bootstrap -->
                                    <div class="modal fade" id="modal_<?php echo $biblio['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel_<?php echo $biblio['id']; ?>">
                                        <div class="modal-dialog modal-mg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    <h4 class="modal-title" id="modalLabel_<?php echo $biblio['id']; ?>">Detalle de Biblioteca</h4>
                                                </div>
                                                <div class="modal-body text-left">
                                                    <p><strong>Fecha:</strong> <?php echo $biblio['fecha']; ?></p>
                                                    <p><strong>Biblioteca:</strong> <?php echo $biblio['biblioteca']; ?></p>
                                                    <p><strong>Zona:</strong> <?php echo $biblio['zona']; ?></p>
                                                    <p><strong>Jefe de Biblioteca:</strong> <?php echo $biblio['jefe_biblioteca']; ?></p>
                                                    <p><strong>Cargo:</strong> <?php echo $biblio['cargo']; ?></p>
                                                    <p><strong>Correo Coordinador:</strong> <?php echo $biblio['correo_electronico_coordinador']; ?></p>
                                                    <p><strong>Correo Jefe:</strong> <?php echo $biblio['correo_electronico_jefe']; ?></p>
                                                    <p><strong>Coordinador Subred:</strong> <?php echo $biblio['coordinador_subred']; ?></p>
                                                    <p><strong>Subred:</strong> <?php echo $biblio['subred']; ?></p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="10">No se encontraron registros de biblioteca.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <!-- Paginación -->
                    <?php if ($totalPaginas > 1): ?>
                        <div class="d-flex justify-content-center mt-4">
                            <ul class="pagination">
                                <?php
                                // Parámetros actuales para mantenerlos en los enlaces
                                $params = [];
                                if (isset($_GET['cedula'])) $params[] = "cedula=" . $_GET['cedula'];
                                if (isset($_GET['buscar'])) $params[] = "buscar=" . urlencode($_GET['buscar']);
                                $urlParams = implode("&", $params);
                                $urlBase = "?" . $urlParams . "&pagina=";

                                // Botón Anterior
                                if ($paginaActual > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo $urlBase . ($paginaActual - 1); ?>">Anterior</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">Anterior</span>
                                    </li>
                                <?php endif;

                                // Decidir qué páginas mostrar
                                $rangoInicio = max(1, $paginaActual - 2);
                                $rangoFin = min($totalPaginas, $paginaActual + 2);

                                // Asegurar que siempre mostramos al menos 5 botones si hay suficientes páginas
                                if ($rangoFin - $rangoInicio + 1 < 5 && $totalPaginas >= 5) {
                                    if ($paginaActual < 3) {
                                        $rangoFin = min(5, $totalPaginas);
                                    } elseif ($paginaActual > $totalPaginas - 2) {
                                        $rangoInicio = max(1, $totalPaginas - 4);
                                    }
                                }

                                // Si estamos lejos del inicio, mostrar "1 ..."
                                if ($rangoInicio > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo $urlBase . '1'; ?>">1</a>
                                    </li>
                                    <?php if ($rangoInicio > 2): ?>
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    <?php endif;
                                endif;

                                // Mostrar las páginas en el rango
                                for ($i = $rangoInicio; $i <= $rangoFin; $i++): ?>
                                    <li class="page-item <?php echo ($i == $paginaActual) ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?php echo $urlBase . $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor;

                                // Si estamos lejos del final, mostrar "... N"
                                if ($rangoFin < $totalPaginas): 
                                    if ($rangoFin < $totalPaginas - 1): ?>
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    <?php endif; ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo $urlBase . $totalPaginas; ?>"><?php echo $totalPaginas; ?></a>
                                    </li>
                                <?php endif;

                                // Botón Siguiente
                                if ($paginaActual < $totalPaginas): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo $urlBase . ($paginaActual + 1); ?>">Siguiente</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">Siguiente</span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
  // Footer
  include_once('../footer/footer.php');
?>