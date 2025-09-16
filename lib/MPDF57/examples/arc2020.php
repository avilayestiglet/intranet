<?php 

	require("../../../config/conexionMySql.php");
    require("../../../config/class_funciones.php");
	require("../../../lib/convertfecha.php");

$codigo=(date("Ymd")).(date("His"));
//$codigo=20170322113523;
//$cedula=6874511;
$cedula=$_REQUEST['cedula'];
$busq='15-12-2019';
	$fe=fentrada($busq);
$classconec= new conexion();	
$in= new Conectar();	

$prueba="insert into segbitaco (cedula,fecha,hora,item,codigo,fecharecib) values('".$cedula."','".date("Y-m-d")."','".date("H:i:s")."','ARC','".$codigo."','".$busq."')"; 
$classregistroweb=$classconec->envia_registroweb($prueba);			

$srp="select codniv, nomemp from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."'group by cedemp"; 
		$queryBd= $in->select($srp);
		$querynum= $in->select($srp);

$t=mysql_num_rows($querynum);
//		$rmsrc=mysql_fetch_array($queryBd);

//var_dump($t);
  if($t>0){
	$rmsrc=mysql_fetch_array($queryBd);
	$codniv=$rmsrc[0];
	$nomemp=$rmsrc[1];
  }
		$nomemp= str_replace("”", '"', $nomemp);
		$nomemp= str_replace("“", '"', $nomemp);
		$nomemp= str_replace("á", '&aacute;', $nomemp); 
		$nomemp= str_replace("Á", '&Aacute;', $nomemp);
		$nomemp= str_replace("à", '&aacute;', $nomemp); 
		$nomemp= str_replace("À", '&Aacute;', $nomemp);
		$nomemp= str_replace("é", '&eacute;', $nomemp);
		$nomemp= str_replace("è", '&eacute;', $nomemp);
		$nomemp= str_replace("È", '&Eacute;', $nomemp);
		$nomemp= str_replace("É", '&Eacute;', $nomemp);
		$nomemp= str_replace("ì", '&iacute;', $nomemp);
		$nomemp= str_replace("í", '&iacute;', $nomemp);
		$nomemp= str_replace("Ì", '&Iacute;', $nomemp);
		$nomemp= str_replace("Í", '&Iacute;', $nomemp);
		$nomemp= str_replace("ò", '&oacute;', $nomemp);
		$nomemp= str_replace("ó", '&oacute;', $nomemp);
		$nomemp= str_replace("Ó", '&Oacute;', $nomemp);
		$nomemp= str_replace("Ò", '&Oacute;', $nomemp);
		$nomemp= str_replace("ù", '&uacute;', $nomemp);
		$nomemp= str_replace("ú", '&uacute;', $nomemp);
		$nomemp= str_replace("Ù", '&Uacute;', $nomemp);
		$nomemp= str_replace("Ú", '&Uacute;', $nomemp);
		$nomemp= str_replace("ñ", '&ntilde;', $nomemp);
		$nomemp= str_replace("Ñ", '&Ntilde;', $nomemp);
		$nomemp= str_replace("ü", '&uuml;', $nomemp);
		$nomemp= str_replace("Ü", '&Uuml;', $nomemp);

//--------------------------------------					
//INSTANCIA DE LA CLASE QUE SE CONECTA CON SIGA EN ORACLE
//$r=new conect();
//INSTANCIA DE LA CLASE QUE SE CONECTA CON MYSQL
/*$in= new Conectar();
//**********************
$src="select * from recibo_cargado where codemp='".$cedula."' and fecnom='".$fe."'";
$msrc=$in->select($src);
	   //DEVUELVO EL N DE REGISTROS DE LA TABLA
$t=mysql_num_rows($msrc);
$srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."' order by asigna desc, saldo desc"; 
$msrc=$in->select($srp);
$msrp=$in->select($srp);
$t=mysql_num_rows($msrc);
$rmsrp=mysql_fetch_array($msrp);
if($rmsrp != false){
if($t>0){
*/
		//$srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."' order by asided"; 
		//$msrp=$in->select($srp);
		//$rmsrp=mysql_fetch_array($msrp);
		//$codemp=$rmsrp[0];
		//$nomemp=$rmsrp[1];
		//$nomnom=$rmsrp[11];
		//$nomcar=$rmsrp[4];
		//$codniv=$rmsrp[13];
		//$desniv=$rmsrp[14];
		//$fecnomdes=$rmsrp["fecnomdes"];
		//$nomban=$rmsrp["nomban"];

