 <style type="text/css">
<!--
@import url("../../css/table-utils.css");
@import url("../../css/main.css");
.Estilo1 {font-size: 10px}
.Estilo2 {font-size: 14px}
body {
	background-image: url(../images/fondo_login.png);
	background-repeat: repeat-x;
}

-->
 </style>

  <table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
    <!--<tr class="tablaformulario"> 
            <th colspan="7"> 
              <div align="center" class="titulodivision"> Usuarios </div></th> 
        </tr> -->
        <tr class="tablaformulario"> 
            <th colspan="7"> 
                <div align="center" class="titulo_planilla">Validar Constancia de Trabajo / Recibo de Pago</div></th> 
        </tr> 
   </thead>
    <tr class="tablaformulario">
      <th width="44%"><div align="right">C&oacute;digo:</div></th>
      <td width="16%">
        <div align="left">
          <input name="textfield" type="text" size="30" maxlength="14" id="textfield">
        </div></td>
      <td width="1%">&nbsp;</td>
      <td width="39%"><input name="Buscar" type="submit" id="Buscar" value="Buscar" /></td>
    </tr> 
   <!-- <tr>
      <th colspan="7"> 
              <div align="center" ></div></th>
    </tr>-->
</table> 
    <table cellpadding='1' cellspacing='2' class='list' width='98%'> 
  
  <tbody>
    <tr class="titulodivision"> 
     
      <td width="8%" align="center" class='header'>CEDULA</td> 
      <td width="16%" align="center" class='header'>FECHA</td> 
      <td width="16%" align="center" class='header'>CODIGO</td> 
      <td width="14%" align="center" class='header'>ACCIONES</td> 
    </tr> 
  
  <tbody> 
<?php if (isset($_POST['Buscar'])) {
require("../../lib/convertfecha.php");
require("../../config/class_funciones.php");
$classconec= new conexion();
$textfield=$_POST['textfield'];
$codigo=strlen($textfield);
$busq=($_REQUEST['bus']);
$cedula=$_REQUEST['codemp'];

$fe5=date(m); 
if ($fe5=="01") $fe5="1";
if ($fe5=="02") $fe5="2";
if ($fe5=="03") $fe5="3";
if ($fe5=="04") $fe5="4";
if ($fe5=="05") $fe5="5";
if ($fe5=="06") $fe5="6";
if ($fe5=="07") $fe5="7";
if ($fe5=="08") $fe5="8";
if ($fe5=="09") $fe5="9";
if ($fe5=="10") $fe5="10";
if ($fe5=="11") $fe5="11";
if ($fe5=="12") $fe5="12";

if($fe5==$fe5){

$fe6=$fe5+ 6;}

$fe7=$fe6; 
if ($fe6=="07") $fe7="07";
if ($fe6=="08") $fe7="08";
if ($fe6=="09") $fe7="09";
if ($fe6=="10") $fe7="10";
if ($fe6=="11") $fe7="11";
if ($fe6=="12") $fe7="12";
if ($fe6=="13") $fe7="01";
if ($fe6=="14") $fe7="02";
if ($fe6=="15") $fe7="03";
if ($fe6=="16") $fe7="04";
if ($fe6=="17") $fe7="05";
if ($fe6=="18") $fe7="06";


$fe4=date(Y);
$dianom=0; 
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;
if ($fe4==date(Y)) $dianom=date(Y)+1;

$fe=date(Y."-".m."-".d);
$fe2=date(d);
$fechnom=$dianom."-".$fe7."-".$fe2;

if ($codigo > 0) {
$queryconsultacargo="select * from segbitaco where codigo='".trim($textfield)."'";
$classlista=$classconec->consulta_lista($queryconsultacargo);
$classlista2=$classconec->consulta_lista($queryconsultacargo);
$MostrarFila=pg_num_rows($classlista2);

$queryconsultacargo3="update segbitaco set fecha_activo='".$fechnom."', fecharecib='".$fe."' where codigo='".trim($textfield)."'";
if ($classconec->envia_registroweb($queryconsultacargo3) == true){
}

?>

<div style="margin:auto; width:100%; text-align:center;">
	<div id="contenido">
	
<table width='100%' border="0" cellpadding='1' cellspacing='2' class='list'>
<tbody>
 <?php 
	 $num_row=pg_fetch_row($classlista2);
	 if ($num_row > 0){
	 
  while($row=pg_fetch_array($classlista))				
							{
							
$fe=fsalida($row["fecharecib"]);?>  
  <td width="3%" align="center" class='notaFormulario'><?php echo $row["cedula"]; ?></td> 
    <td width="7%" align="center" class='notaFormulario'><?php echo $fe; ?></td> 
    <td width="5%" align="center" class='notaFormulario'><?php echo $row["codigo"]; ?></td>
 <?php if ($row["item"] == 'RECIBO'){?>
    <td width="7%" align="center" class='notaFormulario'><div align="center"><a href='MPDF57/examples/recibo_pago.php?codemp=<?php echo $row["cedula"]; ?>&&bus=<?php echo $fe; ?>&&codigo=<?php echo $row["codigo"]; ?>';>Ver</a></div></td>     
<tr> 
  <?php } else if ($row["item"] == 'CONSTANCIA B'){?>
  <td width="7%" align="center" class='notaFormulario'><div align="center"><a href='MPDF57/examples/constancia.php?codemp=<?php echo $row["cedula"]; ?>&&bus=<?php echo $fe; ?>&&codigo=<?php echo $row["codigo"]; ?>';>Ver</a></div></td> 

	<?php } else if ($row["item"] == 'CONSTANCIA I'){?>
  <td width="7%" align="center" class='notaFormulario'><div align="center"><a href='MPDF57/examples/constancia_integral.php?codemp=<?php echo $row["cedula"]; ?>&&bus=<?php echo $fe; ?>&&codigo=<?php echo $row["codigo"]; ?>';>Ver</a></div></td> 
	
	     
    <?php } else {
	 $classconec->message1("NO EXISTE EL CÓDIGO");
	 
	?>    
       <th colspan="7"> 
       <div align="center" >INGRESE OTRO CÓDIGO A VALIDAR</div></th> 
         
  </tr>
<?php 
	 }}}}} 
	?>  
</tbody>
</table>
