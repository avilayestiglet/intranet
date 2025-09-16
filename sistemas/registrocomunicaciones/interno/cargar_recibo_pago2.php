<?php 

 //sesiones
?>  
<style type="text/css">
<!--
@import url("../../css/table-utils.css");
@import url("../../css/main.css");

-->
</style>
<body> 
<?php 
require("../../config/class_funciones.php");
$classconec= new conexion();

?>
<!--<div id="ruta"> 
    <div align="left">Registro de Usuarios&gt;<span class="ruta"> Lista de resultados </span><span class="page">&gt; <a href="registro_usuario.php">Agregar Datos</a></span><br/> 
  </div>
</div>-->
<div style="margin:auto; width:100%; text-align:center;">
	<div id="contenido">

   
<form id="form1" name="form1" method="post" action="">
	
		    <table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
    <thead> 
    <!--<tr class="tablaformulario"> 
            <th colspan="7"> 
              <div align="center" class="titulodivision"> Usuarios </div></th> 
        </tr> -->
        <tr class="tablaformulario"> 
            <th colspan="7"> 
                <div align="center" class="titulo_planilla">Selecci&oacute;n del Usuario</div></th> 
        </tr> 
   </thead>
<?php 
$queryrp2="select cedula, nombre, apellido from usuario order by cedula"; 
$Rqueryrp3=$classconec->consulta_lista($queryrp2);
?>
    <tr class="tablaformulario"> 
      <th width="243"><div align="left"><span class="tablaformulario">C&Eacute;DULA:</span></div></th> 
        <td width="171"><select name="textfield" size="" id="textfield">
          <option selected="selected"></option>
          <?php								
		while ($combo2=pg_fetch_array($Rqueryrp3))
		{		  
		print '<option value="'.$combo2['0'].'">'.$combo2['0'].',  '.$combo2['1'].' '.$combo2['2'].'</option>';									
		}							
		?>
      </select></td> 
    <td colspan="2">
          <label></label></td>
    </tr>             
     <tr>
      <td width="306"><div align="right" class="Estilo10">
        <div align="left"><span class="tablaformulario">FECHA DEL RECIBO::</span> </div>
      </div></td>
      <td width="468"><span class="tablaformulario">
          <label>

        <div align="left">
               <select name="bus" id="bus">
                 <option value="30/04/2014">30/04/2014</option>        
                 <option value="15/04/2014">15/04/2014</option>
                 <option value="31/03/2014">31/03/2014</option>
                 <option value="15/03/2014">15/03/2014</option>
                 <option value="28/02/2014">28/02/2014</option>
                 <option value="15/02/2014">15/02/2014</option>
                 <option value="31/01/2014">31/01/2014</option>
                 <option value="15/01/2014">15/01/2014</option>
                 <option value="31/12/2013">31/12/2013</option>
                 <option value="15/12/2013">15/12/2013</option>
                 <option value="30/11/2013">30/11/2013</option>
                 <option value="26/11/2013">20/11/2013</option>
                 <option value="25/11/2013">16/11/2013</option>
                 <option value="15/11/2013">15/11/2013</option>
                 <option value="31/10/2013">31/10/2013</option>
                 <option value="15/10/2013">15/10/2013</option>
                 <option value="30/09/2013">30/09/2013</option>
                 <option value="15/09/2013">15/09/2013</option>
                 <option value="31/08/2013">31/08/2013</option>
                 <option value="15/08/2013">15/08/2013</option>
                 <option value="31/07/2013">31/07/2013</option>
                 <option value="15/07/2013">15/07/2013</option>
                 <option value="30/06/2013">30/06/2013</option>
                 <option value="31/05/2013">31/05/2013</option>
                 <option value="15/05/2013">15/05/2013</option>
                 <option value="30/04/2013">30/04/2013</option>
                 <option value="15/04/2013">15/04/2013</option>
                 <option value="31/03/2013">31/03/2013</option>
                 <option value="15/03/2013">15/03/2013</option>
                 <option value="28/02/2013">28/02/2013</option>
                 <option value="15/02/2013">15/02/2013</option>
                 <option value="31/01/2013">31/01/2013</option>
                 <option value="15/01/2013">15/01/2013</option>
                 <option value="31/12/2012">31/12/2012</option>
                 <option value="15/12/2012">15/12/2012</option>
                 <option value="30/11/2012">30/11/2012</option>
                 <option value="16/11/2012">16/11/2012</option>
                 <option value="15/11/2012">15/11/2012</option>
                 <option value="31/10/2012">31/10/2012</option>
                 <option value="15/10/2012">15/10/2012</option>
                 <option value="30/09/2012">30/09/2012</option>
                 <option value="15/09/2012">15/09/2012</option>
                 <option value="31/08/2012">31/08/2012</option>
                 <option value="15/08/2012">15/08/2012</option>
                 <option value="31/07/2012">31/07/2012</option>
                 <option value="15/07/2012">15/07/2012</option>
                 <option value="30/06/2012">30/06/2012</option>
                 <option value="15/06/2012">15/06/2012</option>
                 <option value="31/05/2012">31/05/2012</option>
                 <option value="15/05/2012">15/05/2012</option>
                 <option value="30/04/2012">30/04/2012</option>
                 <option value="15/04/2012">15/04/2012</option>
                 <option value="31/03/2012">31/03/2012</option>
                 <option value="15/03/2012">15/03/2012</option>
                 <option value="29/02/2012">29/02/2012</option>
                 <option value="15/02/2012">15/02/2012</option>
                 <option value="31/01/2012">31/01/2012</option>
                  <option value="15/01/2012">15/01/2012</option>
                  <option value="31/12/2011">31/12/2011</option>
                  <option value="15/12/2011">15/12/2011</option>
                  <option value="20/11/2011">02/12/2011</option>
                  <option value="30/11/2011">30/11/2011</option>
                  <option value="15/11/2011">15/11/2011</option>
                  <option value="17/11/2011">09/11/2011</option>
                  <option value="31/10/2011">31/10/2011</option>
                  <option value="15/10/2011">15/10/2011</option>
                  <option value="30/09/2011">30/09/2011</option>
                  <option value="15/09/2011">15/09/2011</option>
                  <option value="31/08/2011">31/08/2011</option>
                  <option value="15/08/2011">15/08/2011</option>
                  <option value="31/07/2011">31/07/2011</option>
                  <option value="15/07/2011">15/07/2011</option>
                  <option value="30/06/2011">30/06/2011</option>
                  <option value="15/06/2011">15/06/2011</option>
               </select>
         </div>
           </label></td><td width="517"><input name="Buscar" type="submit" id="Buscar" value="Buscar"></td>
    </tr> 
   <!-- <tr>
      <th colspan="7"> 
              <div align="center" ></div></th>
    </tr>-->
