<?php
// Mostrar errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir cabecera y validar sesión de usuario
include_once('../header/header.php');
if(empty($_SESSION['usuario'])){ 	
    header("location:error.php?mensaje=Usted No posee permisos para entrar a esta pag.&tipoError=UsuarioSinPermiso&area=Documentos");
}

// Incluir utilidades y clases necesarias
include_once("../modelo/lib/convertfecha.php"); 
include_once("../lib/validacionEntrada.php"); 
$classconec= new conexion();

// Procesamiento de formulario de subida de archivos
if(comprobarValoresPOST($_POST)){			
    if(isset($_POST["boton"]) && $_POST["boton"] == "guardar"){
        $tipo = $_POST['elemento3'];
        $documentoSel = $_POST['elemento5'];
        $uploaddir = "";

        // Determinar carpeta de destino según tipo y documento
        if ($tipo == 'COMUNICADOS') {
            if ($documentoSel == 'CIRCULARES') {
                $uploaddir = "../doc/comunicados/circulares/";
            } elseif ($documentoSel == 'MEMORANDUM') {
                $uploaddir = "../doc/comunicados/memorandum/";
            } elseif ($documentoSel == 'OFICIO') {
                $uploaddir = "../doc/comunicados/oficio/";
            }
        } elseif ($tipo == 'FORMATOS INSTITUCIONALES') {
            if ($documentoSel == 'AUDITORIA') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/auditorias internas/";
            } elseif ($documentoSel == 'PRESIDENCIA') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/presidencia/";
            } elseif ($documentoSel == 'DIR. GESTION ADM. FIN.') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/direccion de gestion administrativa y financiera/";
            } elseif ($documentoSel == 'UNIDAD RECURSOS HUMANOS') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/unidad de recursos humanos/";
            } elseif ($documentoSel == 'UNIDAD ADMINISTRACION Y FINANZAS') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/unidad de adminitracion y finanzas/";
            } elseif ($documentoSel == 'UNIDAD RED DE BIBLIOTECAS') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/unidad de red de biblioteca/";
            } elseif ($documentoSel == 'UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/unidad de procesos tecnicos y administrativos/";
            } elseif ($documentoSel == 'UNIDAD DESARROLLO TECNOLOGICO') {
                $uploaddir = "../doc/puntodecuenta/formatosinstitucionales/unidadde desarrollo tecnologico/";
            }
        } elseif ($tipo == 'DOCUMENTOS NORMATIVOS') {
            if ($documentoSel == 'AUDITORIA') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/auditoria/";
            } elseif ($documentoSel == 'OFICINA DE ATENCION AL CIUDADANO') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/oficina de atencion al ciudadano/";
            } elseif ($documentoSel == 'PRESIDENCIA') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/presidencia normativo/";
            } elseif ($documentoSel == 'DIR. GESTION ADM. FIN.') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/direccion de gestion administrativa y financiera/";
            } elseif ($documentoSel == 'UNIDAD RECURSOS HUMANOS') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/recursos humano normativo/";
            } elseif ($documentoSel == 'UNIDAD ADMINISTRACION Y FINANZAS') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/unidad de administracion y finanzas normativo/";
            } elseif ($documentoSel == 'UNIDAD PLANIFICACION PRESUPUESTO') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/planificacion y presupuesto normativo/";
            } elseif ($documentoSel == 'UNIDAD RED DE BIBLIOTECAS') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/unidad de red de bibliotecas normativos/";
            } elseif ($documentoSel == 'UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/unidad de procesos tecnicos y administrativos normativos/";
            } elseif ($documentoSel == 'UNIDAD DESARROLLO TECNOLOGICO') {
                $uploaddir = "../doc/puntodecuenta/documentosnormativos/unidad de desarrollo tecnologico/";
            }
        } elseif ($tipo == 'ARCHIVOS VARIOS') {
            $uploaddir = "../doc/archivosvarios/varios/";
        }

        // Validar si se determinó la ruta de guardado
        if ($uploaddir == "") {
            $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span> No se pudo determinar la ruta de guardado. Verifique el tipo y documento.</strong>";
            $exito = FALSE;
        } else {
            // Procesar nombre de archivo y validaciones
            $rawName = basename($_FILES['archivo']['name']);
            $rawName = str_replace("\xC2\xA0", ' ', $rawName);
            $uploadfilename = trim($rawName);
            $uploadfile = $uploaddir.$uploadfilename;
            $error = $_FILES['archivo']['error'];
            $subido = false;
            if(isset($_POST['boton']) && $error==UPLOAD_ERR_OK) {
                // Validar tamaño de archivo (máx 44MB aprox)
                if($_FILES['archivo']['size'] > 46214400) {
                    $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>El archivo debe tener un tamano inferior a 10Kb.</strong>";
                    $exito = FALSE;
                // Permitir espacios, letras con tildes, números, _, -, . y paréntesis
                } elseif(preg_match("/[^\p{L}\p{N}\s_\-\.()\[\]]/u",$uploadfilename)) {
                    $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>El nombre del archivo contiene caracteres no válidos</strong>";
                    $exito = FALSE;
                } else {
                    // Subir archivo si la carpeta existe
                    if (is_dir($uploaddir)) {
                        $subido = copy($_FILES['archivo']['tmp_name'], $uploadfile); 
                        $fecha_actual=date("Y-m-d");
                        $hora_actual=date("H:i:s");
                        // Obtener nuevo ID para el archivo
                        $queryconteo="select max(id) from archivos";
                        $classconteo=$classconec->consulta_lista($queryconteo);
                        $conteo2=pg_fetch_array($classconteo);
                        $indice = ($conteo2[0] == null) ? 1 : $conteo2[0]+1;

                        $estatus='A';

                        // Determinar unidad para registro
                        $unidadCalc = ($tipo === 'ARCHIVOS VARIOS') ? 'VARIOS' : $documentoSel;

                        // Insertar registro en la base de datos
                        $queryregistro="insert into archivos (id,nombre,archivo,asunto,tipo,unidad,fec_reg,hora,estatus,documento,ano) values('".$indice."','".strtoupper($_POST['elemento1'])."','".$uploadfilename."','".strtoupper($_POST['elemento2'])."','".$_POST['elemento3']."','".pg_escape_string($unidadCalc)."','".$fecha_actual."','".$hora_actual."','".$estatus."','".$_POST['elemento5']."','".substr($_POST['elemento6'],0,4)."')";
                        $b=$classconec->envia_registroweb($queryregistro);
                        if (!$b) {
                            $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>Error al guardar en la base de datos: " . pg_last_error() . "</strong>";
                            $exito = FALSE;
                        }
                    } else {
                        $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>La carpeta de destino no existe. Contacte al administrador.</strong>";
                        $exito = FALSE;
                    }
                }
            } 
            // Mensajes de éxito o error
            if($subido) {
                $mensaje = "<strong><span class='glyphicon glyphicon-ok'></span> Archivo Subido Con exito</strong>";
                $exito = TRUE;
            } else if (!isset($mensaje)) {
                $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>SUBIENDO ARCHIVO: Problemas Cargando</strong>";
                $exito = FALSE;
            } 
        }
    }
}else{
    $mensaje = "<strong><span class='glyphicon glyphicon-remove'></span> SUBIENDO ARCHIVO: Datos Incompletos</strong>";
    $exito = FALSE;
}
?>

