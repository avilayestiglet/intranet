 <?php 
$cedula=$_GET['cedula']; 

require("../../lib/convertfecha.php");
 require("conexion/dbms.php");
  $p = new Connexion();
  //$bu='9488957';

$query="select * from nphojint where codemp='".$cedula."'";
$mostrar=$p->select($query);
	   //DEVUELVO EL Nº DE REGISTROS DE LA TABLA
 $t=mysql_num_rows($mostrar);

if($t>0){ 
 while($rows=mysql_fetch_array($mostrar)) {
 	$codemp=$rows[0];
	$nomemp=$rows[1];
	$edociv=$rows[2];
	$nacemp=$rows[3];
	$sexemp=$rows[4];
	$fecnac=$rows[5];
	$lugnac=$rows[6];
	$dirhab=$rows[7];
	$telhab=$rows[8];
	$celemp=$rows[9];
    $emaemp=$rows[10];
 	$fecadmpub=$rows[11];
	$fecing=$rows[12];
		
	}
} else {

/* require("../conexion/dbo.php");
$r=new conect();
$query9="select sima022.nphojint.codemp ,sima022.nphojint.nomemp, sima022.nphojint.edociv, sima022.nphojint.nacemp,
         sima022.nphojint.sexemp ,sima022.nphojint.fecnac, sima022.nphojint.lugnac, sima022.nphojint.dirhab,
		 sima022.nphojint.telhab , sima022.nphojint.celemp, sima022.nphojint.emaemp, sima022.nphojint.fecadmpub, sima022.nphojint.fecing
		 		 from sima022.nphojint
       WHERE sima022.nphojint.codemp=RPAD('".$cedula."',16,' ')";
$w1=$r->devol($query9);	   
$nu1=odbc_num_rows($w1);	
	 while($fila=odbc_fetch_object($w1)){
	  $q="INSERT INTO nphojint VALUES('".$fila->CODEMP."','".$fila->NOMEMP."','".$fila->EDOCIV."','".$fila->NACEMP."','".$fila->SEXEMP."','".$fila->FECNAC."','".$fila->LUGNAC."','".$fila->DIRHAB."','".$fila->TELHAB."','".$fila->CELEMP."','".$fila->EMAEMP."','".$fila->FECADMPUB."','".$fila->FECING."')";
	     $m1=$p->agregar($q);
	}
$datos="select * from nphojint where codemp='".$cedula."'";
$mostrar_datos=$p->select($datos);	
$rows2=mysql_fetch_array($mostrar_datos); 
 	$codemp=$rows2[0];
	$nomemp=$rows2[1];
	$edociv=$rows2[2];
	$nacemp=$rows2[3];
	$sexemp=$rows2[4];
	$fecnac=$rows2[5];
	$lugnac=$rows2[6];
	$dirhab=$rows2[7];
	$telhab=$rows2[8];
	$celemp=$rows2[9];
	$emaemp=$rows2[10];
	$fecadmpub=$rows2[11];
	$fecing=$rows2[12];
    	
*/
}
 ?>  
   
<style type="text/css">
<!--
@import url("../../css/table-utils.css");
@import url("../../css/main.css");

-->
</style>
<body> 
<div align="center"> 
<div id="header"></div> 
 
<div class="autoizcien"> 
 
<div id="container">
  <div id="content">
    <table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
        <tr class="tablaformulario"> 
            <th colspan="9"> 
                <div align="center" class="titulo_planilla">DATOS PERSONALES</div></th> 
        </tr> 
    </thead> 
    <tr class="tablaformulario"> 
        <th width="22%"><div align="right">Cedula</div></th> 
        <td colspan="4"><?php echo $codemp; ?></td> 
          <th width="7%"><div align="right">Sexo</div></th> 
          <td width="17%"><?php echo $sexemp; ?></td>
    </tr> 
    <tr class="tablaformulario"> 
        <th width="22%"><div align="right">Nombres y Apellidos</div></th> 
        <td colspan="6"><?php echo $nomemp; ?></td> 
        </tr>
    <tr class="tablaformulario"> 
        <th><div align="right">Ciudad de Nacimiento</div></th> 
        <td width="27%"><?php echo $lugnac; ?></td> 
        <th width="22%"><div align="right">Fecha Nacimiento</div></th> 
        <td colspan="4"><?php echo fsalida($fecnac); ?></td> 
        </tr> 
 
    <tr class="tablaformulario"> 
        <th><div align="right">Direcci&oacute;n</div></th> 
        <td colspan="6"><?php echo $dirhab; ?></td>
        </tr> 
        <tr class="tablaformulario"> 
        <th><div align="right">Tel&eacute;fono</div></th> 
        <td><?php echo $telhab; ?></td>
        <th><div align="right">Celular</div></th> 
        <td colspan="4"><?php echo $celemp; ?></td> 
        </tr>
        
 <tr> 
            <th colspan="10">&nbsp;</th> 
        </tr> 
      
</table> 
 
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
  <tr class="tablaformulario"> 
        <th width="22%"><div align="right">Fecha de Ingreso</div></th> 
        <td colspan="4"><?php echo fsalida($fecing); ?></td> 
          <th width="36%"><div align="right">Fecha de Ingreso en la Adm. P&uacute;blica</div></th> 
          <td width="17%"><?php echo fsalida($fecadmpub); ?></td>
    </tr>  
 <thead> 
        <tr class="tablaformulario"> 
            <th colspan="9"> 
                <div align="center" class="titulo_planilla">DATOS ADMINISTRATIVOS</div></th> 
        </tr> 
    </thead>  
     
 <tr> 
            <th colspan="10">&nbsp;</th> 
        </tr>   
      <tr> 
            <th colspan="10" class="titulo_planilla">&nbsp;</th> 
        </tr> 
    </thead>   
</table> 
<br/>



 
</div> 
</div> 
 
<div id="footer"> 
    <img src="../../icons/group_edit16.gif" width="16" height="16" alt="venezuela" /> 2012 &copy; IABIM- Unidad de Desarrollo Tecnol&oacute;gico</div> 
 
</div> 
 
    
</body> 

