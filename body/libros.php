<?php
// Incluir encabezado
include_once('../header/header.php');

// Validar sesión
if (empty($_SESSION['usuario'])) {
    header("Location: error.php?mensaje=Usted No posee permisos para entrar a esta página.&tipoError=UsuarioSinPermiso&area=Datos_Personales");
    exit();
}

// Validar acceso a datos propios
if (!isset($_GET['cedula']) || $_GET['cedula'] != $_SESSION['cedula']) {
    header("Location: error.php?mensaje=Está intentando acceder a los datos de otro usuario.&tipoError=AccesoRestringido&area=Recibo-De-Pago");
    exit();
}

// Conexión
$conexion = mysqli_connect("localhost", "root", "", "intranet") or die("Error al conectar: " . mysqli_connect_error());
mysqli_set_charset($conexion, "utf8");

// Datos del usuario
$cedula = mysqli_real_escape_string($conexion, $_SESSION['cedula']);
$query = "SELECT * FROM nphojint WHERE cedula='$cedula'";
$resultado = mysqli_query($conexion, $query);
$datos = mysqli_fetch_array($resultado);

// Formatear fechas
$formatoNuevo = array();
for ($i = 0; $i <= 12; $i++) {
    if (empty($datos[$i]) || $datos[$i] == "null") {
        $datos[$i] = "No fue suministrado/No posee";
    }
    if ($i == 5 || $i == 12) {
        $date = explode('-', $datos[$i]);
        $formatoNuevo[$i] = (count($date) == 3) ? "{$date[2]}-{$date[1]}-{$date[0]}" : "Fecha inválida";
    }
}

// Obtener bibliotecas con libros
$queryBibliotecas = "
    SELECT DISTINCT b.id, b.biblioteca, b.fecha
    FROM biblioteca b
    INNER JOIN libros l ON l.id_biblioteca = b.id
    ORDER BY b.biblioteca
";
$resultadoBibliotecas = mysqli_query($conexion, $queryBibliotecas);
if (!$resultadoBibliotecas) {
    die("Error en la consulta de bibliotecas: " . mysqli_error($conexion));
}

// Inicializar
$mostrarResultados = false;
$condicionBusqueda = "";
$resultadoLibros = null;
$totalPaginas = 0;

// Filtros
if (!empty($_GET['biblioteca'])) {
    $biblioteca = mysqli_real_escape_string($conexion, $_GET['biblioteca']);
    $condicionBusqueda .= " AND libros.id_biblioteca = '$biblioteca'";
    $mostrarResultados = true;
}

if (!empty($_GET['buscar']) && !empty($_GET['biblioteca'])) {
    $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    $condicionBusqueda .= " AND (libros.id LIKE '%$busqueda%' OR libros.titulo LIKE '%$busqueda%' OR libros.cota LIKE '%$busqueda%')";
    $mostrarResultados = true;
}

if (!empty($_GET['sala'])) {
    $sala = mysqli_real_escape_string($conexion, $_GET['sala']);
    $condicionBusqueda .= " AND libros.sala = '$sala'";
    $mostrarResultados = true;
}

// Consulta de libros si hay filtros
if ($mostrarResultados) {
    $resultadosPorPagina = 4;
    $paginaActual = isset($_GET['pagina']) ? max((int)$_GET['pagina'], 1) : 1;

    $queryTotal = "SELECT COUNT(*) as total FROM libros WHERE estatus = 1 $condicionBusqueda";
    $resultadoTotal = mysqli_query($conexion, $queryTotal);
    $datoTotal = mysqli_fetch_assoc($resultadoTotal);
    $totalRegistros = $datoTotal['total'];

    $totalPaginas = ceil($totalRegistros / $resultadosPorPagina);
    $paginaActual = min($paginaActual, $totalPaginas > 0 ? $totalPaginas : 1);
    $offset = ($paginaActual - 1) * $resultadosPorPagina;

    $queryLibros = "
        SELECT 
            libros.*,
            biblioteca.fecha,
            biblioteca.biblioteca,
            biblioteca.zona,
            biblioteca.jefe_biblioteca,
            biblioteca.cargo,
            biblioteca.correo_electronico_jefe,
            biblioteca.coordinador_subred,
            biblioteca.correo_electronico_coordinador,
            biblioteca.subred
        FROM libros
        LEFT JOIN biblioteca ON libros.id_biblioteca = biblioteca.id
        WHERE libros.estatus = 1 $condicionBusqueda
        ORDER BY libros.id DESC
        LIMIT $offset, $resultadosPorPagina
    ";

    $resultadoLibros = mysqli_query($conexion, $queryLibros);
    if (!$resultadoLibros) {
        echo "Error en la consulta SQL: " . mysqli_error($conexion);
    }
}
?>

