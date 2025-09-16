<?php 
  include_once('../header/header.php');
  if(empty($_SESSION['usuario'])){  
    header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
  }
  if($_GET['cedula'] != $_SESSION['cedula']){
    header("location:error.php?mensaje="."Área solo para usuarios del sistema."."&tipoError="."AccesoRestringido"."&area="."Biometrico");
  }
  include_once("../config/conexionMySql.php");

  $usu=$_SESSION['usuario'];
  $conexionPg= new conexion();

  $cadenaSql="select * from biometrico where cedula = '".$_GET['cedula']."'"; 
  $resource=$conexionPg->consulta_lista($cadenaSql);
  $row = pg_fetch_assoc($resource);

  $uno=$row['dbi'];
  $dos=$row['dgaf']; 
  $tre=$row['dsbt']; 
  $cua=$row['pre']; 
  $cin=$row['bpc']; 
  $sei=$row['daf']; 
  $sie=$row['dti']; 
  $och=$row['dpp']; 
  $nue=$row['ctn']; 
  $die=$row['dgh']; 
  $onc=$row['cah']; 
  $doc=$row['cju']; 
  $trec=$row['aj']; 
  $cato=$row['lsg']; 
  $quin=$row['crb']; 

  if($uno == 'S' or $usu == "administrador" ) {
    $uno='DIRECCION DE LINEA DE BIBLIOTECAS E INFORMACION';
  }
  if($dos == 'S' or $usu == "administrador") {
    $dos='DIRECCION DE GESTION ADMINISTRATIVA Y FINANCIERA';
  }
  if($tre == 'S' or $usu == "administrador") {
    $tre='DIRECCION DE SERVICIOS TECNICOS BIBLIOTECARIOS Y TECNOLOGICOS';
  }
  if($cua == 'S' or $usu == "administrador") {
    $cua='PRESIDENCIA';
  }
  if($cin == 'S' or $usu == "administrador") {
    $cin='BIBLIOTECA PUBLICA CENTRAL CECILIO ACOSTA';
  }
  if($sei == 'S' or $usu == "administrador") {
    $sei='DIRECCION DE LINEA DE ADMINISTRACION Y SERVICIOS';
  }
  if($sie == 'S' or $usu == "administrador") {
    $sie='DIRECCION DE LINEA DE TECNOLOGIA DE LA INFORMACION';
  }
  if($och == 'S' or $usu == "administrador") {
    $och='DIRECCION DE LINEA DE PLANIFICACION, ORGANIZACION Y PRESUPUESTO';
  }
  if($nue == 'S' or $usu == "administrador") {
    $nue='COORDINACION DE AREA TECNICOS Y NORMATIVOS';
      }
  if($die == 'S' or $usu == "administrador") {
    $die='DIRECCION DE LINEA DE GESTION HUMANA';
  }
  if($onc == 'S' or $usu == "administrador") {
    $onc='CAJA DE AHORRO';
  }
  if($doc == 'S' or $usu == "administrador") {
    $doc='CONSULTORIA JURIDICA';
  }
  if($trec == 'S' or $usu == "administrador") {
    $trec='AUDITORIA JURIDICA';
  } 
  if($cato == 'S' or $usu == "administrador") {
    $cato='LOGISTICA Y SERVICIOS GENERALES';
  } 
  if ($quin == 'S' or $usu == "administrador") {
    $quin='COORDINACION DE AREA DE RED DE BIBLIOTECAS';
  } 
?>
</head>

<body>
<p>
  <script type="text/javascript" src="../js/selector_fecha_puro.js"></script>
  <?php 
  $in= new Conectar();
  $srp="select DISTINCT(uno) from biometrico order by uno"; 
  $msrc=$in->select($srp);
  $queryconsultacargo="select id, nombre from mes order by id desc";
  $consulta=$conexionPg->consulta_lista($queryconsultacargo);
  $combo1=mysql_fetch_array($msrc);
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
                          while ($combo1=mysql_fetch_array($msrc)){ 
                            if ($uno == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($dos == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($tre == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($cua == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($cin == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($sei == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($sie == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($och == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($nue == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($die == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($onc == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($doc == $combo1['0']){  echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($trec == $combo1['0']){ echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($cato == $combo1['0']){ echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($quin == $combo1['0']){ echo '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                            if ($yati == $combo1['0']){ print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
                          }
                        ?>
                      </select>           
                    </div>
                  <label class='col-md-2 control-label'>Mes</label>
                  <div class="col-md-2">
                      <select name='paises' id='paises' onChange='cargaContenido(this.id)' class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="auto">
                        <option selected="selected">SELECCIONE</option>
                        <?php
                          while($registro=pg_fetch_row($consulta)){
                            echo "<option value='".$registro[0]."'>".$registro[1]."</option>";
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
                    <iframe src="" name="contenidoVisual" width="100%" height="600px" align="center" scrolling=yes class="error_list"  id="contenido_buscar"></iframe>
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