/*		$nomcar= str_replace("”", '"', $nomcar);
		$nomcar= str_replace("“", '"', $nomcar);
		$nomcar= str_replace("á", '&aacute;', $nomcar); 
		$nomcar= str_replace("Á", '&Aacute;', $nomcar);
		$nomcar= str_replace("à", '&aacute;', $nomcar); 
		$nomcar= str_replace("À", '&Aacute;', $nomcar);
		$nomcar= str_replace("é", '&eacute;', $nomcar);
		$nomcar= str_replace("è", '&eacute;', $nomcar);
		$nomcar= str_replace("È", '&Eacute;', $nomcar);
		$nomcar= str_replace("É", '&Eacute;', $nomcar);
		$nomcar= str_replace("ì", '&iacute;', $nomcar);
		$nomcar= str_replace("í", '&iacute;', $nomcar);
		$nomcar= str_replace("Ì", '&Iacute;', $nomcar);
		$nomcar= str_replace("Í", '&Iacute;', $nomcar);
		$nomcar= str_replace("ò", '&oacute;', $nomcar);
		$nomcar= str_replace("ó", '&oacute;', $nomcar);
		$nomcar= str_replace("Ó", '&Oacute;', $nomcar);
		$nomcar= str_replace("Ò", '&Oacute;', $nomcar);
		$nomcar= str_replace("ù", '&uacute;', $nomcar);
		$nomcar= str_replace("ú", '&uacute;', $nomcar);
		$nomcar= str_replace("Ù", '&Uacute;', $nomcar);
		$nomcar= str_replace("Ú", '&Uacute;', $nomcar);
		$nomcar= str_replace("ñ", '&ntilde;', $nomcar);
		$nomcar= str_replace("Ñ", '&Ntilde;', $nomcar);
		$nomcar= str_replace("ü", '&uuml;', $nomcar);
		$nomcar= str_replace("Ü", '&Uuml;', $nomcar);
		 

		$nomemp= str_replace("”", '"', $nomemp);
		$nomemp= str_replace("“", '"', $nomemp);
		$nomemp= str_replace("á", '&aacute;', $nomemp); 
		$nomemp= str_replace("Á", '&Aacute;', $nomemp);
		$nomemp= str_replace("à", '&aacute;', $nomemp); 
		$nomemp= str_replace("À", '&Aacute;', $nomemp);
		$nomemp= str_replace("é", '&eacute;', $nomemp);
		$nomemp= str_replace("è", '&eacute;', $nomemp);
		$nomemp= str_replace("È", '&Eacute;', $nomemp);
		$nomemp= str_replace("É", '&Eacute;', $nomemp);
		$nomemp= str_replace("ì", '&iacute;', $nomemp);
		$nomemp= str_replace("í", '&iacute;', $nomemp);
		$nomemp= str_replace("Ì", '&Iacute;', $nomemp);
		$nomemp= str_replace("Í", '&Iacute;', $nomemp);
		$nomemp= str_replace("ò", '&oacute;', $nomemp);
		$nomemp= str_replace("ó", '&oacute;', $nomemp);
		$nomemp= str_replace("Ó", '&Oacute;', $nomemp);
		$nomemp= str_replace("Ò", '&Oacute;', $nomemp);
		$nomemp= str_replace("ù", '&uacute;', $nomemp);
		$nomemp= str_replace("ú", '&uacute;', $nomemp);
		$nomemp= str_replace("Ù", '&Uacute;', $nomemp);
		$nomemp= str_replace("Ú", '&Uacute;', $nomemp);
		$nomemp= str_replace("ñ", '&ntilde;', $nomemp);
		$nomemp= str_replace("Ñ", '&Ntilde;', $nomemp);
		$nomemp= str_replace("ü", '&uuml;', $nomemp);
		$nomemp= str_replace("Ü", '&Uuml;', $nomemp);
		 
		$desniv= str_replace("”", '"', $desniv);
		$desniv= str_replace("“", '"', $desniv);
		$desniv= str_replace("á", '&aacute;', $desniv); 
		$desniv= str_replace("Á", '&Aacute;', $desniv);
		$desniv= str_replace("à", '&aacute;', $desniv); 
		$desniv= str_replace("À", '&Aacute;', $desniv);
		$desniv= str_replace("é", '&eacute;', $desniv);
		$desniv= str_replace("è", '&eacute;', $desniv);
		$desniv= str_replace("È", '&Eacute;', $desniv);
		$desniv= str_replace("É", '&Eacute;', $desniv);
		$desniv= str_replace("ì", '&iacute;', $desniv);
		$desniv= str_replace("í", '&iacute;', $desniv);
		$desniv= str_replace("Ì", '&Iacute;', $desniv);
		$desniv= str_replace("Í", '&Iacute;', $desniv);
		$desniv= str_replace("ò", '&oacute;', $desniv);
		$desniv= str_replace("ó", '&oacute;', $desniv);
		$desniv= str_replace("Ó", '&Oacute;', $desniv);
		$desniv= str_replace("Ò", '&Oacute;', $desniv);
		$desniv= str_replace("ù", '&uacute;', $desniv);
		$desniv= str_replace("ú", '&uacute;', $desniv);
		$desniv= str_replace("Ù", '&Uacute;', $desniv);
		$desniv= str_replace("Ú", '&Uacute;', $desniv);
		$desniv= str_replace("ñ", '&ntilde;', $desniv);
		$desniv= str_replace("Ñ", '&Ntilde;', $desniv);
		$desniv= str_replace("ü", '&uuml;', $desniv);
		$desniv= str_replace("Ü", '&Uuml;', $desniv);
	}
*/
	//$msrp2=$in->select($srp);