<div class="container-fluid text-center">
    <h1 class="my-4">Libros</h1>
    <div class="panel-body">
        <div class="col-md-1 column"></div>
        <div class="col-md-10 column">
            <div class="panel panel-sp">
                <div class="panel-heading"></div>
                <div class="panel-body">
                    <!-- Formulario de búsqueda con el select de bibliotecas -->
<div class="d-flex justify-content-start mb-5 text-left">
    <form class="form-inline" method="GET" action="">
        <!-- Cedula oculta -->
        <input type="hidden" name="cedula" value="<?php echo htmlspecialchars($_GET['cedula']); ?>">

        <!-- Campo de búsqueda -->
        <input 
            type="text" 
            class="form-control mr-2" 
            placeholder="Buscar libro..." 
            name="buscar" 
            id="buscarInput"
            value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
            <?php echo empty($_GET['biblioteca']) ? 'disabled' : ''; ?>
        >

        <!-- Selector de biblioteca -->
        <select class="form-control mr-2" name="biblioteca" id="bibliotecaSelect">
            <option value="">-- Seleccione la Biblioteca --</option>
            <?php while ($filaBiblio = mysqli_fetch_assoc($resultadoBibliotecas)) { 
                $id = htmlspecialchars($filaBiblio['id']);
                $nombre = htmlspecialchars($filaBiblio['biblioteca']);
                $fecha = htmlspecialchars($filaBiblio['fecha']);
                $selected = (isset($_GET['biblioteca']) && $_GET['biblioteca'] == $filaBiblio['id']) ? 'selected' : '';
            ?>
                <option value="<?php echo $id; ?>" <?php echo $selected; ?>>
                    <?php echo "$nombre - $fecha"; ?>
                </option>
            <?php } ?>
        </select>

        <!-- Selector de sala -->
        <select class="form-control mr-2" name="sala" id="salaSelect" <?php echo empty($_GET['biblioteca']) ? 'disabled' : ''; ?>>
            <option value="">-- Seleccione la Sala --</option>
            <?php 
            $salas = [
                'Sala Infantil',
                'Sala General',
                'Sala de Humanidades',
                'Sala de Literatura',
                'Sala de Historia',
                'Sala de Artes',
                'Sala de Ciencias'
            ];
            foreach ($salas as $sala) {
                $selected = (isset($_GET['sala']) && $_GET['sala'] == $sala) ? 'selected' : '';
                echo "<option value=\"" . htmlspecialchars($sala) . "\" $selected>" . htmlspecialchars($sala) . "</option>";
            }
            ?>
        </select>

<!-- Script para activar/desactivar sala y búsqueda según biblioteca -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const bibliotecaSelect = document.getElementById('bibliotecaSelect');
    const salaSelect = document.getElementById('salaSelect');
    const buscarInput = document.getElementById('buscarInput');

    function toggleCamposSegunBiblioteca() {
        const habilitar = bibliotecaSelect.value !== "";
        salaSelect.disabled = !habilitar;
        buscarInput.disabled = !habilitar;

        if (!habilitar) {
            salaSelect.value = "";
            buscarInput.value = "";
        }
    }

    bibliotecaSelect.addEventListener('change', toggleCamposSegunBiblioteca);
    toggleCamposSegunBiblioteca(); // Ejecutar al cargar la página
});
</script>

        <button type="submit" class="btn btn-primary mr-3">Buscar</button>
        <a href="agregar_libro.php" class="btn btn-success">Agregar</a>
        <a href="libro_pdf.php?cedula=<?php echo $_GET['cedula']; ?>&biblioteca=<?php echo isset($_GET['biblioteca']) ? $_GET['biblioteca'] : ''; ?>" class="btn btn-danger">PDF</a>
          <!-- Botón EXCEL -->
         <a href="libro.excel.php?cedula=<?php echo isset($_GET['cedula']) ? $_GET['cedula'] : ''; ?>&biblioteca=<?php echo isset($_GET['biblioteca']) ? $_GET['biblioteca'] : ''; ?>" 
            class="btn btn-warning" target="_blank">Excel</a>
    </form>
</div>

