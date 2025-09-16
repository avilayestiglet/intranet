<?php 

if (isset($_GET['elemento1'])){
$codemp=$_GET['elemento1']; 
}
if(isset ($_REQUEST["buscar"])=="Enviar"){
require("../../config/class_funciones.php");
require("../../lib/convertfecha.php");
$classconec= new conexion();	
$codemp=$_POST['codemp']; 
$busq=($_REQUEST['bus']);
$codigo=(date("Ymd")).(date("His"));
$fe=fentrada($busq);

?>
<script language="javascript">
target="_blank"
location.href="MPDF57/examples/recibo_pago2.php?codemp=<?php echo $codemp?>&&bus=<?php echo $busq ?>&&codigo=<?php echo $codigo ?>";

</script>
<?php
}

?> 

 <?php 
require("../../config/class_funciones.php");
$classconec= new conexion();

?>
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
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />  
 <form id="form1" name="form1" method="post" action="cargar_recibo_pago3.php" target="contenido_buscar"> 
 <?php

$queryrp2="select nombre, apellido from usuario where cedula='".$_REQUEST['elemento1']."'";
$Rqueryrp3=$classconec->consulta_lista($queryrp2);
$combo3=pg_fetch_array($Rqueryrp3); 
$nombre=$combo3[0];
$apellido=$combo3[1];
?>
<body> 
<div id="contenido">
  
 <table width="711" height="79" border="1" align="center" bgcolor="#FFFFFF">
<tr class="tablaformulario"> 
            <th height="22" colspan="8"> 
      <div align="center" class="titulo_planilla"><?php echo $nombre?>  <?php echo $apellido ?></div></th> 
    </tr> 
    <tr>
      <td width="337" height="49"><div align="right" class="Estilo10"><span class="tablaformulario">FECHA DEL RECIBO:</span> </div></td>
      <td width="485"><div align="left">
          <div align="left"><span id="sprytextfield6">
            <select name="bus" id="bus">
              <option value="15/09/2015">15/09/2015</option>
              <option value="31/08/2015">31/08/2015</option>
              <option value="15/08/2015">15/08/2015</option>
              <option value="31/07/2015">31/07/2015</option>
       		  <option value="15/07/2015">15/07/2015</option>
       		  <option value="30/06/2015">30/06/2015</option>
      		  <option value="15/06/2015">15/06/2015</option>
              <option value="31/05/2015">31/05/2015</option>
	     	  <option value="15/05/2015">15/05/2015</option>
              <option value="28/04/2015">01/05/2015</option>
		      <option value="30/04/2015">30/04/2015</option>
	          <option value="15/04/2015">15/04/2015</option>
	          <option value="31/03/2015">31/03/2015</option>
	          <option value="15/03/2015">15/03/2015</option>
              <option value="28/02/2015">28/02/2015</option>
	          <option value="15/02/2015">15/02/2015</option>
              <option value="31/01/2015">31/01/2015</option>
              <option value="15/01/2015">15/01/2015</option>
              <option value="31/12/2014">31/12/2014</option>
              <option value="15/12/2014">15/12/2014</option>
              <option value="30/11/2014">30/11/2014</option>
              <option value="23/11/2014">23/11/2014</option>
              <option value="17/11/2014">17/11/2014</option>
              <option value="15/11/2014">15/11/2014</option>
              <option value="02/11/2014">02/11/2014</option>
              <option value="31/10/2014">31/10/2014</option>
              <option value="15/10/2014">15/10/2014</option>
              <option value="30/09/2014">30/09/2014</option>
              <option value="15/09/2014">15/09/2014</option>
              <option value="31/08/2014">31/08/2014</option>
              <option value="15/08/2014">15/08/2014</option>
              <option value="31/07/2014">31/07/2014</option>
              <option value="15/07/2014">15/07/2014</option>
              <option value="30/06/2014">30/06/2014</option>
              <option value="15/06/2014">15/06/2014</option>
              <option value="31/05/2014">31/05/2014</option>
              <option value="15/05/2014">15/05/2014</option>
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
          </span><span class="tablaformulario">
         <input name="codemp" type="hidden" id="codemp" value="<?php echo $codemp; ?>" />
         <input name="fechar" type="hidden" id="fechar" value="<?php echo $_POST['bus']?>" />
         <input name="buscar" type="submit" id="buscar" value="Enviar" />
        </span></div>
        <span class="tablaformulario"></span><span class="tablaformulario">
        </label>
        </span></div></td>
<!--    <td width='305' align='center' class='notaFormulario'></br>
        <div align="left"><a target="_blank" href='MPDF57/examples/recibo_pago.php?codemp=<?php echo $codemp ?>&&bus=<?php echo $fechar ?>'> <img src="../../images/imprimir_recibo.jpg" alt='Vista Previa' width='34' height='30' longdesc='Vista Previa en PDF'></a> Ver Recibo de Pago </div></td>
-->    </tr>
 </table>
  <p>&nbsp;</p>
     <div id="box">
       <iframe src="" name="contenido_buscar" width="97%" height="485px" scrolling=yes class="error_list"  id="contenido_buscar" style="" ></iframe>
  </div>
</div>
</body> 
 <?php  
 if ( !empty($_POST['Enviar']) ) {

 }

?>