/*while($rows=mysql_fetch_array($msrp2)) {
 	$codcon=$rows["codcon"];
	$nomcon=$rows["nomcon"];
	$asigna=$rows["asigna"];
	$deduc=$rows["deduc"];

	$acum="select saldo from recibo_acumulado where codemp='".$cedula."' and fechispre='".$fe."' and codcon='".$codcon."' order by saldo desc"; 
	$racum=$in->select($acum);
	$reracum=mysql_fetch_array($racum);
	$acumulado=$reracum["saldo"];

	$totasigna	= $totasigna+$asigna;
	$totdeduc	= $totdeduc+$deduc;
	$totacumulado	= $totacumulado+$acumulado;  	
} 
$neto= $totasigna- $totdeduc;
*/

//==============================================================
//==============================================================

include("../mpdf.php");
$mpdf=new mPDF('L','LETTER',9,'tahomabd',8,10,10,10,10,100);  
$mpdf->AliasNbPages();
$mpdf->SetRightMargin (10);
$mpdf->SetLeftMargin (10);
$mpdf->SetTopMargin (3);
$mpdf->AddPage('L','','','','',10,10,1,1,18,12);
$mpdf->Ln();
$fecha=(date("Y-m-d"));
$hora=(date("H:i:s"));

//==============================================================
// ******************ENCABEZADO***************************
$imagen = '
<div width="1306" height="30" align="right" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/logobibliotecah.GIF" width="1306" height="30" align="bottom" />
</div>

';
$mpdf->WriteHTML($imagen);