<!-- Descripción de la Biblioteca -->
<?php if ($resultadoLibros && mysqli_num_rows($resultadoLibros) > 0): ?>
    <div style="background-color: #f9f9f9; padding: 10px;">
    <?php
    $libro = mysqli_fetch_assoc($resultadoLibros); // Mostrar solo una vez info de biblioteca
    ?>
    <div class="row">
        <div class="col-md-4">
            <p><strong>Fecha:</strong> <?= isset($libro['fecha']) ? $libro['fecha'] : 'No disponible'; ?></p>
        </div>
        <div class="col-md-4">
            <p><strong>Biblioteca:</strong> <?= isset($libro['biblioteca']) ? $libro['biblioteca'] : 'No disponible'; ?></p>
        </div>
        <div class="col-md-4">
            <p><strong>Zona:</strong> <?= isset($libro['zona']) ? $libro['zona'] : 'No disponible'; ?></p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <p><strong>Jefe de Biblioteca:</strong> <?= isset($libro['jefe_biblioteca']) ? $libro['jefe_biblioteca'] : 'No disponible'; ?></p>
        </div>
        <div class="col-md-4">
            <p><strong>Cargo:</strong> <?= isset($libro['cargo']) ? $libro['cargo'] : 'No disponible'; ?></p>
        </div>
        <div class="col-md-4">
            <p><strong>Correo Jefe:</strong> <?= isset($libro['correo_electronico_jefe']) ? $libro['correo_electronico_jefe'] : 'No disponible'; ?></p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <p><strong>Coordinador Subred:</strong> <?= isset($libro['coordinador_subred']) ? $libro['coordinador_subred'] : 'No disponible'; ?></p>
        </div>
        <div class="col-md-4">
            <p><strong>Correo Coordinador:</strong> <?= isset($libro['correo_electronico_coordinador']) ? $libro['correo_electronico_coordinador'] : 'No disponible'; ?></p>
        </div>
        <div class="col-md-4">
            <p><strong>Subred:</strong> <?= isset($libro['subred']) ? $libro['subred'] : 'No disponible'; ?></p>
        </div>
    </div>
    <div class="row">
        <?php if ($_GET['sala']) : ?>
            <div class="col-md-4">
                <p><strong>Sala a Inventariar:</strong> <?= isset($libro['sala']) ? $libro['sala'] : 'No disponible'; ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>


<!-- Mostrar la tabla de libros -->
<table class="table table-bordered table-striped text-center">
    <thead class="table-light">
        <tr>
            <th>Título</th>
            <th>Cota</th>
            <th>Año Publicación</th>
            <th>Editorial</th>
            <!-- <th>Descripción</th> -->
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody style="background-color: white;">
        <?php
        mysqli_data_seek($resultadoLibros, 0); // Reiniciar puntero
        while ($libro = mysqli_fetch_assoc($resultadoLibros)):
        ?>
            <tr>
                <td><?= $libro['titulo']; ?></td>
                <td><?= $libro['cota']; ?></td>
                <td><?= $libro['año_publicacion']; ?></td>
                <td><?= $libro['editorial']; ?></td>
                <!-- <td><?= $libro['descripcion']; ?></td> -->
                <td>
                    <!-- Ver (ojo) -->
                    <button class="btn btn-info" 
                        data-id="<?= $libro['id']; ?>"
                        data-titulo="<?= $libro['titulo']; ?>"
                        data-sala="<?= $libro['sala']; ?>"
                        data-cota="<?= $libro['cota']; ?>"
                        data-año="<?= $libro['año_publicacion']; ?>"
                        data-editorial="<?= $libro['editorial']; ?>"
                        data-autor="<?= $libro['autor']; ?>"
                        data-area="<?= $libro['area']; ?>"
                        data-paginas="<?= $libro['cantidad_paginas']; ?>"
                        data-contenido="<?= $libro['contenido']; ?>"
                        data-descripcion="<?= $libro['descripcion']; ?>"
                        data-bs-toggle="modal" data-bs-target="#miModal">
                        <i class="fa fa-eye" aria-hidden="true"></i> 
                    </button>
                    <!-- Editar -->
                    <a href="editar_libro.php?id=<?= $libro['id']; ?>&cedula=<?= $_GET['cedula']; ?>" class="btn btn-warning text-white">
                        <i class="fa fa-pencil " style ="color:white;"aria-hidden="true"></i> 
                    </a>
                    <!-- Eliminar -->
                    <a href="eliminar_libro.php?id=<?= $libro['id']; ?>" class="btn btn-danger">
                    <i class="fa fa-trash " style ="color:white;"aria-hidden="true"></i>    
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<!-- Modal único -->
<div class="modal fade" id="miModal" tabindex="-1" aria-labelledby="miModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="miModalLabel"><strong>Descripción del Libro</strong></h5>
            </div>
            <div class="modal-body text-left">
                <p><strong>Título:</strong> <span id="titulo"></span></p>
                <p><strong>sala:</strong> <span id="sala"></span></p>
                <p><strong>Cota:</strong> <span id="cota"></span></p>
                <p><strong>Año Publicación:</strong> <span id="año"></span></p>
                <p><strong>Editorial:</strong> <span id="editorial"></span></p>
                <p><strong>Autor:</strong> <span id="autor"></span></p>
                <p><strong>Área:</strong> <span id="area"></span></p>
                <p><strong>Páginas:</strong> <span id="paginas"></span></p>
                <p><strong>Contenido:</strong> <span id="contenido"></span></p>
                <p><strong>Descripción:</strong> <span id="descripcion"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Script para abrir el modal con jQuery -->
