<?php 

if (isset($_GET['cedula'])){
$codemp=$_GET['cedula']; 
}
if(isset ($_REQUEST["buscar"])=="Enviar"){
require("../../config/class_funciones.php");
require("../../lib/convertfecha.php");
$classconec= new conexion();	
$codemp=$_REQUEST['codemp']; 
$busq=($_REQUEST['bus']);
$codigo=(date("Ymd")).(date("His"));
$fe=fentrada($busq);

$prueba="insert into segbitaco (cedula,fecha,hora,item,codigo,fecharecib) values('".$codemp."','".date("Y-m-d")."','".date("H:i:s")."','RECIBO','".$codigo."','".$fe."')"; 

 $classregistroweb=$classconec->envia_registroweb($prueba);			
?>
<script language="javascript">
target="_blank"
location.href="MPDF57/examples/recibo_pago.php?codemp=<?php echo $codemp ?>&&bus=<?php echo $busq ?>&&codigo=<?php echo $codigo ?>";

</script>
<?php
}

?> 
 
 <style type="text/css">
<!--
@import url("../../css/table-utils.css");
@import url("../../css/main.css");
body {
	background-image: url(../images/fondo_login.png);
	background-repeat: repeat-x;
}
.Estilo3 {
	font-family: Tahoma;
	font-size: 12px;
}
.Estilo5 {color: #F0F0F0}

-->
 </style>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />  
  
<body> 

<tr class="tablaformulario"> 
  <th colspan="9">  
         <tr>
        <td width="19%" align="center" valign="middle" bordercolor=""><div align="left">                   
 <form id="form1" name="form1" method="post" action="cargar_recibo_pago.php" target="contenido_buscar">
 
 <table width="711" border="0" align="center" bgcolor="#FFFFFF">
 
    <tr>
      <td width="232"><div align="right" class="Estilo10"><span class="tablaformulario Estilo3">FECHA DEL RECIBO:</span> </div></td>
      <td width="412"><span class="tablaformulario">
        <label>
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
        </label>
        <input name="codemp" type="hidden" id="codemp" value="<?php echo $codemp; ?>" />
        <input name="fechar" type="hidden" id="fechar" value="<?php echo $_POST['bus']?>" />
        <input name="buscar" type="submit" id="buscar" value="Enviar" />
      </span></td>
<!--    <td width='305' align='center' class='notaFormulario'></br>
        <div align="left"><a target="_blank" href='MPDF57/examples/recibo_pago.php?codemp=<?php echo $codemp ?>&&bus=<?php echo $fechar ?>'> <img src="../../images/imprimir_recibo.jpg" alt='Vista Previa' width='34' height='30' longdesc='Vista Previa en PDF'></a> Ver Recibo de Pago </div></td>
-->    </tr>
  </table>
  </form>
  </div>
   
 <p>&nbsp;</p>
 <div>       
<div class="box">
  <iframe src="" name="contenido_buscar" width="95%" height="500px" align="justify" scrolling=yes class="error_list"  id="contenido_buscar"></iframe>
</div>
 </div>
  </body>   
 <?php  
 if ( !empty($_POST['Enviar']) ) {

 }

?>
