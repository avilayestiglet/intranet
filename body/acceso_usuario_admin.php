<?php 
session_start();
$usu=$_SESSION['usuario'];
require("../config/inicio_sesion_dos.php");
 //$usu=$_SESSION['usuario'];
require("../lib/convertfecha.php"); 
 
?>  
<style type="text/css">
<!--
@import url("../css/table-utils.css");
@import url("../css/main.css");

-->
</style>
<script src="../SpryAssets/SpryValidationSelect.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryValidationSelect.css" rel="stylesheet" type="text/css">
<body> 
<?php
$classconec= new conexion();
//require("../config/class_funciones.php");
if (isset($_GET['elemento1'])){
//$codemp=$_GET['elemento1']; 
$queryconsultacargo="SELECT * FROM usuario where cedula = '".$_GET['elemento1']."'";
$Resultado=$classconec->consulta_lista($queryconsultacargo);
$MostrarFila=pg_fetch_assoc($Resultado);

} 
$classconec= new conexion();
 $queryconsultacargo="select * from usuario where estatus = 'A' order by cedula";
$classlista=$classconec->consulta_lista($queryconsultacargo);

$queryudt2="SELECT id,nombre FROM archivos where tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY nombre";
$Resqueryudt2=$classconec->consulta_lista($queryudt2);

$queryudt5="select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'DOCUMENTOS NORMATIVOS'order by nombre"; 
$Resqueryudt5=$classconec->consulta_lista($queryudt5);