</table> 

</form>
    <table cellpadding='1' cellspacing='2' class='list' width='98%'> 
  
  <tbody>
    <tr class="titulodivision"> 
    <td width="4%" align="center" class='header'>#</td> 
      <td width="8%" align="center" class='header'>CEDULA</td> 
      <td width="16%" align="center" class='header'>NOMBRE</td> 
      <td width="17%" align="center" class='header'>APELLIDO</td> 
        <td width="22%" align="center" class='header'>CORREO</td> 
      <td width="15%" align="center" class='header'>USUARIO</td> 
      <td width="10%" align="center" class='header'>ESTATUS</td>
      <td width="14%" align="center" class='header'>ACCIONES</td> 
    </tr> 
  
  <tbody> 
 <?php if (isset($_POST['Buscar'])) {

$classconec= new conexion();
$textfield=$_POST['textfield'];
$textfield2=$_POST['textfield2'];
$textfield3=$_POST['textfield3'];
$cedula=strlen($textfield);
if ($cedula > 0) {
 $queryconsultacargo="select * from usuario where cedula='".$textfield."'"; } else {

$queryconsultacargo="select * from usuario where nombre LIKE '".trim(strtoupper($_POST['textfield2']))."%' AND apellido LIKE '".trim(strtoupper($_POST['textfield3']))."%'";
}

$classlista=$classconec->consulta_lista($queryconsultacargo);
$classlista2=$classconec->consulta_lista($queryconsultacargo);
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
?>	
 						
<tr> 
    <td width="5%" align="center" class='notaFormulario'><?php $id = $id + 1; echo $id; ?></td> 
    <td width="11%" align="left" class='notaFormulario'><?php echo $row["cedula"]; ?></td> 
    <td width="15%" align="left" class='notaFormulario'><?php echo $row["nombre"]; ?></td> 
    <td width="10%" align="left" class='notaFormulario'><?php echo $row["apellido"]; ?></td> 
    <td width="26%" align="left" class='notaFormulario'><?php echo $row["correo"]; ?></td> 
    <td width="11%" align="center" class='notaFormulario'><?php echo $row["usuario"]; ?></td> 
    <td width="12%" align="center" class='notaFormulario'><?php echo $row["estatus"]; ?></td>
    <td width="4%" align="center" class='notaFormulario'><div align="center"><a href='../../admin/modificar_usuario.php?elemento1=<? echo $row["cedula"];?>'><img alt="Editar" src="../../icons/apps_editbox16.png"/>Editar</a></div></td> 
     <td width="6%" align="center" class='notaFormulario'><div align="center"><a href='../../admin/perfil_usuario.php?elemento1=<? echo $row["cedula"];?>'><img alt="Perfil" src="../../icons/group_action_newgroupmedia.gif"/>Sistemas</a></div></td> 
                  
         
       
    </tr> 
<?php }?>    

<?php 
	 } else {
	 $classconec->message1("NO EXISTE EL REGISTRO"); 
	?>   
    
<tr> 
            <th>INGRESE OTRO NUMERO DE CEDULA</th>
  </tr>   
      <tr> 
            <th>&nbsp;</th> 
  </tr> 

<?php 
	 }} 
	?>  

  
</tbody>
</table>
</body> 