<?php 

if (isset($_GET['cedula'])){
$codemp=$_GET['cedula']; 
}
if(isset ($_REQUEST["buscar"])=="Buscar"){
require("../../config/class_funciones.php");
require("../../lib/convertfecha.php");
$classconec= new conexion();	
$codemp=$_REQUEST['codemp']; 
$busq=($_REQUEST['bus']);
$textfield2=$_POST['textfield2'];
$codigo=($textfield2);
$fe=fentrada($busq);

echo $queryrecibo="select * from segbitaco where codigo='".$textfield2."'";
 $classregistroweb=$classconec->envia_registroweb($queryrecibo);			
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
.Estilo1 {font-size: 10px}
.Estilo2 {font-size: 14px}
body {
	background-image: url(../images/fondo_login.png);
	background-repeat: repeat-x;
}

-->
 </style>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />  
 <form id="form1" name="form1" method="post" action="cargar_recibo_pago.php">
  <p align="center">&nbsp;</p>
  <table width="790" border="1" align="center" bgcolor="#FFFFFF">
  <tr class="tablaformulario"> 
            <th colspan="7"> 
                <div align="center" class="titulo_planilla">Validar Recibo de Pago</div></th> 
    </tr>
    <tr>
      <td width="306"><div align="right" class="Estilo10"><span class="tablaformulario">CÓDIGO:</span> </div></td>
      <td width="468"><span class="tablaformulario">
        <input name="textfield2" type="text" size="20" maxlength="14">
        <input name="codemp" type="hidden" id="codemp" value="<?php echo $codemp; ?>" />
        <input name="fechar" type="hidden" id="fechar" value="<?php echo $_POST['bus']?>" />
        <input name="buscar" type="submit" id="buscar" value="Buscar" />
      </span></td>
<!--    <td width='305' align='center' class='notaFormulario'></br>
        <div align="left"><a target="_blank" href='MPDF57/examples/recibo_pago.php?codemp=<?php echo $codemp ?>&&bus=<?php echo $fechar ?>'> <img src="../../images/imprimir_recibo.jpg" alt='Vista Previa' width='34' height='30' longdesc='Vista Previa en PDF'></a> Ver Recibo de Pago </div></td>
-->    </tr>
  </table>
  
  
</form>

<?php 
//require("conexion/dbo.php");
/*require("conexion/dbms.php");
require("../../lib/convertfecha.php");

$busq=($_REQUEST['bus']);
$cedula=$_REQUEST['codemp'];
$cedula=13728932;
$fe=fentrada($busq);
$fe2=date(Y."-".m."-".d); 

 INSTANCIA DE LA CLASE QUE SE CONECTA CON SIGA EN ORACLE
$r=new conect();
INSTANCIA DE LA CLASE QUE SE CONECTA CON MYSQL
$in= new Connexion();
//**********************
//$src="select * from recibo_cargado where codemp='".$cedula."' and fecnom='".$fe."'";
 
//$msrc=$in->select($src);
	   //DEVUELVO EL N DE REGISTROS DE LA TABLA
//$t=mysql_num_rows($msrc);
$srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."' order by asided"; 
$msrc=$in->select($srp);
$msrp=$in->select($srp);
$t=mysql_num_rows($msrc);
if($t>0){

//$srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."' order by asided"; 
//$msrp=$in->select($srp);
$rmsrp=mysql_fetch_array($msrp);
$codemp=$rmsrp[0];
$nomemp=$rmsrp[1];
$nomnom=$rmsrp[11];
$nomcar=$rmsrp[4];
$codniv=$rmsrp[13];
$desniv=$rmsrp[14];
$fecnomdes=$rmsrp["fecnomdes"];
 $nomban=$rmsrp["nomban"];

}
*/
?>