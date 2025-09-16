<?php 
require("../../config/class_funciones.php");
$classconec= new conexion();	
if (isset($_GET['cedula'])){
$codemp=$_GET['cedula']; 
$querymod="select * from biometrico where cedula = '".$codemp."'"; 
$clasmod2=$classconec->consulta_lista($querymod);
$row = pg_fetch_assoc($clasmod2);
$uno=$row['dbi'];
$dos=$row['dga']; 
$tre=$row['dst']; 
$cua=$row['pre']; 
$cin=$row['ube']; 
$sei=$row['uaf']; 
$sie=$row['udt']; 
$och=$row['upp']; 
$nue=$row['upt']; 
$die=$row['urh']; 
$onc=$row['cah']; 
$doc=$row['cju']; 
$trec=$row['oac']; 
$cato=$row['lsg']; 
if ($uno == 'S') {
 $uno='DIRECCION DE BIBLIOTECAS E INFORMACION';
}
if ($dos == 'S') {
 $dos='DIRECCION DE GESTION ADMINISTRATIVA Y FINANCIERA';
}
if ($tre == 'S') {
 $tre='DIRECCION DE SERVICIOS TECNICOS BIBLIOTECARIOS Y TECNOLOGICOS';
}
if ($cua == 'S') {
 $cua='PRESIDENCIA';
}
if ($cin == 'S') {
 $cin='UNIDAD BIBLIOTECA PUBLICA CENTRAL ESTADO';
}
if ($sei == 'S') {
 $sei='UNIDAD DE ADMINISTRACION Y FINANZAS';
}
if ($sie == 'S') {
 $sie='UNIDAD DE DESARROLLO TECNOLOGICO';
}
if ($och == 'S') {
 $och='UNIDAD DE PLANIFICACION Y PRESUPUESTO';
}
if ($nue == 'S') {
 $nue='UNIDAD DE PROCESOS TECNICOS Y NORMATIVOS';
}
if ($die == 'S') {
 $die='UNIDAD DE RECURSOS HUMANOS';
}
if ($onc == 'S') {
 $onc='CAJA DE AHORRO';
}
if ($doc == 'S') {
 $doc='CONSULTORIA JURIDICA';
}
if ($trec == 'S') {
 $trec='OFICINA DE ATENCION AL CIUDADANO';
} 
if ($cato == 'S') {
  $cato='LOGISTICA Y SERVICIOS GENERALES ';
} 

}  
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
<!--
@import url("../../css/table-utils.css");
@import url("../../css/main.css");
body {
	background-image: url(../images/fondo_login.png);
	background-repeat: repeat-x;
}

-->
 </style>
<script src="../../SpryAssets/SpryValidationSelect.js" type="text/javascript"></script>
<link href="../../SpryAssets/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
</head>

<body>
<script type="text/javascript" src="select_dependientes.js"></script>
<?php 
require("conexion/dbms.php");
$in= new Connexion();
$srp="select DISTINCT(uno) from biometrico order by uno"; 
$msrc=$in->select($srp);


$queryconsultacargo="select id, nombre from mes order by id desc";
$consulta=$classconec->consulta_lista($queryconsultacargo);

//$msrp=$in->select($srp);
//echo $t=mysql_num_rows($msrc);

?>
<form id="form1" name="form1" method="post" action="biometrico_pdf.php">
 
  
  
  <table width="100%" border="0" align="center" bgcolor="#FFFFFF">
   <thead> 
        <tr class="tablaformulario"> 
            <th colspan="14"> 
                <div align="center" class="titulo_planilla">RECORD DE ASISTENCIA</div></th> 
        </tr> 
    </thead> 
    <tr>
      <td width="145"><div align="right"><span class="tablaformulario"><strong>UNIDAD / DIRECCIÓN:</strong></span> </div></td>
      <td width="170"><span class="tablaformulario"><span id="spryselect1">
        <label>
        <select name="select" id="select">
          <option selected="selected">Seleccione...</option>
          <?php								
		while ($combo1=mysql_fetch_array($msrc))
		{	
		if ($uno == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($dos == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($tre == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($cua == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($cin == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($sei == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($sie == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($och == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($nue == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($die == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($onc == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($doc == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($trec == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		if ($cato == $combo1['0']){	print '<option value="'.$combo1['0'].'">'.$combo1['0'].' </option>'; }
		}
		?>
        </select>
        </label>
        <span class="selectRequiredMsg">Seleccione un elemento.</span></span>
        <input name="codemp" type="hidden" id="codemp" value="<?php echo $codemp; ?>" />
      </span></td>
      <td width="72"><div align="right" ><span class="tablaformulario"><strong>MES:</strong></span> </div></td>
      <td width="90"><span class="tablaformulario"><?php echo "<select name='paises' id='paises' onChange='cargaContenido(this.id)'>";
	echo "<option value='0'>Elige</option>";
	while($registro=pg_fetch_row($consulta))
	{
		echo "<option value='".$registro[0]."'>".$registro[1]."</option>";
	}
	echo "</select>"; ?></span></td>
      <td width="161"><div align="right" ><span class="tablaformulario"><strong>SEMANA:</strong></span> </div></td>
      <td width="171"><span class="tablaformulario">
      <label></label>
      <span id="spryselect2">
      <select name="estados" id="estados">
        <option selected="selected">Seleccione...</option>
      </select>
      <span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
      <td width="172"><span class="tablaformulario">
        <input name="buscar" type="submit" id="buscar" value="Consultar" />
      </span></td>
    </tr>   
      <tr> 
            <th colspan="15" class="titulo_planilla">&nbsp;</th> 
        </tr> 
  </table>
  
  
</form>



<script type="text/javascript">
<!--
var spryselect1 = new Spry.Widget.ValidationSelect("spryselect1");
var spryselect2 = new Spry.Widget.ValidationSelect("spryselect2");
//-->
</script>
</body>
</html>