if (isset($_REQUEST['Regresar'])){  

?>

<script src="../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script src="../SpryAssets/SpryValidationSelect.js" type="text/javascript"></script>
<script language="javascript">
location.href="usuarios.php";
</script>
<?php	
}
if (isset($_POST['Guardar'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");
 $queryregistroweb="insert into usuario_sistemas (cedula,sigebip,sigestec,sigeseg,sigecop,sigi,centinela,oac,fec_reg,hora)
values('".$_POST['tabla']."','".$_POST['elemento3']."','".$_POST['elemento4']."','".$_POST['elemento5']."','".$_POST['elemento6']."','".$_POST['elemento7']."','".$_POST['elemento8']."','".$_POST['elemento9']."','".$fecha_actual."','".$hora_actual."')";
//exit();
if ($classconec->envia_registroweb($queryregistroweb) == true){
	$classconec->message1("Registro grabado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}

if (isset($_POST['Modificar'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");
 $queryregistroweb="UPDATE usuario_sistemas set sigebip='".$_POST['elemento3']."', sigestec='".$_POST['elemento4']."',  sigeseg='".$_POST['elemento5']."', sigecop='".$_POST['elemento6']."', sigi='".$_POST['elemento7']."', centinela='".$_POST['elemento8']."', oac='".$_POST['elemento9']."', recibo='".$_POST['elemento10']."',fec_reg='".$fecha_actual."' , hora='".$hora_actual."' where cedula='".$_POST['tabla']."'";
//exit();
if ($classconec->envia_registroweb($queryregistroweb) == true){
	$classconec->message1("Registro grabado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}

if (isset($_POST['Guardar2'])){
$fecha_actual2=date("Y-m-d");
$hora_actual2=date("H:i:s");
 $queryregistroweb2="insert into biometrico (cedula,dbi,dga,dst,pre,ube,uaf,udt,upp,upt,urh,cah,cju,oac,fec_reg,hora,lsg)
values('".$_POST['tabla2']."','".$_POST['element3']."','".$_POST['element4']."','".$_POST['element5']."','".$_POST['element6']."','".$_POST['element7']."','".$_POST['element8']."','".$_POST['element9']."','".$_POST['element10']."','".$_POST['element11']."','".$_POST['element12']."','".$_POST['element13']."','".$_POST['element14']."','".$_POST['element15']."','".$fecha_actual2."','".$hora_actual2."','".$_POST['element16']."')";
//exit();
if ($classconec->envia_registroweb($queryregistroweb2) == true){
	$classconec->message1("Registro grabado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}
if (isset($_POST['Modificar2'])){
$fecha_actual2=date("Y-m-d");
$hora_actual2=date("H:i:s");
 $queryregistroweb2="UPDATE biometrico set dbi='".$_POST['element3']."',dga='".$_POST['element4']."',dst='".$_POST['element5']."',pre='".$_POST['element6']."',ube='".$_POST['element7']."',uaf='".$_POST['element8']."',udt='".$_POST['element9']."',upp='".$_POST['element10']."',upt='".$_POST['element11']."',urh='".$_POST['element12']."',cah='".$_POST['element13']."',cju='".$_POST['element14']."',oac='".$_POST['element15']."',fec_reg='".$fecha_actual2."',hora='".$hora_actual2."',urb='".$_POST['element16']."' where cedula='".$_POST['tabla2']."'";
//exit();
if ($classconec->envia_registroweb($queryregistroweb2) == true){
	$classconec->message1("Registro grabado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}

if (isset($_POST['Habilitar'])){
$fecha_actual=date("Y-m-d"); $hora_actual=date("H:i:s");
$queryregad="insert into archivo_descarga (cedula,id_archivo,fec_reg,hora)
values('".$_POST['tabla3']."','".$_POST['nom_arc']."','".$fecha_actual."','".$hora_actual."')"; 
if ($classconec->envia_registroweb($queryregad) == true){
	$classconec->message1("Registro grabado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}
if (isset($_POST['Todos'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");

$queryudt2="SELECT id FROM archivos where tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY nombre";
$Resqueryudt2=$classconec->consulta_lista($queryudt2);

while ($combo2=pg_fetch_array($Resqueryudt2))
		{	
		$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_GET['elemento1']."'";
		$clas_usua_intra=$classconec->consulta_lista($usua_intra);
		$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
		if ($res_clas_usua_intra == 0){		 
		$queryregad="insert into archivo_descarga (cedula,id_archivo,fec_reg,hora)
values('".$_GET['elemento1']."','".$combo2['0']."','".$fecha_actual."','".$hora_actual."')";
$classconec->envia_registroweb($queryregad);
									} 
		}	
	$classconec->message1("Registro grabado correctamente"); 

}
if (isset($_POST['Todos2'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");

$queryregad3="Delete from archivo_descarga where cedula='".$_GET['elemento1']."'";
$classconec->envia_registroweb($queryregad3);
if ($classconec->envia_registroweb($queryregad3) == true){
	$classconec->message1("Registro borrado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}
if (isset($_POST['Inhabilitar'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");
$queryregad2="Delete from archivo_descarga where id_archivo='".$_POST['nom_arc2']."' and cedula='".$_GET['elemento1']."'";
$Res2=$classconec->consulta_lista($queryregad2);
 
if ($classconec->envia_registroweb($queryregad2) == true){
	$classconec->message1("Registro inhabilitado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}
if (isset($_POST['Todos3'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");

$queryudt2="SELECT id FROM archivos where tipo = 'FORMATOS INSTITUCIONALES' ORDER BY nombre";
$Resqueryudt2=$classconec->consulta_lista($queryudt2);

while ($combo2=pg_fetch_array($Resqueryudt2))
		{	
		$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_GET['elemento1']."'";
		$clas_usua_intra=$classconec->consulta_lista($usua_intra);
		$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
		if ($res_clas_usua_intra == 0){		 
		$queryregad="insert into archivo_descarga (cedula,id_archivo,fec_reg,hora)
values('".$_GET['elemento1']."','".$combo2['0']."','".$fecha_actual."','".$hora_actual."')";
$classconec->envia_registroweb($queryregad);
									} 
		}	
	$classconec->message1("Registro grabado correctamente"); 

}
if (isset($_POST['Todos4'])){
$fecha_actual=date("Y-m-d");
$hora_actual=date("H:i:s");

$queryregad3="Delete from archivo_descarga where cedula='".$_GET['elemento1']."'";
$classconec->envia_registroweb($queryregad3);
if ($classconec->envia_registroweb($queryregad3) == true){
	$classconec->message1("Registro borrado correctamente"); 
}else{	
	$classconec->message1("Error de grabacion");
}
}

?>
<!--<div id="ruta"> 
    <div align="left">Registro de Perfil&gt;<span class="ruta">Agregar Datos</span><br/> 
  </div>
</div>-->
<form id="form1" name="form1" method="post" action=""><div align="center"><div class="autoizcien"><div id="container"><div id="content">
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
    <tr class="tablaformulario"> 
            <th colspan="8"> 
              <div align="center" class="titulo_planilla">Perfil de Usuarios </div></th> 
        </tr> 
        <tr class="tablaformulario"> 
            <th height="27" colspan="8"> 
                <div align="center" class=""><?php echo $MostrarFila["nombre"];?>  <?php echo $MostrarFila["apellido"]; ?></div></th> 
              </tr> 
    </thead> 
    
    <tr class="tablaformulario">        
        <td width="23%"><label></label><label></label></td> 
        <td width="18%"><div align="right" class="tablaformulario">
          <div align="left"><strong>Modulo:</strong></div>
        </div></td>
        <td width="20%"><span id="spryselect3">
          <label>
          <select name="elemento2" id="elemento2">
             <?php  print '<option value="'.$_POST['elemento2'].'">'.$_POST['elemento2'].' </option>'; ?>
            <option value="SISTEMAS INTERNOS">SISTEMAS INTERNOS</option>
            <option value="RECORD DE ASISTENCIA">RECORD DE ASISTENCIA</option>
            <option value="DOCUMENTOS NORMATIVOS">DOCUMENTOS NORMATIVOS</option>
            <option value="FORMATOS INSTITUCIONALES">FORMATOS INSTITUCIONALES</option>
            </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>        
        <td width="8%"><input name="Buscar" type="submit" id="Buscar" value="Buscar"></td>
        <td width="31%"><input name="Regresar" type="submit" id="Regresar" value="Regresar" />
        
    </tr>     
</table> 
<br/>
</div> 
</div>  
 </div> 
</div>  
</form>
<?php  
if (isset($_POST['Buscar'])){
$elemento1=$_GET['elemento1'];
 $elemento2=$_POST['elemento2'];
if ($elemento2=='SISTEMAS INTERNOS'){
$queryconsultanom="select nombre,apellido from usuario where estatus='A'";
$classlistanom=$classconec->consulta_lista($queryconsultanom);
$comnom=pg_fetch_assoc($classlistanom);

$querymod="select * from usuario_sistemas where cedula = '".$_GET['elemento1']."'";
$clasmod=$classconec->consulta_lista($querymod);
//$clasmod=$classconec->consulta_lista($querymod);
$clasmod2=$classconec->consulta_lista($querymod);
$rownum=pg_fetch_row($clasmod);
$row = pg_fetch_assoc ($clasmod2);
//$cod_mod_per=$row['cod_usu'];
$uno=$classconec->perfil($row['sigebip']);
$dos=$classconec->perfil($row['sigestec']); 
$tre=$classconec->perfil($row['sigeseg']); 
$cua=$classconec->perfil($row['sigecop']); 
$cin=$classconec->perfil($row['sigi']); 
$sie=$classconec->perfil($row['oac']);
$och=$classconec->perfil($row['recibo']);
?>
<form id="form1" name="form1" method="post" action=""><div align="center"><div class="autoizcien"><div id="container"><div id="content">
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
    
        <tr class="tablaformulario"> 
            <th colspan="6"> 
                </th> 
        </tr> 
        <tr class="tablaformulario"> 
            <th colspan="8"><div align="center" class="titulodivision">Perfil del Funcionario: </div></th> 
        </tr>
    </thead> 
    
    <tr class="tablaformulario"> 
    	<th width="28%">&nbsp;</th>
        <th width="14%"><div align="left">SIGEBIP:</div></th> 
        <td width="10%"><label></label>
          <span id="spryselect1">
          <label>
          <select name="elemento3" id="elemento3">
            
            <?php								
				  
        print '<option value="'.$row['sigebip'].'">'.$uno.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
                </select>
          <input type="hidden" name="tabla" id="tabla" value="<?php echo $_GET['elemento1']?>">
          </label>
          <span class="selectRequiredMsg">Seleccione un elemen</span></span></td> 
        <th width="12%" colspan="-1"><div align="left">SIGI:</div></th>
        <td width="36%"><span id="spryselect7">
          <select name="elemento7" id="elemento7">
            <?php		
				  
        print '<option value="'.$row['sigi'].'">'.$cin.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr> 
   
    
    <tr class="tablaformulario"> 
    	<th>&nbsp;</th>
       <th width="14%"> <div align="left">SIGESTEC:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect4">
          <label>
          <select name="elemento4" id="elemento4">
            <?php		
				  
        print '<option value="'.$row['sigestec'].'">'.$dos.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th width="12%" colspan="-1"><div align="left">CENTINELA:</div></th>
        <td><span id="spryselect8">
          <select name="elemento8" id="elemento8">
            <?php		
				  
        print '<option value="'.$row['centinela'].'">'.$sei.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> 
    	<th>&nbsp;</th>
        <th width="14%"><div align="left">SIGESEG:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect5">
          <label>
          <select name="elemento5" id="elemento5">
            <?php		
				  
        print '<option value="'.$row['sigeseg'].'">'.$tre.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th width="12%"><div align="left">OAC:</div></th> 
        <td><span id="spryselect9">
          <select name="elemento9" id="elemento9">
            <?php		
				  
        print '<option value="'.$row['oac'].'">'.$sie.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> 
    	<th>&nbsp;</th>
        <th width="14%"><div align="left">SIGECOP:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect6">
          <label>
          <select name="elemento6" id="elemento6">
            <?php		
				  
        print '<option value="'.$row['sigecop'].'">'.$cua.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th><div align="left">RECIBO DE PAGO:</div></th>
        <td><span id="spryselect2">
          <select name="elemento10" id="elemento10">
            <?php		
				  
        print '<option value="'.$row['RECIBO'].'">'.$och.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
           
<tr> 
            <th colspan="7">&nbsp;</th> 
        </tr> 
</table> 
 
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%">        
<?php if ($rownum > 0) {?>     
<tr> 
<th colspan="8">&nbsp;</th>
<th width="11%"><input name="Modificar" type="submit" id="Modificar" value="Modificar"></th>
<th width="50%"><div align="left">
<input name="Restablecer" type="reset" id="Restablecer" value="Restablecer">
</div></th>
</tr>   
</table> 
<?php } else {?> 
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%">       
<tr>
<th colspan="8">&nbsp;</th>         
<th width="10%"><input name="Guardar" type="submit" id="Guardar" value="Guardar"></th>
<th width="50%"><div align="left">
<input name="Restablecer" type="reset" id="Restablecer" value="Restablecer">
</div></th>
</tr>   
</table>
<?php }
}?>  
<br/>
</div> 
</div>  
 </div> 
</div>  
</form>
<?php  
            
 ////////caso N 2

if ($elemento2=='RECORD DE ASISTENCIA'){
$querymod="select * from biometrico where cedula =  '".$_GET['elemento1']."'";
$clasmod=$classconec->consulta_lista($querymod);
//$clasmod=$classconec->consulta_lista($querymod);
$clasmod2=$classconec->consulta_lista($querymod);
$rownum=pg_fetch_row($clasmod);
$row = pg_fetch_assoc ($clasmod2);
//$cod_mod_per=$row['cod_usu'];
$uno=$classconec->perfil($row['dbi']);
$dos=$classconec->perfil($row['dga']); 
$tre=$classconec->perfil($row['dst']); 
$cua=$classconec->perfil($row['pre']); 
$cin=$classconec->perfil($row['ube']); 
$sei=$classconec->perfil($row['uaf']); 
$sie=$classconec->perfil($row['udt']); 
$och=$classconec->perfil($row['upp']); 
$nue=$classconec->perfil($row['upt']); 
$die=$classconec->perfil($row['urh']); 
$onc=$classconec->perfil($row['cah']); 
$doc=$classconec->perfil($row['cju']); 
$trec=$classconec->perfil($row['oac']); 
$cato=$classconec->perfil($row['lsg']); 
$quin=$classconec->perfil($row['urb']);
?>
<form id="form1" name="form1" method="post" action=""><div align="center">
  <div class="autoizcien"><div id="container"><div id="content">
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
            <tr class="tablaformulario"> 
            <th colspan="6"> 
                <div align="center" class="titulo_planilla">Registro de Perfil</div></th> 
        </tr> 
    </thead> 
    
    <tr class="tablaformulario"> 
    	<th width="24%"><div align="left"></div></th> 
        <th width="17%"><div align="left">Dic. Bibliotecas e Inf.:</div></th> 
        <td width="11%"><label></label>
          <span id="spryselect1"><span id="spryselect10">
          <label>
          <select name="element3" id="element3">
            <?php								
				  
        print '<option value="'.$row['dbi'].'">'.$uno.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <input type="hidden" name="tabla2" id="tabla2" value="<?php echo $_GET['elemento1']?>">
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elem</span></span></td> 
        <th width="16%" colspan="-1"><div align="left">Unid. Planificaci&oacute;n:</div></th>
        <td width="32%"><span id="spryselect7"><span id="spryselect17">
          <select name="element10" id="element10">
            <?php		
				  
        print '<option value="'.$row['upp'].'">'.$och.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr> 
   
    
    <tr class="tablaformulario"> 
       <th width="24%"><div align="left"></div></th> 
       <th width="17%"><div align="left">Dir. Gesti&oacute;n Adm. Fin.:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect4"><span id="spryselect11">
          <label>
          <select name="element4" id="element4">
            <?php		
				  
        print '<option value="'.$row['dga'].'">'.$dos.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th width="16%" colspan="-1"><div align="left">Unid. Proc. Tec.:</div></th>
        <td><span id="spryselect8"><span id="spryselect18">
          <select name="element11" id="element11">
            <?php		
				  
        print '<option value="'.$row['upt'].'">'.$nue.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> 
    <th width="24%"><div align="left"></div></th> 
        <th width="17%"><div align="left">Dir. Serv. Tec. y Nor.:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect5"><span id="spryselect12">
          <label>
          <select name="element5" id="element5">
            <?php		
				  
        print '<option value="'.$row['dst'].'">'.$tre.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th width="16%"><div align="left">Unid. Recursos H.:</div></th> 
        <td><span id="spryselect9"><span id="spryselect19">
          <select name="element12" id="element12">
            <?php		
				  
        print '<option value="'.$row['urh'].'">'.$die.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> 
    <th width="24%"><div align="left"></div></th> 
        <th width="17%"><div align="left">Presidencia:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect6"><span id="spryselect13">
          <label>
          <select name="element6" id="element6">
            <?php		
				  
        print '<option value="'.$row['pre'].'">'.$cua.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th><div align="left">Caja de Ahorro:</div></th>
        <td><span id="spryselect20">
          <select name="element13" id="element13">
            <?php		
				  
        print '<option value="'.$row['cah'].'">'.$onc.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> 
    <th width="24%"><div align="left"></div></th> 
        <th width="17%"><div align="left">Unid. Biblioteca:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect6"><span id="spryselect14">
          <label>
          <select name="element7" id="element7">
            <?php		
				  
        print '<option value="'.$row['ube'].'">'.$cin.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th><div align="left">Consultoria Juridica:</div></th>
        <td><span id="spryselect21">
          <select name="element14" id="element14">
            <?php		
				  
        print '<option value="'.$row['cju'].'">'.$doc.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> 
    <th width="24%"><div align="left"></div></th> 
        <th width="17%"><div align="left">Unid. Administraci&oacute;n:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect6"><span id="spryselect15">
          <label>
          <select name="element8" id="element8">
            <?php		
				  
        print '<option value="'.$row['uad'].'">'.$sei.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
        <th><div align="left">Oficina Atenci&oacute;n al C.:</div></th>
        <td><span id="spryselect22">
          <select name="element15" id="element15">
            <?php		
				  
        print '<option value="'.$row['otros'].'">'.$trec.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
    </tr>
    <tr class="tablaformulario"> .
    <th width="24%"><div align="left"></div></th> 
        <th width="17%"><div align="left">Unid. Desarrollo T&eacute;c.:</div></th> 
        <td><span id="sprytextfield4">
          <label></label>
          <span id="spryselect6"><span id="spryselect16">
          <label>
          <select name="element9" id="element9">
            <?php		
				  
        print '<option value="'.$row['udt'].'">'.$sie.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span><span class="selectRequiredMsg">Seleccione un elemento.</span></span></span></td>
          <th><div align="left">Unid. Red de Bibliotecas:</div></th>
        <td><span id="spryselect24">
          <select name="element16" id="element16">
            <?php		
				  
        print '<option value="'.$row['urb'].'">'.$quin.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>
        <!--<th><div align="right">Logistica y Serv. Gen.:</div></th>
        <td><span id="spryselect24">
          <select name="element16" id="element16">
            <?php		
				  
        //print '<option value="'.$row['lsg'].'">'.$cato.'</option>';
									
		?>
            <option value="S">SI</option>
            <option value="N">NO</option>
          </select>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td>-->
    </tr>
           
<tr> 
            <th height="18" colspan="7">&nbsp;</th> 
        </tr> 
</table> 
 
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%">        
<?php if ($rownum > 0) {?>     
<tr> 
<th colspan="8">&nbsp;</th>
<th width="14%"><input name="Modificar2" type="submit" id="Modificar2" value="Modificar"></th>
<th width="54%"><div align="left">
<input name="Restablecer" type="reset" id="Restablecer" value="Restablecer">
</div></th>
</tr>   
</table> 
<?php } else {?> 
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%">       
<tr>
<th colspan="8">&nbsp;</th>         
<th width="14%"><input name="Guardar2" type="submit" id="Guardar2" value="Guardar"></th>
<th width="54%"><div align="left">
<input name="Restablecer" type="reset" id="Restablecer" value="Restablecer">
</div></th>
</tr>   
</table>
<?php }?>  
<br/>
</div> 
</div>  
 </div> 
</div>  
</form>
<?php }?>

<?php 
// caso Nº 3
if ($elemento2=='DOCUMENTOS NORMATIVOS'){
 
 
/* $queryudt= "select id,nombre from archivos, archivo_descarga b  where id!=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'DOCUMENTOS NORMATIVOS' order by nombre";
$Resqueryudt=$classconec->consulta_lista($queryudt); 

$queryudt3= "select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'DOCUMENTOS NORMATIVOS' order by nombre";
$Resqueryudt3=$classconec->consulta_lista($queryudt3); 

$queryad="select a.fec_reg,b.nombre,b.asunto,b.unidad from archivo_descarga a, archivos b where a.cedula = '".$_GET['elemento1']."' and a.id_archivo=b.id order by nombre"; 
$clasad=$classconec->consulta_lista($queryad);
$clasad2=$classconec->consulta_lista($queryad);
$rownumad=pg_fetch_row($clasad);
 */
?>
<form id="form1" name="form1" method="post" action="">
<div align="center"><div class="autoizcien"><div id="container"><div id="content">
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
    
        <tr class="tablaformulario"> 
            <th colspan="6"> 
                <div align="center" class="titulo_planilla">Registro de Permiso de Archivos (Documentos Normativos) para Descargar</div></th> 
        </tr> 
    </thead> 
<?php 
$queryudt2="SELECT id,nombre FROM archivos where tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY nombre";
$Resqueryudt2=$classconec->consulta_lista($queryudt2);
?>    
    <tr class="tablaformulario">
    <th width="12%">&nbsp;</th> 
        <th width="20%"><div align="left">Nombre de Archivo para Habilitar:</div></th> 
        <td width="37%"><span id="spryselect23">
          <label>
          <select name="nom_arc" id="nom_arc">
            <?php	
		while ($combo2=pg_fetch_array($Resqueryudt2))
		{	
		$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_GET['elemento1']."'"; 
		$clas_usua_intra=$classconec->consulta_lista($usua_intra);
		$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
		if ($res_clas_usua_intra == 0){		 
			 print '<option value="'.$combo2['0'].'">  '.$combo2['1'].'</option>';
									} 
		}							
		?>
          </select>
          <input type="hidden" name="tabla3" id="tabla3" value="<?php echo $_GET['elemento1']?>">
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td> 
        <th width="8%" colspan="-1"><div align="left">
          <input name="Habilitar" type="submit" id="Habilitar" value="Habilitar">
        </div></th>
        <th width="23%" colspan="-1"><div align="left">
            <input name="Todos" type="submit" id="Todos" value="Todos">
        </div></th>
        <tr class="tablaformulario">
    <th colspan="5"><span id="spryselect23">
          <label></label>
    </span></th>
    </tr>         
    <tr class="tablaformulario">
    <th width="12%">&nbsp;</th>
    <th width="20%"><div align="left">Nombre de Archivo  Habilitados:</div></th>
    <td width="37%"><span id="spryselect23">
          <label>
          <select name="nom_arc2" id="nom_arc2">
            <?php	
$queryudt3= "select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'DOCUMENTOS NORMATIVOS' order by nombre";
$Resqueryudt3=$classconec->consulta_lista($queryudt3); 	
							
		while ($comad2=pg_fetch_array($Resqueryudt3))
		 
		{						  
     print '<option value="'.$comad2['id'].'">'.$comad2['nombre'].'</option>';
		} 
		?>
          </select>
          <input type="hidden" name="tabla3" id="tabla3" value="<?php echo $_GET['elemento1']?>">
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td> 
        <th width="8%" colspan="-1"><div align="left">
          <input name="Inhabilitar" type="submit" id="Inhabilitar" value="Inhabilitar">
                  </div></th>
        <th width="23%" colspan="-1"><div align="left">
          <input name="Todos2" type="submit" id="Todos2" value="Todos">    
        </div>
        </tr> 
    <th width="23%" colspan="-1"><div align="left"></div></th>             
<tr> 
            <th colspan="7">&nbsp;</th> 
        </tr> 
</table>
<br/>
</div> 
</div>  
 </div> 
</div>  
<?php if ($rownumad > 0) { ?>
<table cellpadding='1' cellspacing='2' class='list' width='100%'> 

</table>
  
 <?php }
} else {
 "NO POSEE ARCHIVOS HABILITADOS"; }?>    
<br/>
</div> 
</div>  
</form>

<?php  
            
 ////////caso N 4

if ($elemento2=='FORMATOS INSTITUCIONALES'){

/* $queryudt= "select id,nombre from archivos, archivo_descarga b  where id!=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'DOCUMENTOS NORMATIVOS' order by nombre";
$Resqueryudt=$classconec->consulta_lista($queryudt); 

$queryudt3= "select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'DOCUMENTOS NORMATIVOS' order by nombre";
$Resqueryudt3=$classconec->consulta_lista($queryudt3); 

$queryad="select a.fec_reg,b.nombre,b.asunto,b.unidad from archivo_descarga a, archivos b where a.cedula = '".$_GET['elemento1']."' and a.id_archivo=b.id order by nombre"; 
$clasad=$classconec->consulta_lista($queryad);
$clasad2=$classconec->consulta_lista($queryad);
$rownumad=pg_fetch_row($clasad);
 */
 ?>
 <form id="form1" name="form1" method="post" action="">
<div align="center"><div class="autoizcien"><div id="container"><div id="content">
<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
           <tr class="tablaformulario"> 
            <th colspan="6"> 
                <div align="center" class="titulo_planilla">Registro de Permiso de Archivos (Formatos Institucionales) para Descargar</div></th> 
        </tr> 
    </thead> 
<?php 
$queryudt2="SELECT id,nombre FROM archivos where tipo = 'FORMATOS INSTITUCIONALES' ORDER BY nombre";
$Resqueryudt2=$classconec->consulta_lista($queryudt2);
?>    
 <tr class="tablaformulario">
    <th width="12%">&nbsp;</th> 
        <th width="26%"><div align="left">Nombre de Formatos para Habilitar:</div></th> 
        <td width="30%"><span id="spryselect23">
          <label>
          <select name="nom_arc" id="nom_arc">
            <?php	
		while ($combo2=pg_fetch_array($Resqueryudt2))
		{	
		$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_GET['elemento1']."'"; 
		$clas_usua_intra=$classconec->consulta_lista($usua_intra);
		$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
		if ($res_clas_usua_intra == 0){		 
			 print '<option value="'.$combo2['0'].'">  '.$combo2['1'].'</option>';
									} 
		}							
		?>
  </select>
          <input type="hidden" name="tabla3" id="tabla3" value="<?php echo $_GET['elemento1']?>">
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td> 
        <th width="9%" colspan="-1"><div align="left">
          <input name="Habilitar" type="submit" id="Habilitar" value="Habilitar">
        </div></th>
        <th width="23%" colspan="-1"><div align="left">
            <input name="Todos3" type="submit" id="Todos3" value="Todos">
        </div></th>
        <tr class="tablaformulario">
    <th colspan="5"><span id="spryselect23">
          <label></label>
    </span></th>
    </tr>         
    <tr class="tablaformulario">
    <th width="12%">&nbsp;</th>
    <th width="26%"><div align="left">Nombre de Formatos  Habilitados:</div></th>
    <td width="30%"><span id="spryselect23">
          <label>
          <select name="nom_arc2" id="nom_arc2">
            <?php	
$queryudt3= "select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$_GET['elemento1']."' and tipo= 'FORMATOS INSTITUCIONALES' order by nombre";
$Resqueryudt3=$classconec->consulta_lista($queryudt3); 	
							
		while ($comad2=pg_fetch_array($Resqueryudt3))
		 
		{						  
     print '<option value="'.$comad2['id'].'">'.$comad2['nombre'].'</option>';
		} 
		?>
        </select>
          <input type="hidden" name="tabla3" id="tabla3" value="<?php echo $_GET['elemento1']?>">
          </label>
          <span class="selectRequiredMsg">Seleccione un elemento.</span></span></td> 
        <th width="9%" colspan="-1"><div align="left">
          <input name="Inhabilitar" type="submit" id="Inhabilitar" value="Inhabilitar">
      </div></th>
        <th width="23%" colspan="-1"><div align="left">
          <input name="Todos4" type="submit" id="Todos4" value="Todos">    
        </div>
        </tr>
            <th width="23%" colspan="-1"><div align="left"></div>        </tr>           
<tr> 
            <th colspan="7">&nbsp;</th> 
        </tr> 
</table>
<br/>
</div> 
</div>  
 </div> 
</div>  
</form>
</table>
  
<?php }}
?>
<script type="text/javascript">
<!--
var spryselect3 = new Spry.Widget.ValidationSelect("spryselect3");
var spryselect1 = new Spry.Widget.ValidationSelect("spryselect1");
var spryselect4 = new Spry.Widget.ValidationSelect("spryselect4");
var spryselect5 = new Spry.Widget.ValidationSelect("spryselect5");
var spryselect6 = new Spry.Widget.ValidationSelect("spryselect6");
var spryselect7 = new Spry.Widget.ValidationSelect("spryselect7");
var spryselect8 = new Spry.Widget.ValidationSelect("spryselect8");
var spryselect9 = new Spry.Widget.ValidationSelect("spryselect9");
var spryselect10 = new Spry.Widget.ValidationSelect("spryselect10");
var spryselect11 = new Spry.Widget.ValidationSelect("spryselect11");
var spryselect12 = new Spry.Widget.ValidationSelect("spryselect12");
var spryselect13 = new Spry.Widget.ValidationSelect("spryselect13");
var spryselect14 = new Spry.Widget.ValidationSelect("spryselect14");
var spryselect15 = new Spry.Widget.ValidationSelect("spryselect15");
var spryselect16 = new Spry.Widget.ValidationSelect("spryselect16");
var spryselect17 = new Spry.Widget.ValidationSelect("spryselect17");
var spryselect18 = new Spry.Widget.ValidationSelect("spryselect18");
var spryselect19 = new Spry.Widget.ValidationSelect("spryselect19");
var spryselect20 = new Spry.Widget.ValidationSelect("spryselect20");
var spryselect21 = new Spry.Widget.ValidationSelect("spryselect21");
var spryselect22 = new Spry.Widget.ValidationSelect("spryselect22");
var spryselect23 = new Spry.Widget.ValidationSelect("spryselect23");
var spryselect24 = new Spry.Widget.ValidationSelect("spryselect24");
var spryselect2 = new Spry.Widget.ValidationSelect("spryselect2");
//-->
</script>
</body> 

