<?php
// -- CONEXIÓN --
$conexion = mysqli_connect("localhost", "root", "", "intranet") or die("Error al conectar: " . mysqli_connect_error());
mysqli_set_charset($conexion, "utf8");

// -- DATOS --
$id_biblioteca = isset($_GET['biblioteca']) ? intval($_GET['biblioteca']) : 0;
if ($id_biblioteca <= 0) die('Debe seleccionar una biblioteca para ver el inventario');

$queryBiblioteca = "SELECT * FROM biblioteca WHERE id = $id_biblioteca LIMIT 1";
$resultadoBiblioteca = mysqli_query($conexion, $queryBiblioteca);
if (!$resultadoBiblioteca || mysqli_num_rows($resultadoBiblioteca) == 0) die('No existe esa biblioteca');
$biblio = mysqli_fetch_assoc($resultadoBiblioteca);

$queryLibros = "SELECT 
    titulo, sala, cota, año_publicacion, editorial, autor, area, cantidad_paginas,
    contenido, descripcion
    FROM libros
    WHERE estatus = 1 AND id_biblioteca = $id_biblioteca
    ORDER BY titulo ASC";
$resultadoLibros = mysqli_query($conexion, $queryLibros);

// -- ¿DESCARGAR COMO EXCEL? --
$descargar = isset($_GET['descargar']) ? intval($_GET['descargar']) : 0;
if ($descargar) {
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=Inventario_Biblioteca_" . preg_replace('/\s+/', '_', $biblio['biblioteca']) . ".xls");
}

// -- LOGO como base64 (solo para navegador, no Excel) --
$logo_path = __DIR__ . '/../imagenes/logobiblioteca.gif';
$logo_base64 = '';
if (is_readable($logo_path)) {
    $logo_data = base64_encode(file_get_contents($logo_path));
    $logo_base64 = 'data:image/gif;base64,' . $logo_data;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Inventario de Libros</title>
<style>
body { font-family: Arial, Helvetica, sans-serif; margin:0; padding:0;}
.titulo-vinotinto {
    background-color: #6c071f;
    color: #fff;
    text-align: center;
    font-size: 16px;
    padding:8px 0;margin-bottom:8px;
    font-family: Arial, Helvetica, sans-serif;
}
.cuadros-datos {
    width: 100%;
    margin-bottom: 15px;
}
.cuadros-datos td {
    border: 1px solid #AAA;
    padding: 8px 7px;
    vertical-align: middle;   /* centrado vertical */
    text-align: center;       /* centrado horizontal */
    height: 55px;
    font-size: 12px;
}
.tabla-inv {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
}
.tabla-inv th, .tabla-inv td {
    border: 1px solid #333;
    padding: 4px 3px;
    vertical-align: top;
}
.tabla-inv th {
    background-color: #6c071f;
    color: #fff;
}
.zebra1 td { background-color: #fff; }
.zebra2 td { background-color: #ffd6d6; }
</style>
</head>
<body>

<?php if ($descargar): ?>
<!-- CABECERA SOLO EN EXCEL -->
<table style="width:100%; border-collapse:collapse; margin-bottom:20px;">
  <tr>
    <td style="width:24%; text-align:left; vertical-align:top;">
      [Logo no disponible en Excel]
    </td>
    <td style="width:53%; text-align:center; vertical-align:top;">
      <div style="font-weight:bold; font-size:15px;">
        Instituto Autónomo de Bibliotecas e Información de Miranda - IABIM
      </div>
      <div style="font-size:13px;">
        Av. La Hoyada, cruce con Calle Luis Correa, Complejo Cultural Cecilio Acosta,<br>
        Piso 2, Los Teques, Municipio Guaicaipuro.
      </div>
    </td>
    <td style="width:23%; text-align:right; font-size:12px; vertical-align:top;">
      Central telefónica: 0212 8213276<br>
      www.miranda.gob.ve<br>
      www.mirandadelfuturo.com.ve<br>
      G-20000574-2
    </td>
  </tr>
</table>
<?php endif; ?>

<?php if (!$descargar): ?>
    <div style="margin-bottom:14px;">
        <a class="btn btn-warning"
          href="?biblioteca=<?php echo $id_biblioteca; ?>&descargar=1"
          style="padding:8px 15px; margin-top:18px; display:inline-block;
                  background:#f0ad4e; color:#222; border-radius:4px; text-decoration:none; font-weight:bold;">
          Descargar Excel
        </a>
    </div>

    <?php if ($logo_path): ?>
      <img src="<?php echo $logo_base64; ?>" style="width:100%; height:150px; display:block; margin: 0 auto 18px auto;" alt="Logo Biblioteca">
    <?php else: ?>
      <b>[Sin logo disponible]</b>
    <?php endif; ?>
<?php endif; ?>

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
      <th>N°</th>
      <th>Área</th>
      <th>Sala</th>
      <th>Cota</th>
      <th>Autor</th>
      <th>Título</th>
      <th>Editorial</th>
      <th>Año</th>
      <th>Páginas</th>
      <th>Contenido</th>
      <th>Descripción</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $nro = 1;
    while($libro = mysqli_fetch_assoc($resultadoLibros)){
        $zebraClass = ($nro % 2 == 1) ? 'zebra1' : 'zebra2';
        echo "<tr class='$zebraClass'>";
        echo "<td align='center'>{$nro}</td>";
        echo "<td>" . htmlentities($libro['area']) . "</td>";
        echo "<td>" . htmlentities($libro['sala']) . "</td>";
        echo "<td>" . htmlentities($libro['cota']) . "</td>";
        echo "<td>" . htmlentities($libro['autor']) . "</td>";
        echo "<td>" . htmlentities($libro['titulo']) . "</td>";
        echo "<td>" . htmlentities($libro['editorial']) . "</td>";
        echo "<td align='center'>" . htmlentities($libro['año_publicacion']) . "</td>";
        echo "<td align='center'>" . htmlentities($libro['cantidad_paginas']) . "</td>";
        echo "<td>" . htmlentities($libro['contenido']) . "</td>";
        echo "<td>" . htmlentities($libro['descripcion']) . "</td>";
        echo "</tr>";
        $nro++;
    }
    ?>
  </tbody>
</table>
</body>
</html>