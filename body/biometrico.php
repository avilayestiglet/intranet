<?php 
include_once('../header/header.php');
if (empty($_SESSION['usuario'])) {  
    header("location:error.php?mensaje=Usted No posee permisos para entrar a esta pag.&tipoError=UsuarioSinPermiso&area=Funcionarios");
    exit();
}
if ($_GET['cedula'] != $_SESSION['cedula']) {
    header("location:error.php?mensaje=Área solo para usuarios del sistema.&tipoError=AccesoRestringido&area=Biometrico");
    exit();
}
include_once("../config/conexionMySql.php");

$usu = $_SESSION['usuario'];
$conexion = new Conectar();

// --- Consulta principal del usuario:
$cadenaSql = "SELECT * FROM biometrico WHERE cedula = '" . $conexion->conexiondb()->real_escape_string($_GET['cedula']) . "'";
$resource = $conexion->select($cadenaSql);
$row = $resource ? $resource->fetch_assoc() : [];

// Asignar índices con control de existencia
$uno  = isset($row['dbi'])  ? $row['dbi']  : '';
$dos  = isset($row['dgaf']) ? $row['dgaf'] : '';
$tre  = isset($row['dsbt']) ? $row['dsbt'] : '';
$cua  = isset($row['pre'])  ? $row['pre']  : '';
$cin  = isset($row['bpc'])  ? $row['bpc']  : '';
$sei  = isset($row['daf'])  ? $row['daf']  : '';
$sie  = isset($row['dti'])  ? $row['dti']  : '';
$och  = isset($row['dpp'])  ? $row['dpp']  : '';
$nue  = isset($row['ctn'])  ? $row['ctn']  : '';
$die  = isset($row['dgh'])  ? $row['dgh']  : '';
$onc  = isset($row['cah'])  ? $row['cah']  : '';
$doc  = isset($row['cju'])  ? $row['cju']  : '';
$trec = isset($row['aj'])   ? $row['aj']   : '';
$cato = isset($row['lsg'])  ? $row['lsg']  : '';
$quin = isset($row['crb'])  ? $row['crb']  : '';
$yati = isset($row['yati']) ? $row['yati'] : '';

if ($uno == 'S' || $usu == "administrador")  $uno  = 'DIRECCION DE LINEA DE BIBLIOTECAS E INFORMACION';
if ($dos == 'S' || $usu == "administrador")  $dos  = 'DIRECCION DE GESTION ADMINISTRATIVA Y FINANCIERA';
if ($tre == 'S' || $usu == "administrador")  $tre  = 'DIRECCION DE SERVICIOS TECNICOS BIBLIOTECARIOS Y TECNOLOGICOS';
if ($cua == 'S' || $usu == "administrador")  $cua  = 'PRESIDENCIA';
if ($cin == 'S' || $usu == "administrador")  $cin  = 'BIBLIOTECA PUBLICA CENTRAL CECILIO ACOSTA';
if ($sei == 'S' || $usu == "administrador")  $sei  = 'DIRECCION DE LINEA DE ADMINISTRACION Y SERVICIOS';
if ($sie == 'S' || $usu == "administrador")  $sie  = 'DIRECCION DE LINEA DE TECNOLOGIA DE LA INFORMACION';
if ($och == 'S' || $usu == "administrador")  $och  = 'DIRECCION DE LINEA DE PLANIFICACION, ORGANIZACION Y PRESUPUESTO';
if ($nue == 'S' || $usu == "administrador")  $nue  = 'COORDINACION DE AREA TECNICOS Y NORMATIVOS';
if ($die == 'S' || $usu == "administrador")  $die  = 'DIRECCION DE LINEA DE GESTION HUMANA';
if ($onc == 'S' || $usu == "administrador")  $onc  = 'CAJA DE AHORRO';
if ($doc == 'S' || $usu == "administrador")  $doc  = 'CONSULTORIA JURIDICA';
if ($trec == 'S' || $usu == "administrador") $trec = 'AUDITORIA JURIDICA';
if ($cato == 'S' || $usu == "administrador") $cato = 'LOGISTICA Y SERVICIOS GENERALES';
if ($quin == 'S' || $usu == "administrador") $quin = 'COORDINACION DE AREA DE RED DE BIBLIOTECAS';
?>

</head>
<body>
<p>
<script type="text/javascript" src="../js/selector_fecha_puro.js"></script>
<?php 
$srp = "SELECT DISTINCT(uno) FROM biometrico ORDER BY uno"; 
$msrc = $conexion->select($srp);
$queryconsultacargo = "SELECT id, nombre FROM mes ORDER BY id DESC";
$consulta = $conexion->select($queryconsultacargo);
?>
</p>
<p>&nbsp; </p>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-body">
          <div class="row">
              <div class="col-md-12">
                <h3 class="text-center">
                  <strong>Busqueda de Usuarios</strong>
                </h3>
                <br>
              </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <form class='form-horizontal' method='POST' action="../lib/MPDF57/examples/biometrico_pdf.php" target="contenidoVisual">
                <label class='col-md-2 control-label'>Unidad/Direccion</label>
                <div class='col-md-1'>
                  <select id="select" name="select" class="selectpicker" data-live-search="true" data-size="6" data-dropup-auto="false" data-width="200">
                    <option selected="selected">SELECCIONE</option>
                    <?php
                    if ($msrc) {
                        // Para mysqli, $msrc es un mysqli_result
                        while($combo1 = $msrc->fetch_array()) {
                            if ($uno == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($dos == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($tre == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($cua == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($cin == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($sei == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($sie == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($och == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($nue == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($die == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($onc == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($doc == $combo1[0])  echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($trec == $combo1[0]) echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($cato == $combo1[0]) echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($quin == $combo1[0]) echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                            if ($yati == $combo1[0]) echo '<option value="'.$combo1[0].'">'.$combo1[0].' </option>';
                        }
                    }
                    ?>
                  </select>           
                </div>
                <label class='col-md-2 control-label'>Mes</label>
                <div class="col-md-2">
                  <select name='paises' id='paises' onChange='cargaContenido(this.id)' class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="auto">
                    <option selected="selected">SELECCIONE</option>
                    <?php
                    if ($consulta) {
                        while($registro = $consulta->fetch_row()) {
                            echo "<option value='".$registro[0]."'>".$registro[1]."</option>";
                        }
                    }
                    ?>
                  </select>           
                </div>
                <label class='col-md-1 control-label'>Semana</label>
                <div class="col-md-2">
                  <select name="estados" id="estados" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="auto">
                    <option selected="selected">SELECCIONE</option>
                  </select>           
                </div>
                <div class="col-md-1">
                  <button id="boton" name="boton" value="Buscar" type="submit" class="btn btn-other">Buscar</button>
                </div>
              </form>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <br>
              <iframe src="" name="contenidoVisual" width="100%" height="600px" align="center" scrolling="yes" class="error_list"  id="contenido_buscar"></iframe>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<?php
//footer
include_once('../footer/footer.php');
?>