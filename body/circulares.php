<?php
include_once("../modelo/lib/convertfecha.php");
include_once("../lib/validacionEntrada.php");
include_once("../modelo/conexion.php");
$classconec = new conexion();

$pagina_cir = isset($_GET['pagina_cir']) ? intval($_GET['pagina_cir']) : 1;
$por_pagina = 3;
$inicio = ($pagina_cir - 1) * $por_pagina;

$Resquerycir = $classconec->consulta_lista("SELECT * FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'CIRCULARES' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
$id = $inicio;
$rows = [];
while($mosrescir = pg_fetch_array($Resquerycir)){
    $id++;
    $archivo = $mosrescir["archivo"];
    $ruta = '../doc/circulares/' . $archivo;
    $rows[] = [
        'id' => $id,
        'nombre' => $mosrescir['nombre'],
        'asunto' => $mosrescir['asunto'],
        'unidad' => $mosrescir['unidad'],
        'fec_reg' => fsalida($mosrescir['fec_reg']),
        'ruta' => $ruta
    ];
}
header('Content-Type: application/json');
echo json_encode($rows);
?>