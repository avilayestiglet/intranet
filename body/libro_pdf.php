<?php
ini_set('memory_limit', '256M');
set_time_limit(60);

require_once('../tcpdf/tcpdf.php');

// -- CONEXIÓN --
$conexion = mysqli_connect("localhost", "root", "", "intranet") or die("Error al conectar: " . mysqli_connect_error());
mysqli_set_charset($conexion, "utf8");

// Validar el parámetro
$id_biblioteca = isset($_GET['biblioteca']) ? intval($_GET['biblioteca']) : 0;
if ($id_biblioteca <= 0) die('Debe seleccionar una biblioteca para generar el PDF');

// Cargar datos de la biblioteca
$queryBiblioteca = "SELECT * FROM biblioteca WHERE id = $id_biblioteca LIMIT 1";
$resultadoBiblioteca = mysqli_query($conexion, $queryBiblioteca);
if (!$resultadoBiblioteca || mysqli_num_rows($resultadoBiblioteca) == 0) die('No existe esa biblioteca');
$biblio = mysqli_fetch_assoc($resultadoBiblioteca);

// Consulta optimizada (solo columnas necesarias, LIMIT 500)
$queryLibros = "SELECT 
    titulo, sala, cota, año_publicacion, editorial, autor, area, cantidad_paginas, 
    LEFT(contenido, 100) as contenido, LEFT(descripcion, 100) as descripcion 
    FROM libros 
    WHERE estatus = 1 AND id_biblioteca = $id_biblioteca 
    ORDER BY titulo ASC 
    LIMIT 500";
$resultadoLibros = mysqli_query($conexion, $queryLibros);

// --- RUTA DEL LOGO ---
$logo = __DIR__ . '/../imagenes/logobiblioteca.gif';

// ----------- HTML PARA TCPDF -------------
ob_start();
?>
<style>
table.tabla-inv {
    width: 100%;
    border-collapse: collapse;
    font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
    font-size: 10px;
}
.tabla-inv th, .tabla-inv td {
    border: 1px solid #333;
    padding: 3px;
    vertical-align: top;
}
.titulo-vinotinto {
    background-color: #6c071f;
    color: #fff;
    text-align: center;
    font-size: 15px;
    padding:6px 0;margin-bottom:6px;
    font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
}
.cuadros-datos {
    width: 100%;
    margin-bottom: 10px;
    font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
}
.cuadros-datos td {
    border: 1px solid #AAA;
    padding: 6px 5px;
    vertical-align: top;
    font-size: 11px;
}
</style>

<?php if (file_exists($logo)) { ?>
<div style="width:100%;height:45px;">
  <img src="<?php echo $logo; ?>" style="width:8000%;height:1300%;margin-bottom:8px;">
</div>
<?php } ?>

<div class="titulo-vinotinto">Inventario de Libros</div>
<table class="cuadros-datos">
  <tr>
    <td>
      <b>Fecha:</b> <?= htmlentities($biblio['fecha']) ?><br>
      <b>Biblioteca:</b> <?= htmlentities($biblio['biblioteca']) ?><br>
      <b>Jefe de Biblioteca:</b> <?= htmlentities($biblio['jefe_biblioteca']) ?>
    </td>
    <td>
      <b>Zona:</b> <?= htmlentities($biblio['zona']) ?><br>
      <b>Subred:</b> <?= htmlentities($biblio['subred']) ?><br>
      <b>Cargo:</b> <?= htmlentities($biblio['cargo']) ?>
    </td>
    <td>
      <b>Correo Coordinador:</b> <?= htmlentities($biblio['correo_electronico_coordinador']) ?><br>
      <b>Correo Jefe:</b> <?= htmlentities($biblio['correo_electronico_jefe']) ?><br>
      <b>Coordinador Subred:</b> <?= htmlentities($biblio['coordinador_subred']) ?>
    </td>
  </tr>
</table>

<table class="tabla-inv">
  <thead>
    <tr>
      <th bgcolor="#6c071f" style="color:#fff">Título</th>
      <th bgcolor="#6c071f" style="color:#fff">Sala</th>
      <th bgcolor="#6c071f" style="color:#fff">Cota</th>
      <th bgcolor="#6c071f" style="color:#fff">Año Pub.</th>
      <th bgcolor="#6c071f" style="color:#fff">Editorial</th>
      <th bgcolor="#6c071f" style="color:#fff">Autor</th>
      <th bgcolor="#6c071f" style="color:#fff">Área</th>
      <th bgcolor="#6c071f" style="color:#fff">Pág.</th>
      <th bgcolor="#6c071f" style="color:#fff">Contenido</th>
      <th bgcolor="#6c071f" style="color:#fff">Descripción</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $row_fondo = false;
    while($libro = mysqli_fetch_assoc($resultadoLibros)){
        $bg = $row_fondo ? ' bgcolor="#ffd6d6"' : '';
        echo "<tr>";
        echo "<td$bg>" . htmlentities($libro['titulo']) . "</td>";
        echo "<td$bg>" . htmlentities($libro['sala']) . "</td>";
        echo "<td$bg>" . htmlentities($libro['cota']) . "</td>";
        echo "<td$bg align='center'>" . htmlentities($libro['año_publicacion']) . "</td>";
        echo "<td$bg>" . htmlentities($libro['editorial']) . "</td>";
        echo "<td$bg>" . htmlentities($libro['autor']) . "</td>";
        echo "<td$bg>" . htmlentities($libro['area']) . "</td>";
        echo "<td$bg align='center'>" . htmlentities($libro['cantidad_paginas']) . "</td>";
        // contenido y descripción resumidos:
        echo "<td$bg>" . htmlentities($libro['contenido']) . (strlen($libro['contenido'])>=100 ? '...' : '') . "</td>";
        echo "<td$bg>" . htmlentities($libro['descripcion']) . (strlen($libro['descripcion'])>=100 ? '...' : '') . "</td>";
        echo "</tr>";
        $row_fondo = !$row_fondo;
    }
    ?>
  </tbody>
</table>
<?php
$html = ob_get_clean();

// ----------- TCPDF -------------
$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema Biblioteca');
$pdf->SetTitle('Inventario de Libros');
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->AddPage();
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("Libros_" . preg_replace('/\s+/', '_', $biblio['biblioteca']) . ".pdf", "I");
?>