<?php
include_once("../modelo/lib/conexion.php");
include_once("../modelo/lib/convertfecha.php");
$classconec = new conexion();

$tabla = $_POST['tabla'];
$pagina = isset($_POST['pagina']) ? intval($_POST['pagina']) : 1;
$pagina = max(1, $pagina); // validar que no sea menor que 1
$clave = isset($_POST['clave']) ? $_POST['clave'] : '';
$por_pagina = 3;
$inicio = ($pagina - 1) * $por_pagina;

$tbody = '';
$paginacion = '';

function paginacion_bootstrap($tabla, $pagina, $total_paginas, $clave = '') {
    $html = '<ul class="pagination">';
    $prev = $pagina - 1;
    $next = $pagina + 1;

    // Función para armar el onclick con parámetros correctamente escapados
    $js_clave = $clave !== '' ? "'" . addslashes($clave) . "'" : "''";

    $html .= '<li class="page-item' . ($pagina <= 1 ? ' disabled' : '') . '">
        <a class="page-link" href="#" aria-label="Previous" onclick="if(' . ($pagina > 1 ? 'true' : 'false') . '){cargarTabla(\'' . $tabla . '\',' . $prev . ',' . $js_clave . ');} return false;">
            <span aria-hidden="true">&laquo;</span>
        </a>
    </li>';

    for ($i = 1; $i <= $total_paginas; $i++) {
        $active = ($i == $pagina) ? " active" : "";
        $html .= '<li class="page-item' . $active . '">
            <a class="page-link" href="#" onclick="cargarTabla(\'' . $tabla . '\',' . $i . ',' . $js_clave . ');return false;">' . $i . '</a>
        </li>';
    }

    $html .= '<li class="page-item' . ($pagina >= $total_paginas ? ' disabled' : '') . '">
        <a class="page-link" href="#" aria-label="Next" onclick="if(' . ($pagina < $total_paginas ? 'true' : 'false') . '){cargarTabla(\'' . $tabla . '\',' . $next . ',' . $js_clave . ');} return false;">
            <span aria-hidden="true">&raquo;</span>
        </a>
    </li>';

    $html .= '</ul>';
    return $html;
}

// Sanear clave para consultas (evitar inyección)
function limpiar_clave($clave) {
    return pg_escape_string($clave);
}

$clave_esc = limpiar_clave($clave);