<script>
    $(document).ready(function(){
        $(".btn-info").click(function(){
            // Obtener datos del botón de la fila correspondiente
            var id = $(this).data('id');
            var titulo = $(this).data('titulo');
            var sala = $(this).data('sala');
            var cota = $(this).data('cota');
            var año = $(this).data('año');
            var editorial = $(this).data('editorial');
            var autor = $(this).data('autor');
            var area = $(this).data('area');
            var paginas = $(this).data('paginas');
            var contenido = $(this).data('contenido');
            var descripcion = $(this).data('descripcion');

            // Rellenar el modal con los datos correspondientes
            $("#titulo").text(titulo);
            $("#sala").text(sala);
            $("#cota").text(cota);
            $("#año").text(año);
            $("#editorial").text(editorial);
            $("#autor").text(autor);
            $("#area").text(area);
            $("#paginas").text(paginas);
            $("#contenido").text(contenido);
            $("#descripcion").text(descripcion);

            // Mostrar el modal
            $("#miModal").modal('show');
        });
    });
         // Cerrar el modal
         $(".btn-close, .btn-secondary").click(function(){
            $("#miModal").modal('hide');
        });
    
</script>
<!-- Paginación -->
<?php if ($totalPaginas > 1): ?>
    <div class="d-flex justify-content-center mt-4">
        <ul class="pagination">
            <?php
           $params = [];
           if (isset($_GET['cedula'])) $params[] = "cedula=" . $_GET['cedula'];
           if (isset($_GET['buscar'])) $params[] = "buscar=" . urlencode($_GET['buscar']);
           if (isset($_GET['biblioteca'])) $params[] = "biblioteca=" . urlencode($_GET['biblioteca']);
           if (isset($_GET['sala'])) $params[] = "sala=" . urlencode($_GET['sala']);
           $urlBase = "?" . implode("&", $params) . "&pagina=";
           
           // Botón Anterior
           if ($paginaActual > 1):
            ?>
                <li class="page-item"><a class="page-link" href="<?= $urlBase . ($paginaActual - 1); ?>">Anterior</a></li>
            <?php else: ?>
                <li class="page-item disabled"><span class="page-link">Anterior</span></li>
            <?php endif;

            $rangoInicio = max(1, $paginaActual - 2);
            $rangoFin = min($totalPaginas, $paginaActual + 2);

            if ($rangoFin - $rangoInicio + 1 < 5 && $totalPaginas >= 5) {
                if ($paginaActual < 3) $rangoFin = min(5, $totalPaginas);
                elseif ($paginaActual > $totalPaginas - 2) $rangoInicio = max(1, $totalPaginas - 4);
            }

            if ($rangoInicio > 1): ?>
                <li class="page-item"><a class="page-link" href="<?= $urlBase . '1'; ?>">1</a></li>
                <?php if ($rangoInicio > 2): ?>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif;
            endif;

            for ($i = $rangoInicio; $i <= $rangoFin; $i++): ?>
                <li class="page-item <?= ($i == $paginaActual) ? 'active' : ''; ?>">
                    <a class="page-link" href="<?= $urlBase . $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor;

            if ($rangoFin < $totalPaginas):
                if ($rangoFin < $totalPaginas - 1): ?>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
                <li class="page-item"><a class="page-link" href="<?= $urlBase . $totalPaginas; ?>"><?= $totalPaginas; ?></a></li>
            <?php endif;

            // Botón Siguiente
            if ($paginaActual < $totalPaginas): ?>
                <li class="page-item"><a class="page-link" href="<?= $urlBase . ($paginaActual + 1); ?>">Siguiente</a></li>
            <?php else: ?>
                <li class="page-item disabled"><span class="page-link">Siguiente</span></li>
            <?php endif; ?>
        </ul>
    </div>
<?php endif; ?>

<?php endif; ?>


<style>
    table {
        border-radius: 20px;
    }
</style>
<?php
  //footer
  include_once('../footer/footer.php');
?>