$html = '
 	<table id="" border="0" cellpadding="1" cellspacing="1" width="100%"> 
	<thead> 
		<tr> 
			<th>
			<p colspan="10"><u>COMPROBANTE DE RETENCI&Oacute;N</u></p>
			<p colspan="6">Per&iacute;odo de 01/2019 A 12/2019</p>
			</th> 
		</tr> 
    </thead> 
	</table>';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+33);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->SetFont('tahomabd','',19);
$mpdf->WriteHTML($html);

$html2 = '
<table id="" border="0" width="100" align="right"> 
	<thead> 
		<tr> 
			<td>P&aacute;gina</td>
            <td><div align="right"> 1 de 1</div></td>
		</tr> 
              <tr>
                <td>Fecha</td>
                <td>'.fsalida2($fecha).'</td>
              </tr>
              <tr>
                <td>Hora</td>
                <td>'.($hora).'</td>
              </tr>
    </thead> 
	</table>

';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->SetFont('tahomabd','',19);
$mpdf->WriteHTML($html2);


$encab = '
<style type="text/css">
<!--
.Estilo1 {font-size: 12px}
.Estilo2 {font-size: 14px;}
-->
</style>

 	<table id="" border="0"  width="100%"> 
	<thead> 
		<tr> 
			<td  align="left"> 
				<p >Trabajador&nbsp;&nbsp;&nbsp;&nbsp;'.$nomemp.'&nbsp;&nbsp;&nbsp;&nbsp;C.I. &nbsp;&nbsp;&nbsp;&nbsp;'.$cedula.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Unidad Funcional&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; '.$codniv.'</p>
				<p><img src="images/barra2.png" width="1000" height="1" /></p>
				<p>&nbsp;</p>
				<p >Organismo &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Agente de Retenci&oacute;n &nbsp;&nbsp; </p>
				<p>INSTITUTO AUT&Oacute;NOMO DE BIBLIOTECAS E INFORMACI&Oacute;N DE MIRANDA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; LAURA MOLERO &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;G-20000574-2</p>
				<p><img src="images/barra2.png" width="1000" height="1" /></p>
				<p>&nbsp;</p>
				<p>Direcci&oacute;n &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				Zona Postal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Telefono </p>
				<p>AV. LA HOYADA COMPLEJO CULTURAL CECILIO ACOSTA BIBLIOTECA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 1202 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0212-3235733 / 02123217443</p>
				<p>CENTRAL CECILIO ACOSTA, PISO 2 LOS TEQUES EDO. MIRANDA</p>
				<p>&nbsp;</p>
				<p >Estado o Entidad &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ciudad o Lugar &nbsp;&nbsp; </p>
				<p>LOS TEQUES - ESTADO MIRANDA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; VENEZUELA</p>
				<p><img src="images/barra2.png" width="1000" height="1" /></p>
			</td> 
		</tr> 
    </thead> 
</table>
';

$w=array(180);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+15);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->SetFont('tahomabd','',11);
$mpdf->WriteHTML($encab);

$encab2 = '
<style type="text/css">
<!--
.Estilo1 {font-size: 12px}
.Estilo2 {font-size: 14px;}
-->
</style>
</table>
<table width="1000" border="0" bordercolor="#BDF9F9" bgcolor="#BDF9F9">
  <tr>
    <td align="center" width="80" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Mes</div></td>
    <td align="center" width="150" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Remuneraciones Pagadas Abonadas en Cuenta</div></td>
    <td align="center" width="101" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Porcentaje de Retenci&oacute;n</div></td>
    <td align="center" width="80" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Impuesto Retenido</div></td>
    <td align="center" width="262" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Remuneraciones Pagadas abonadas en Cuentas Acumuladas</div></td>
    <td align="center" width="150" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Impuestos Retenidos Acumulados</div></td>
  </tr>
</table>
 
';

$w=array(180);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+45);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->WriteHTML($encab2);

//////////////////////////////////////////////////////////////////////////////////////////////////
$lx=95;
$msrp2=$in->select($srp);
$sueldo='SUELDO';