// SWITCH simplificado para evitar repetir tanto código
switch ($tabla) {
    case 'circulares':
    case 'memorandum':
    case 'oficio':
        $documento = strtoupper($tabla);
        $total = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = '" . pg_escape_string(strtoupper($documento)) . "'");
        $total_rows = pg_fetch_array($total);
        $total_paginas = max(1, ceil($total_rows[0] / $por_pagina));
        $Resquery = $classconec->consulta_lista("SELECT * FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = '" . pg_escape_string(strtoupper($documento)) . "' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
        $id = $inicio;
        while ($row = pg_fetch_array($Resquery)) {
            $id++;
            $archivo = $row["archivo"];
            $ruta = "../doc/comunicados/$tabla/" . $archivo;
            $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='pdf'><embed src='$ruta' type='application/pdf' width='60' height='60'/></a>";
            } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='img'><img src='$ruta' width='60' height='60' style='object-fit:contain;'/></a>";
            } else {
                $icono = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
                $preview = $icono;
            }
            $enlace = "documentos.pdf.php?tipo=$tabla&archivo=" . urlencode($archivo);
            $tbody .= "<tr>
                <td>$id</td>
                <td>{$row['nombre']}</td>
                <td>{$row['asunto']}</td>
                <td>{$row['unidad']}</td>
                <td>" . fsalida($row['fec_reg']) . "</td>
                <td style='text-align:center;'><a href='$enlace'><i class='fa fa-download text-danger fa-lg'></i></a></td>
                <td style='text-align:center;'>$preview</td>
            </tr>";
        }
        $paginacion = paginacion_bootstrap($tabla, $pagina, $total_paginas);
        break;

    case 'formulario':
        if ($clave !== '') {
            $total = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE unidad = '$clave_esc' AND tipo = 'FORMATOS INSTITUCIONALES'");
            $total_rows = pg_fetch_array($total);
            $total_paginas = max(1, ceil($total_rows[0] / $por_pagina));
            $res = $classconec->consulta_lista("SELECT * FROM archivos WHERE unidad = '$clave_esc' AND tipo = 'FORMATOS INSTITUCIONALES' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
            $id = $inicio;
            $num_rows = 0;
            while ($row = pg_fetch_array($res)) {
                $num_rows++;
                $id++;
                $archivo = $row['archivo'];
                // Rutas específicas por unidad para FORMULARIOS INSTITUCIONALES
                $unidad = $clave_esc;
                $ruta_base = "../doc/puntodecuenta/formatosinstitucionales/";
                // Puedes poner un array con rutas específicas para mayor orden
                $rutas_unidad = [
                    'AUDITORIA' => 'auditorias internas/',
                    'DIR. GESTION ADM. FIN.' => 'direccion de gestion administrativa y financiera/',
                    'OFICINA DE ATENCION AL CIUDADANO' => 'oficina de atencion al ciudadano/',
                    'PRESIDENCIA' => 'presidencia/',
                    'UNIDAD RECURSOS HUMANOS' => 'unidad de recursos humanos/',
                    'UNIDAD ADMINISTRACION Y FINANZAS' => 'unidad de administracion y finanzas/',
                    'UNIDAD RED DE BIBLIOTECAS' => 'unidad de red de bibliotecas/',
                    'UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS' => 'unidad de procesos tecnicos y administrativos/',
                    'UNIDAD DESARROLLO TECNOLOGICO' => 'unidad de desarrollo tecnologico/',
                ];
                $ruta = $ruta_base . ($rutas_unidad[$unidad] ?? '') . $archivo;

                $tbody .= "<tr>
                    <td>{$id}</td>
                    <td>{$row['nombre']}</td>
                    <td>{$row['asunto']}</td>
                    <td>" . fsalida($row['fec_reg']) . "</td>
                    <td><a href='$ruta' download><i class='fa fa-download text-danger fa-lg'></i></a></td>
                </tr>";
            }
            if ($num_rows == 0) {
                $tbody .= "<tr><td colspan='5' style='text-align:center; color:#888;'>Sin registros</td></tr>";
            }
            $paginacion = paginacion_bootstrap('formulario', $pagina, $total_paginas, $clave);
        } else {
            $tbody = "<tr><td colspan='5' style='text-align:center; color:#888;'>Clave no especificada</td></tr>";
        }
        break;

    case 'normativo':
        if ($clave !== '') {
            $total = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE unidad = '$clave_esc' AND tipo = 'DOCUMENTOS NORMATIVOS'");
            $total_rows = pg_fetch_array($total);
            $total_paginas = max(1, ceil($total_rows[0] / $por_pagina));
            $res = $classconec->consulta_lista("SELECT * FROM archivos WHERE unidad = '$clave_esc' AND tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
            $id = $inicio;
            $num_rows = 0;

            $ruta_base = "../doc/puntodecuenta/documentosnormativos/";
            $rutas_unidad = [
                'AUDITORIA' => 'auditoria/',
                'DIR. GESTION ADM. FIN.' => 'direccion de gestion administrativa y financiera/',
                'OFICINA DE ATENCION AL CIUDADANO' => 'oficina de atencion al ciudadano/',
                'UNIDAD PLANIFICACION PRESUPUESTO' => 'planificacion y presupuesto normativo/',
                'PRESIDENCIA' => 'presidencia normativo/',
                'UNIDAD RECURSOS HUMANOS' => 'recursos humano normativo/',
                'UNIDAD ADMINISTRACION Y FINANZAS' => 'unidad de administracion y finanzas normativo/',
                'UNIDAD RED DE BIBLIOTECAS' => 'unidad de red de bibliotecas normativos/',
                'UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS' => 'unidad de procesos tecnicos y administrativos normativos/',
                'UNIDAD DESARROLLO TECNOLOGICO' => 'unidad de desarrollo tecnologico normativos/',
            ];

            while ($row = pg_fetch_array($res)) {
                $num_rows++;
                $id++;
                $archivo = $row['archivo'];
                $unidad = $clave_esc;
                $ruta = $ruta_base . ($rutas_unidad[$unidad] ?? '') . $archivo;

                $tbody .= "<tr>
                    <td>{$id}</td>
                    <td>{$row['nombre']}</td>
                    <td>{$row['asunto']}</td>
                    <td>" . fsalida($row['fec_reg']) . "</td>
                    <td><a href='$ruta' download><i class='fa fa-download text-danger fa-lg'></i></a></td>
                </tr>";
            }
            if ($num_rows == 0) {
                $tbody .= "<tr><td colspan='5' style='text-align:center; color:#888;'>Sin registros</td></tr>";
            }
            $paginacion = paginacion_bootstrap('normativo', $pagina, $total_paginas, $clave);
        } else {
            $tbody = "<tr><td colspan='5' style='text-align:center; color:#888;'>Clave no especificada</td></tr>";
        }
        break;

    default:
        $tbody = "<tr><td colspan='7' style='text-align:center; color:#888;'>Tabla no válida</td></tr>";
        $paginacion = "";
        break;
}

echo json_encode(['tbody' => $tbody, 'paginacion' => $paginacion]);
