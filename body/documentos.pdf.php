<?php
// Este archivo permite descargar cualquier PDF mostrado en documentos.php de forma segura

// Validar sesión si es necesario
session_start();
if (empty($_SESSION['usuario'])) {
    http_response_code(403);
    exit("Acceso denegado.");
}

// Recibe por GET la ruta relativa segura y el nombre del archivo
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$archivo = isset($_GET['archivo']) ? basename($_GET['archivo']) : '';

// Definir rutas base según el tipo solicitado
$rutas = [
    'circulares' => '../doc/circulares/',
    'memorandum' => '../doc/memorandum/',
    'oficio' => '../doc/oficio/',
    'formatosinstitucionales' => '../doc/puntodecuenta/formatosinstitucionales/',
    'documentosnormativos' => '../doc/puntodecuenta/documentosnormativos/',
    'otros' => '../doc/otros/',
    'auditoriasinternas' => '../doc/puntodecuenta/formatosinstitucionales/auditorias internas/',
];

// Validar tipo y archivo
if (!isset($rutas[$tipo]) || empty($archivo)) {
    http_response_code(400);
    exit("Solicitud inválida.");
}

$ruta = realpath($rutas[$tipo] . $archivo);

// Seguridad: el archivo debe existir y estar dentro de la carpeta permitida
if (!$ruta || !file_exists($ruta) || strpos($ruta, realpath($rutas[$tipo])) !== 0) {
    http_response_code(404);
    exit("Archivo no encontrado.");
}

// Detectar el tipo MIME
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta);
finfo_close($finfo);

// Forzar descarga para cualquier tipo de archivo
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $archivo . '"');
header('Content-Length: ' . filesize($ruta));
readfile($ruta);
exit;
?>
<?php
$enlace = "documentos.pdf.php?tipo=auditoriasinternas&archivo=" . urlencode($archivo);
$icono = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
echo "<tr>
    <td>$id</td>
    <td>{$row['nombre']}</td>
    <td>{$row['asunto']}</td>
    <td>{$row['fec_reg']}</td>
    <td style='text-align:center;'>$icono</td>
    <td style='text-align:center;'><a href='$enlace'><i class='fa fa-download text-danger fa-lg'></i></a></td>
</tr>";
?>