<head>
    <!-- Carga de estilos y librerías externas -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
@import url("./documentos.css");
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<!-- CONTENEDOR PRINCIPAL -->
<div class="container-fluid" style="position:relative;">
    <!-- Menú lateral de navegación -->
    <div id="menu-lateral">
        <ul class="nav nav-pills nav-stacked">
            <li><a href="#comunicados" data-toggle="tab">Comunicados</a></li>
            <li><a href="#formulariosInst" data-toggle="tab">Formularios Institucionales</a></li>
            <li><a href="#documentosNorm" data-toggle="tab">Documentos Normativos</a></li>
            <li><a href="#archivosVarios" data-toggle="tab">Archivos Varios</a></li>
            <?php if ($_SESSION['nivel'] == 1){?>
            <li><a href="#administrador" data-toggle="tab">Administrador</a></li>
            <?php }?>
        </ul>
    </div>
    <div class="tab-content" style="margin-left:230px;">
   

        <!-- COMUNICADOS -->
        <div class="tab-pane" id="comunicados">
            <div class="titulo-comunicados" style="font-size:2.5em; font-weight:bold; margin-bottom:30px;">Comunicados</div>
            <div class="comunicados-lista">
                <button class="comunicado-btn" data-target="#circulares">
                    <span>Circulares</span>
                    <span style="color: #23607a; font-size: 1em;">haz clic aquí <i class="fa-regular fa-hand-pointer hand-clip"></i></span>
                </button>
                <button class="comunicado-btn" data-target="#memorandum">
                    <span>Memorandum</span>
                    <span style="color: #23607a; font-size: 1em;">haz clic aquí <i class="fa-regular fa-hand-pointer hand-clip"></i></span>
                </button>
                <button class="comunicado-btn" data-target="#oficio">
                    <span>Oficio</span>
                    <span style="color: #23607a; font-size: 1em;">haz clic aquí <i class="fa-regular fa-hand-pointer hand-clip"></i></span>
                </button>
            </div>
            <!-- Circulares -->
            <div id="circulares" class="panel panel-custom comunicado-panel" style="display:none;">
                <div class="panel-heading">Circulares</div>
                <div class="panel-body" style="padding:0;">
                    <table class='table table-custom table-bordered'>
                        <thead>
                            <tr>
                                <th style="width:50px;">ID</th>
                                <th>Nombre</th>
                                <th>Asunto</th>
                                <th>Unidad</th>
                                <th>Fecha</th>
                                <th style="width:70px;">Descargar</th>
                              
                            </tr>
                        </thead>
                        <tbody id="tbody_circulares">
                            <?php
                            $pagina_cir = isset($_GET['pagina_cir']) ? intval($_GET['pagina_cir']) : 1;
                            $por_pagina = 3;
                            $inicio = ($pagina_cir - 1) * $por_pagina;
                            $total_cir = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'CIRCULARES'");
                            $total_cir_rows = pg_fetch_array($total_cir);
                            $total_paginas_cir = ceil($total_cir_rows[0] / $por_pagina);

                            $Resquerycir = $classconec->consulta_lista("SELECT * FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'CIRCULARES' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
                            $id = $inicio;
                            while($mosrescir = pg_fetch_array($Resquerycir)){
                                $id++;
                                $archivo = $mosrescir["archivo"];
                                $ruta = '../doc/comunicados/circulares/' . $archivo;
                                $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                                if ($ext === 'pdf') {
                                    $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='pdf'><embed src='$ruta' type='application/pdf' width='60' height='60'/></a>";
                                } elseif (in_array($ext, ['jpg','jpeg','png','gif'])) {
                                    $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='img'><img src='$ruta' width='60' height='60' style='object-fit:contain;'/></a>";
                                } else {
                                    $icono = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
                                    $preview = $icono;
                                }
                                $enlace = "documentos.pdf.php?tipo=circulares&archivo=" . urlencode($archivo);
                                echo "<tr>
                                    <td>$id</td>
                                    <td>{$mosrescir['nombre']}</td>
                                    <td>{$mosrescir['asunto']}</td>
                                    <td>{$mosrescir['unidad']}</td>
                                    <td>" . fsalida($mosrescir['fec_reg']) . "</td>
                                    <td style='text-align:center;'><a href='$ruta' download><i class='fa fa-download text-danger fa-lg'></i></a></td>
                                   
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <nav id="paginacion_circulares" aria-label="Page navigation example" style="margin:0 0 15px 10px;">
                        <ul class="pagination">
                            <?php
                            $prev = $pagina_cir - 1;
                            $next = $pagina_cir + 1;
                            echo '<li class="page-item'.($pagina_cir <= 1 ? ' disabled' : '').'">
                                <a class="page-link" href="#" aria-label="Previous" onclick="if('.($pagina_cir > 1 ? 'true' : 'false').'){cargarTabla(\'circulares\','.$prev.');} return false;">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>';
                            for($i = 1; $i <= $total_paginas_cir; $i++){
                                $active = ($i == $pagina_cir) ? " active" : "";
                                echo '<li class="page-item'.$active.'"><a class="page-link" href="#" onclick="cargarTabla(\'circulares\','.$i.');return false;">'.$i.'</a></li>';
                            }
                            echo '<li class="page-item'.($pagina_cir >= $total_paginas_cir ? ' disabled' : '').'">
                                <a class="page-link" href="#" aria-label="Next" onclick="if('.($pagina_cir < $total_paginas_cir ? 'true' : 'false').'){cargarTabla(\'circulares\','.$next.');} return false;">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>';
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Memorandum -->
            <div id="memorandum" class="panel panel-custom comunicado-panel" style="display:none;">
                <div class="panel-heading">Memorandum</div>
                <div class="panel-body" style="padding:0;">
                    <table class='table table-custom table-bordered'>
                        <thead>
                            <tr>
                                <th style="width:50px;">ID</th>
                                <th>Nombre</th>
                                <th>Asunto</th>
                                <th>Fecha</th>
                                <th style="width:70px;">Descargar</th>
                                
                            </tr>
                        </thead>
                        <tbody id="tbody_memorandum">
                            <?php
                            $pagina_mem = isset($_GET['pagina_mem']) ? intval($_GET['pagina_mem']) : 1;
                            $por_pagina = 3;
                            $inicio = ($pagina_mem - 1) * $por_pagina;
                            $total_mem = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'MEMORANDUM'");
                            $total_mem_rows = pg_fetch_array($total_mem);
                            $total_paginas_mem = ceil($total_mem_rows[0] / $por_pagina);

                            $Resquerymem = $classconec->consulta_lista("SELECT * FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'MEMORANDUM' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
                            $id = $inicio;
                            while($mosresmem = pg_fetch_array($Resquerymem)){
                                $id++;
                                $archivo = $mosresmem["archivo"];
                                $ruta = '../doc/comunicados/memorandum/' . $archivo;
                                $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                                if ($ext === 'pdf') {
                                    $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='pdf'><embed src='$ruta' type='application/pdf' width='60' height='60'/></a>";
                                } elseif (in_array($ext, ['jpg','jpeg','png','gif'])) {
                                    $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='img'><img src='$ruta' width='60' height='60' style='object-fit:contain;'/></a>";
                                } else {
                                    $icono = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
                                    $preview = $icono;
                                }
                                $enlace = "documentos.pdf.php?tipo=memorandum&archivo=" . urlencode($archivo);
                                echo "<tr>
                                    <td>$id</td>
                                    <td>{$mosresmem['nombre']}</td>
                                    <td>{$mosresmem['asunto']}</td>
                                    <td>{$mosresmem['unidad']}</td>
                                    <td>" . fsalida($mosresmem['fec_reg']) . "</td>
                                    <td style='text-align:center;'><a href='$enlace'><i class='fa fa-download text-danger fa-lg'></i></a></td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <nav id="paginacion_memorandum" aria-label="Page navigation example" style="margin:0 0 15px 10px;">
                        <ul class="pagination">
                            <?php
                            $prev = $pagina_mem - 1;
                            $next = $pagina_mem + 1;
                            echo '<li class="page-item'.($pagina_mem <= 1 ? ' disabled' : '').'">
                                <a class="page-link" href="#" aria-label="Previous" onclick="if('.($pagina_mem > 1 ? 'true' : 'false').'){cargarTabla(\'memorandum\','.$prev.');} return false;">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>';
                            for($i = 1; $i <= $total_paginas_mem; $i++){
                                $active = ($i == $pagina_mem) ? " active" : "";
                                echo '<li class="page-item'.$active.'"><a class="page-link" href="#" onclick="cargarTabla(\'memorandum\','.$i.');return false;">'.$i.'</a></li>';
                            }
                            echo '<li class="page-item'.($pagina_mem >= $total_paginas_mem ? ' disabled' : '').'">
                                <a class="page-link" href="#" aria-label="Next" onclick="if('.($pagina_mem < $total_paginas_mem ? 'true' : 'false').'){cargarTabla(\'memorandum\','.$next.');} return false;">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>';
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Oficio -->
            <div id="oficio" class="panel panel-custom comunicado-panel" style="display:none;">
                <div class="panel-heading">Oficio</div>
                <div class="panel-body" style="padding:0;">
                    <table class='table table-custom table-bordered'>
                        <thead>
                            <tr>
                                <th style="width:50px;">ID</th>
                                <th>Nombre</th>
                                <th>Asunto</th>
                                <th>Unidad</th>
                                <th>Fecha</th>
                                <th style="width:70px;">Descargar</th>
                               
                            </tr>
                        </thead>
                        <tbody id="tbody_oficio">
                            <?php
                            $pagina_ofi = isset($_GET['pagina_ofi']) ? intval($_GET['pagina_ofi']) : 1;
                            $por_pagina = 3;
                            $inicio = ($pagina_ofi - 1) * $por_pagina;
                            $total_ofi = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'OFICIO'");
                            $total_ofi_rows = pg_fetch_array($total_ofi);
                            $total_paginas_ofi = ceil($total_ofi_rows[0] / $por_pagina);

                            $Resqueryofi = $classconec->consulta_lista("SELECT * FROM archivos WHERE tipo = 'COMUNICADOS' AND documento = 'OFICIO' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
                            $id = $inicio;
                            while($mosresofi = pg_fetch_array($Resqueryofi)){
                                $id++;
                                $archivo = $mosresofi["archivo"];
                                $ruta = '../doc/comunicados/oficio/' . $archivo;
                                $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                                if ($ext === 'pdf') {
                                    $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='pdf'><embed src='$ruta' type='application/pdf' width='60' height='60'/></a>";
                                } elseif (in_array($ext, ['jpg','jpeg','png','gif'])) {
                                    $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='img'><img src='$ruta' width='60' height='60' style='object-fit:contain;'/></a>";
                                } else {
                                    $icono = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
                                    $preview = $icono;
                                }
                                $enlace = "documentos.pdf.php?tipo=oficio&archivo=" . urlencode($archivo);
                                echo "<tr>
                                    <td>$id</td>
                                    <td>{$mosresofi['nombre']}</td>
                                    <td>{$mosresofi['asunto']}</td>
                                    <td>{$mosresofi['unidad']}</td>
                                    <td>" . fsalida($mosresofi['fec_reg']) . "</td>
                                    <td style='text-align:center;'><a href='$ruta' download><i class='fa fa-download text-danger fa-lg'></i></a></td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <nav id="paginacion_oficio" aria-label="Page navigation example" style="margin:0 0 15px 10px;">
                        <ul class="pagination">
                            <?php
                            $prev = $pagina_ofi - 1;
                            $next = $pagina_ofi + 1;
                            echo '<li class="page-item'.($pagina_ofi <= 1 ? ' disabled' : '').'">
                                <a class="page-link" href="#" aria-label="Previous" onclick="if('.($pagina_ofi > 1 ? 'true' : 'false').'){cargarTabla(\'oficio\','.$prev.');} return false;">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>';
                            for($i = 1; $i <= $total_paginas_ofi; $i++){
                                $active = ($i == $pagina_ofi) ? " active" : "";
                                echo '<li class="page-item'.$active.'"><a class="page-link" href="#" onclick="cargarTabla(\'oficio\','.$i.');return false;">'.$i.'</a></li>';
                            }
                            echo '<li class="page-item'.($pagina_ofi >= $total_paginas_ofi ? ' disabled' : '').'">
                                <a class="page-link" href="#" aria-label="Next" onclick="if('.($pagina_ofi < $total_paginas_ofi ? 'true' : 'false').'){cargarTabla(\'oficio\','.$next.');} return false;">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>';
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!-- FORMULARIOS INSTITUCIONALES -->
        <div class="tab-pane" id="formulariosInst">
            <div class="titulo-comunicados" style="font-size:2.5em; font-weight:bold; margin-bottom:30px;">Formularios Institucionales</div>
            <div class="formularios-lista">
                <?php
                $unidades = [
                    "AUDITORIA" => "Auditoría Interna",
                    "PRESIDENCIA" => "Presidencia",
                    "DIR. GESTION ADM. FIN." => "Dirección de Gestión Administrativa y Financiera",
                    "UNIDAD RECURSOS HUMANOS" => "Unidad de Recursos Humanos",
                    "UNIDAD ADMINISTRACION Y FINANZAS" => "Unidad de Administración y Finanzas",
                    "UNIDAD RED DE BIBLIOTECAS" => "Unidad de Red de Bibliotecas",
                    "UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS" => "Unidad de Procesos Técnicos y Administrativos",
                    "UNIDAD DESARROLLO TECNOLOGICO" => "Unidad de Desarrollo Tecnológico"
                ];
                foreach ($unidades as $clave => $nombre) {
                    $id_panel = 'form_' . preg_replace('/[^A-Za-z0-9_]/', '_', $clave);
                    echo "<button class='formulario-btn comunicado-btn' data-target='#$id_panel'><span>$nombre</span><span style='color: #23607a; font-size: 1em;'>haz clic aquí <i class='fa-regular fa-hand-pointer hand-clip'></i></span></button>";
                }
                ?>
            </div>
            <?php
            foreach ($unidades as $clave => $nombre) {
                $id_panel = 'form_' . preg_replace('/[^A-Za-z0-9_]/', '_', $clave);
                echo "<div id='$id_panel' class='panel panel-custom comunicado-panel' style='display:none;'>
                        <div class='panel-heading'>$nombre</div>
                        <div class='panel-body' style='padding:0;'>
                            <table class='table table-custom table-bordered'>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Asunto</th>
                                        <th>Fecha</th>
                                        <th>Descargar</th>
                                      
                                    </tr>
                                </thead>
                                <tbody id='tbody_formulario_".preg_replace('/[^A-Za-z0-9_]/', '_', $clave)."'>";
                $pagina_form = isset($_GET['pagina_form_'.$clave]) ? intval($_GET['pagina_form_'.$clave]) : 1;
                $por_pagina = 3;
                $inicio = ($pagina_form - 1) * $por_pagina;
                $total_form = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE unidad = '$clave' AND tipo = 'FORMATOS INSTITUCIONALES'");
                $total_form_rows = pg_fetch_array($total_form);
                $total_paginas_form = ceil($total_form_rows[0] / $por_pagina);

                $res = $classconec->consulta_lista("SELECT * FROM archivos WHERE unidad = '$clave' AND tipo = 'FORMATOS INSTITUCIONALES' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
                $id = $inicio;
                $num_rows = 0;
                while($row = pg_fetch_array($res)){
                    $num_rows++;
                    $id++;
                    $archivo = $row['archivo'];
                    // Rutas específicas por unidad para FORMULARIOS INSTITUCIONALES
                    if ($clave == 'AUDITORIA') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/auditorias internas/" . $archivo;
                    } elseif ($clave == 'DIR. GESTION ADM. FIN.') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/direccion de gestion administrativa y financiera/" . $archivo;
                    } elseif ($clave == 'OFICINA DE ATENCION AL CIUDADANO') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/oficina de atecion al ciudadano/" . $archivo;
                    } elseif ($clave == 'PRESIDENCIA') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/presidencia/" . $archivo;
                    } elseif ($clave == 'UNIDAD RECURSOS HUMANOS') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/unidad de recursos humanos/" . $archivo;
                    } elseif ($clave == 'UNIDAD ADMINISTRACION Y FINANZAS') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/unidad de adminitracion y finanzas/" . $archivo;
                    } elseif ($clave == 'UNIDAD RED DE BIBLIOTECAS') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/unidad de red de biblioteca/" . $archivo;
                    } elseif ($clave == 'UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/unidad de procesos tecnicos y administrativos/" . $archivo;
                    } elseif ($clave == 'UNIDAD DESARROLLO TECNOLOGICO') {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/unidadde desarrollo tecnologico/" . $archivo;
                    } else {
                        $ruta = "../doc/puntodecuenta/formatosinstitucionales/" . $archivo;
                    }
                    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                    if ($ext === 'pdf') {
                        $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='pdf'><embed src='$ruta' type='application/pdf' width='60' height='60'/></a>";
                    } elseif (in_array($ext, ['jpg','jpeg','png','gif'])) {
                        $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='img'><img src='$ruta' width='60' height='60' style='object-fit:contain;'/></a>";
                    } else {
                        $preview = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
                    }
                    echo "<tr>
                        <td>{$id}</td>
                        <td>{$row['nombre']}</td>
                        <td>{$row['asunto']}</td>
                        <td>{$row['fec_reg']}</td>
                        <td><a href='$ruta' download><i class='fa fa-download text-danger fa-lg'></i></a></td>
                    </tr>";
                }
                if ($num_rows == 0) {
                    echo "<tr><td colspan='6' style='text-align:center; color:#888;'>Sin registros</td></tr>";
                }
                echo "      </tbody>
                            </table>
                            <nav id='paginacion_formulario_".preg_replace('/[^A-Za-z0-9_]/', '_', $clave)."' aria-label='Page navigation example'>
                                <ul class='pagination'>";
                $prev = $pagina_form - 1;
                $next = $pagina_form + 1;
                echo '<li class="page-item'.($pagina_form <= 1 ? ' disabled' : '').'">
                    <a class="page-link" href="#" aria-label="Previous" onclick="if('.($pagina_form > 1 ? 'true' : 'false').'){cargarTabla(\'formulario\','.$prev.',\''.htmlspecialchars($clave,ENT_QUOTES).'\');} return false;">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>';
                for($i = 1; $i <= $total_paginas_form; $i++){
                    $active = ($i == $pagina_form) ? " active" : "";
                    echo '<li class="page-item'.$active.'"><a class="page-link" href="#" onclick="cargarTabla(\'formulario\','.$i.',\''.htmlspecialchars($clave,ENT_QUOTES).'\');return false;">'.$i.'</a></li>';
                }
                echo '<li class="page-item'.($pagina_form >= $total_paginas_form ? ' disabled' : '').'">
                    <a class="page-link" href="#" aria-label="Next" onclick="if('.($pagina_form < $total_paginas_form ? 'true' : 'false').'){cargarTabla(\'formulario\','.$next.',\''.htmlspecialchars($clave,ENT_QUOTES).'\');} return false;">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>';
                echo "          </ul>
                            </nav>
                        </div>
                      </div>";
            }
            ?>
        </div>

        <!-- DOCUMENTOS NORMATIVOS -->
        <div class="tab-pane" id="documentosNorm">
            <div class="titulo-comunicados" style="font-size:2.5em; font-weight:bold; margin-bottom:30px;">Documentos Normativos</div>
            <div class="normativos-lista">
                <?php
                $unidadesNorm = [
                    "AUDITORIA" => "Auditoría Interna ",
                    "OFICINA DE ATENCION AL CIUDADANO" => "Oficina de Atención al Ciudadano",
                    "PRESIDENCIA" => "Presidencia",
                    "DIR. GESTION ADM. FIN." => "Dirección de Gestión Administrativa y Financiera",
                    "UNIDAD RECURSOS HUMANOS" => "Unidad de Recursos Humanos",
                    "UNIDAD ADMINISTRACION Y FINANZAS" => "Unidad de Administración y Finanzas",
                    "UNIDAD PLANIFICACION PRESUPUESTO" => "Planificación y Presupuesto",
                    "UNIDAD RED DE BIBLIOTECAS" => "Unidad de Red de Bibliotecas",
                    "UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS" => "Unidad de Procesos Técnicos y Administrativos",
                    "UNIDAD DESARROLLO TECNOLOGICO" => "Unidad de Desarrollo Tecnológico"
                ];
                foreach ($unidadesNorm as $clave => $nombre) {
                    $id_panel = 'norm_' . preg_replace('/[^A-Za-z0-9_]/', '_', $clave);
                    echo "<button class='normativo-btn comunicado-btn' data-target='#$id_panel'><span>$nombre</span><span style='color: #23607a; font-size: 1em;'>haz clic aquí <i class='fa-regular fa-hand-pointer hand-clip'></i></span></button>";
                }
                ?>
            </div>
            <?php
            foreach ($unidadesNorm as $clave => $nombre) {
                $id_panel = 'norm_' . preg_replace('/[^A-Za-z0-9_]/', '_', $clave);
                echo "<div id='$id_panel' class='panel panel-custom comunicado-panel' style='display:none;'>
                        <div class='panel-heading'>$nombre</div>
                        <div class='panel-body' style='padding:0;'>
                            <table class='table table-custom table-bordered'>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Asunto</th>
                                        <th>Fecha</th>
                                        <th>Descargar</th>
                                      
                                    </tr>
                                </thead>
                                <tbody id='tbody_normativo_".preg_replace('/[^A-Za-z0-9_]/', '_', $clave)."'>";
                $pagina_norm = isset($_GET['pagina_norm_'.$clave]) ? intval($_GET['pagina_norm_'.$clave]) : 1;
                $por_pagina = 3;
                $inicio = ($pagina_norm - 1) * $por_pagina;
                $total_norm = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE unidad = '$clave' AND tipo = 'DOCUMENTOS NORMATIVOS'");
                $total_norm_rows = pg_fetch_array($total_norm);
                $total_paginas_norm = ceil($total_norm_rows[0] / $por_pagina);

                $res = $classconec->consulta_lista("SELECT * FROM archivos WHERE unidad = '$clave' AND tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
                $id = $inicio;
                $num_rows = 0;
                while($row = pg_fetch_array($res)){
                    $num_rows++;
                    $id++;
                    $archivo = $row['archivo'];
                    // Rutas específicas por unidad
                    if ($clave == 'AUDITORIA') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/auditoria/" . $archivo;
                    } elseif ($clave == 'DIR. GESTION ADM. FIN.') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/direccion de gestion administrativa y financiera/" . $archivo;
                    } elseif ($clave == 'OFICINA DE ATENCION AL CIUDADANO') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/oficina de atencion al ciudadano/" . $archivo;
                    } elseif ($clave == 'UNIDAD PLANIFICACION PRESUPUESTO') {
                       $ruta = "../doc/puntodecuenta/documentosnormativos/planificacion y presupuesto normativo/" . $archivo;
                    } elseif ($clave == 'PRESIDENCIA') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/presidencia normativo/" . $archivo;
                    } elseif ($clave == 'UNIDAD RECURSOS HUMANOS') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/recursos humano normativo/" . $archivo;
                    } elseif ($clave == 'UNIDAD ADMINISTRACION Y FINANZAS') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/unidad de administracion y finanzas normativo/" . $archivo;
                    } elseif ($clave == 'UNIDAD RED DE BIBLIOTECAS') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/unidad de red de bibliotecas normativos/" . $archivo;
                    } elseif ($clave == 'UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/unidad de procesos tecnicos y administrativos normativos/" . $archivo;
                    } elseif ($clave == 'UNIDAD DESARROLLO TECNOLOGICO') {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/unidad de desarrollo tecnologico/" . $archivo;
                    } else {
                        $ruta = "../doc/puntodecuenta/documentosnormativos/" . $archivo;
                    }
                    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                    if ($ext === 'pdf') {
                        $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='pdf'><embed src='$ruta' type='application/pdf' width='60' height='60'/></a>";
                    } elseif (in_array($ext, ['jpg','jpeg','png','gif'])) {
                        $preview = "<a href='#' class='vista-previa' data-archivo='$ruta' data-tipo='img'><img src='$ruta' width='60' height='60' style='object-fit:contain;'/></a>";
                    } else {
                        $preview = "<i class='fa fa-file-word-o text-primary fa-lg'></i>";
                    }
                    echo "<tr>
                        <td>{$id}</td>
                        <td>{$row['nombre']}</td>
                        <td>{$row['asunto']}</td>
                        <td>{$row['fec_reg']}</td>
                        <td><a href='$ruta' download><i class='fa fa-download text-danger fa-lg'></i></a></td>
                    </tr>";
                }
                if ($num_rows == 0) {
                    echo "<tr><td colspan='6' style='text-align:center; color:#888;'>Sin registros</td></tr>";
                }
                echo "      </tbody>
                            </table>
                            <nav id='paginacion_normativo_".preg_replace('/[^A-Za-z0-9_]/', '_', $clave)."' aria-label='Page navigation example'>
                                <ul class='pagination'>";
                $prev = $pagina_norm - 1;
                $next = $pagina_norm + 1;
                echo '<li class="page-item'.($pagina_norm <= 1 ? ' disabled' : '').'">
                    <a class="page-link" href="#" aria-label="Previous" onclick="if('.($pagina_norm > 1 ? 'true' : 'false').'){cargarTabla(\'normativo\','.$prev.',\''.htmlspecialchars($clave,ENT_QUOTES).'\');} return false;">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>';
                for($i = 1; $i <= $total_paginas_norm; $i++){
                    $active = ($i == $pagina_norm) ? " active" : "";
                    echo '<li class="page-item'.$active.'"><a class="page-link" href="#" onclick="cargarTabla(\'normativo\','.$i.',\''.htmlspecialchars($clave,ENT_QUOTES).'\');return false;">'.$i.'</a></li>';
                }
                echo '<li class="page-item'.($pagina_norm >= $total_paginas_norm ? ' disabled' : '').'">
                    <a class="page-link" href="#" aria-label="Next" onclick="if('.($pagina_norm < $total_paginas_norm ? 'true' : 'false').'){cargarTabla(\'normativo\','.$next.',\''.htmlspecialchars($clave,ENT_QUOTES).'\');} return false;">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>';
                echo "          </ul>
                            </nav>
                        </div>
                      </div>";
            }
            ?>
        </div>

        <!-- ARCHIVOS VARIOS -->
        <div class="tab-pane" id="archivosVarios">
            <div class="titulo-comunicados" style="font-size:2.5em; font-weight:bold; margin-bottom:30px;">Archivos Varios</div>
            <div class="archivosvarios-lista">
                <button class="archivo-btn comunicado-btn" data-target="#panel_archivos_varios">
                    <span>Archivos Varios</span>
                    <span style="color: #23607a; font-size: 1em;">haz clic aquí <i class="fa-regular fa-hand-pointer hand-clip"></i></span>
                </button>
            </div>
            <div id="panel_archivos_varios" class="panel panel-custom comunicado-panel" style="display:none;">
                <div class='panel-heading'><strong>Archivos Varios</strong></div>
                <div class='panel-body'>
                    <table class='table table-custom table-bordered'>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Asunto</th>
                                <th>Unidad</th>
                                <th>Fecha</th>
                                <th>Descargar</th>
                               
                            </tr>
                        </thead>
                        <tbody id="tbody_varios">
                            <?php
                            $pagina_varios = isset($_GET['pagina_varios']) ? intval($_GET['pagina_varios']) : 1;
                            $por_pagina = 3;
                            $inicio = ($pagina_varios - 1) * $por_pagina;
                            $total_varios = $classconec->consulta_lista("SELECT COUNT(*) FROM archivos WHERE tipo = 'ARCHIVOS VARIOS'");
                            $total_varios_rows = pg_fetch_array($total_varios);
                            $total_paginas_varios = ceil($total_varios_rows[0] / $por_pagina);

                            $res = $classconec->consulta_lista("SELECT * FROM archivos WHERE tipo = 'ARCHIVOS VARIOS' ORDER BY fec_reg DESC LIMIT $por_pagina OFFSET $inicio");
                            $id = $inicio;
                            while($row = pg_fetch_array($res)){
                                $id++;
                                $archivo = $row['archivo'];
                                // Intenta primero con el nombre exacto
                                $ruta = "../doc/archivosvarios/varios/" . $archivo;
                                // Si el archivo no existe, intenta con guiones bajos
                                if (!file_exists($ruta)) {
                                    $archivo_con_piso = str_replace(' ', '_', $archivo);
                                    $ruta = "../doc/archivosvarios/varios/" . $archivo_con_piso;
                                }
                                $nombre_archivo_url = rawurlencode(basename($ruta));
                                $ruta_url = "../doc/archivosvarios/varios/" . $nombre_archivo_url;

                                if (file_exists($ruta)) {
                                    $enlace = "<a href='$ruta_url' download><i class='fa fa-download text-danger fa-lg'></i></a>";
                                } else {
                                    $enlace = "<span style='color:#888;'>No disponible</span>";
                                }

                                echo "<tr>
                                    <td>{$id}</td>
                                    <td>{$row['nombre']}</td>
                                    <td>{$row['asunto']}</td>
                                    <td>{$row['unidad']}</td>
                                    <td>{$row['fec_reg']}</td>
                                    <td>$enlace</td>

                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <nav id="paginacion_varios" aria-label="Page navigation example">
    <ul class="pagination">
        <?php
        $prev = $pagina_varios - 1;
        $next = $pagina_varios + 1;
        echo '<li class="page-item'.($pagina_varios <= 1 ? ' disabled' : '').'">
            <a class="page-link" href="#" aria-label="Previous" onclick="if('.($pagina_varios > 1 ? 'true' : 'false').'){cargarTabla(\'varios\','.$prev.',\'\',\'tbody_varios\',\'paginacion_varios\');} return false;">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>';
        for($i = 1; $i <= $total_paginas_varios; $i++){
            $active = ($i == $pagina_varios) ? " active" : "";
            echo '<li class="page-item'.$active.'"><a class="page-link" href="#" onclick="cargarTabla(\'varios\','.$i.',\'\',\'tbody_varios\',\'paginacion_varios\');return false;">'.$i.'</a></li>';
        }
        echo '<li class="page-item'.($pagina_varios >= $total_paginas_varios ? ' disabled' : '').'">
            <a class="page-link" href="#" aria-label="Next" onclick="if('.($pagina_varios < $total_paginas_varios ? 'true' : 'false').'){cargarTabla(\'varios\','.$next.',\'\',\'tbody_varios\',\'paginacion_varios\');} return false;">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>';
        ?>
    </ul>
</nav>
                </div>
            </div>
        </div>

        <!-- ADMINISTRADOR -->
        <?php if ($_SESSION['nivel'] == 1){?>
        <div class="tab-pane" id="administrador">
            <div class="titulo-comunicados" style="font-size:2.5em; font-weight:bold; margin-bottom:30px;">Administrador</div>
            <div class="admin-lista">
                <button class="admin-btn comunicado-btn" data-target="#panel_admin_form">
                    <span>Subir Documento</span>
                    <span style="color: #23607a; font-size: 1em;">haz clic aquí <i class="fa-regular fa-hand-pointer hand-clip"></i></span>
                </button>
            </div>
            <div id="panel_admin_form" class="panel panel-custom comunicado-panel" style="display:none;">
                <div class="panel-heading"><strong>Subir Documento</strong></div>
                <div class="panel-body">
                    <!-- Formulario de subida de archivos -->
                    <form class='form' method='POST' enctype="multipart/form-data">
                        <div class="col-md-5 column">
                            <div class="form-group">
                                <label>Nombre del Archivo</label>
                                <input name="elemento1" id="elemento1" class="form-control" type="text"/>
                            </div>
                            <div class="form-group">
                                <input type="file" id="archivo" name="archivo"/>
                            </div>
                            <div class="form-group">
                                <label>Asunto</label>
                                <textarea name="elemento2" id="elemento2" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Año de Publicacion</label>
                                <input type="date" id="elemento6" name="elemento6" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-5 column">
                            <div class="form-group">
                                <label>Tipo</label>
                                <select name="elemento3" id="elemento3" class="form-control">
                                    <option value="">SELECCIONE</option>
                                    <option value="ARCHIVOS VARIOS">ARCHIVOS VARIOS</option>
                                    <option value="COMUNICADOS">COMUNICADOS</option>
                                    <option value="FORMATOS INSTITUCIONALES">FORMATOS INSTITUCIONALES</option>
                                    <option value="DOCUMENTOS NORMATIVOS">DOCUMENTOS NORMATIVOS</option>
                                </select> 					
                            </div>
                            <div class="form-group">
                                <label>Documento</label>
                                <select name="elemento5" id="elemento5" class="form-control">
                                    <option value="">SELECCIONE</option>
                                </select> 					
                            </div>
                            <div class="form-group">
                                <label>Subir Documento</label><br>
                                <button type="submit" class="btn btn-other" id="boton-subir-archivo" name="boton" value="guardar"><i class="fa fa-upload fa-lg"></i> Subir</button>
                            </div>
                        </div>									        
                        <input type="hidden" name="niv" id="niv" value="<?php echo $_SESSION['nivel']; ?>" />
                        <input type="hidden" name="ced" id="ced" value="<?php echo $_SESSION['cedula']; ?>" />
                    </form>
                    <!-- Mensaje de éxito o error al subir archivo -->
                    <?php if (isset($mensaje)) { ?>
                        <div class="alert <?php echo ($exito ? 'alert-success' : 'alert-danger'); ?>" style="margin-top:10px;">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>

<!-- SCRIPTS DE INTERACCIÓN Y VISTA PREVIA -->
<script>
$(function(){
    // Oculta todos los paneles al inicio
    $('.comunicado-panel').hide();
    // Muestra el panel correspondiente al hacer clic en el botón
    $('.comunicado-btn').on('click', function(){
        var target = $(this).data('target');
        $('.comunicado-panel').hide();
        $(target).fadeIn(200);
        $('html,body').animate({scrollTop: $(target).offset().top-80}, 400);
    });

    
});

// Función para paginación AJAX de tablas
function cargarTabla(tabla, pagina, clave = '', idTbody = '', idPaginacion = '') {
    $.ajax({
        url: 'ajax_documentos.php',
        type: 'POST',
        data: { tabla: tabla, pagina: pagina, clave: clave },
        dataType: 'json',
        success: function(response) {
            if(idTbody) $('#' + idTbody).html(response.tbody);
            if(idPaginacion) $('#' + idPaginacion).html(response.paginacion);
        },
        error: function() {
            alert('Error al cargar datos');
        }
    });
}

// Opciones de documentos por tipo para el formulario de subida
const documentosPorTipo = {
    "COMUNICADOS": ["CIRCULARES", "MEMORANDUM", "OFICIO" ],
    "FORMATOS INSTITUCIONALES": [
        "AUDITORIA",
        "PRESIDENCIA",
        "DIR. GESTION ADM. FIN.",
        "UNIDAD RECURSOS HUMANOS",
        "UNIDAD ADMINISTRACION Y FINANZAS",
        "UNIDAD RED DE BIBLIOTECAS",
        "UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS",
        "UNIDAD DESARROLLO TECNOLOGICO"
    ],
    "DOCUMENTOS NORMATIVOS": [
        "AUDITORIA",
        "OFICINA DE ATENCION AL CIUDADANO",
        "PRESIDENCIA",
        "DIR. GESTION ADM. FIN.",
        "UNIDAD RECURSOS HUMANOS",
        "UNIDAD ADMINISTRACION Y FINANZAS",
        "UNIDAD PLANIFICACION PRESUPUESTO",
        "UNIDAD RED DE BIBLIOTECAS",
        "UNIDAD PROCESOS TECNICOS Y ADMINITRATIVOS",
        "UNIDAD DESARROLLO TECNOLOGICO"
    ],
    "ARCHIVOS VARIOS": ["VARIOS"],
};

// Actualiza las opciones del select de documento según el tipo seleccionado
$('#elemento3').on('change', function() {
    var tipo = $(this).val();
    var $documento = $('#elemento5');
    $documento.empty();
    $documento.append('<option value="">SELECCIONE</option>');
    if(documentosPorTipo[tipo]) {
        documentosPorTipo[tipo].forEach(function(doc) {
            $documento.append('<option value="'+doc+'">'+doc+'</option>');
        });
    }
});
</script>

<!-- FOOTER FIJO -->
<footer style="width:100%; background:#1a2336; color:#fff; text-align:center; padding:10px 0; position:fixed; left:0; bottom:0; z-index:999;">
    <span style="font-weight:bold;">
        Copyleft 2012 Licencia Pública: GNU/GPL - Decreto 3.390 | Instituto Autónomo de Bibliotecas e Información de Miranda
    </span>
</footer>