function aBolivares( $monto ) {
     return( " " . number_format( $monto, 2, ",", "." ) );
}
$mes=1;
while($mes < 13) {

	if($mes = 1) 	{
	$nommes='Enero';
	$fechama='2019-01';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0];
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
	}
	if($mes = 2)	{
	$nommes='Febrero';
	$fechama='2019-02';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0]/100;
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0]/100;
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 3)	{
	$nommes='Marzo';
	$fechama='2019-03';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0]/100;
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 4)	{
	$nommes='Abril';
	$fechama='2019-04';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0]/100;
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;  </div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 5)	{
	$nommes='Mayo';
	$fechama='2019-05';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0]/100;
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; </div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 6)	{
	$nommes='Junio';
	$fechama='2019-06';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0]/100;
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;  </div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 7)	{
	$nommes='Julio';
	$fechama='2019-07';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0]/100;
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; </div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 8)	{
	$nommes='Agosto';
	$fechama='2019-08';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0];
$acumulado2=$acumulado2+$acumulado;
$acumulado3=$acumulado2;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado/1000,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2/1000,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>	
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}

	if($mes = 9)	{
	$nommes='Septiembre';
	$fechama='2019-09';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0];
$acumulado2=$acumulado2/1000+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'</div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 10)	{
	$nommes='Octubre';
	$fechama='2019-10';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0];
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;&nbsp;&nbsp; &nbsp;</div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 11)	{
	$nommes='Noviembre';
	$fechama='2019-11';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0];
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;</div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}
	if($mes = 12)	{
	$nommes='Diciembre';
	$fechama='2019-12';
$arc="select sum(a.asigna) from recibo_pago a
join arccon b 
on a.codcon=b.codcon
where a.cedemp='".$cedula."' AND 
DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rarc=$in->select($arc);
$rerarc=mysql_fetch_array($rarc);
$acumulado=$rerarc[0];
$acumulado2=$acumulado2+$acumulado;

$islr="select sum(a.saldo) from recibo_pago a
join arcislr b 
on a.codcon=b.codconpor where a.cedemp='".$cedula."' 
AND DATE_FORMAT(a.FECNOM,'%Y-%m')='".$fechama."' and b.codnom=a.nomina2"; 
$rislr=$in->select($islr);
$rerislr=mysql_fetch_array($rislr);
$montoislr=$rerislr[0];
$montoislr2=$montoislr2+$montoislr;

$porcentaje=($montoislr*100)/$acumulado;
//var_dump($islr);
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="60" align="left"><div>'.$nommes.'&nbsp;</div></td>
    <td  width="160" align="right"><div>'.aBolivares($acumulado,2).'</div></td>
    <td  width="121" align="center"><div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.aBolivares($porcentaje,2).'</div></td>
    <td  width="80" align="right"><div>'.aBolivares($montoislr,2).'</div></td>
    <td  width="262"  align="right"><div>'.aBolivares($acumulado2,2).'</div></td>
    <td  width="150"  align="right"><div>'.aBolivares($montoislr2,2).'</div></td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
}

$mes= $mes+1;  	
} 

$imagen2 = '
<div width="1300" align="right" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/logoniabim.gif" width="86" height="156" align="bottom" />
</div>

';
$mpdf->SetY(172);
$mpdf->WriteHTML($imagen2);

$correlativo55='  
  
<div width="1300" align="center" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/firma.gif" width="236" height="126" align="bottom" />
</div>

';
$mpdf->SetX(8);
$mpdf->SetY(173);
$mpdf->WriteHTML($correlativo55);


$tabla2='
<body>
<table align="center" width="1000" border="0">
      <tr>
	<td align="center" font-size="12 px" height="20"></td>
  </tr>
        <tr>
	<td align="center" font-size="12 px" height="20"></td>
  </tr>
       <tr>
	<td align="center" font-size="12 px" height="20">FIRMA Y SELLO DEL AGENTE DE RETENCION</td>
  </tr>
</table>
</div>
</div>';

$mpdf->SetY(190); 
$mpdf->WriteHTML($tabla2);

$mpdf->Output();

//////////////////////////////////////////////////////////////////// tabla html
?> 
