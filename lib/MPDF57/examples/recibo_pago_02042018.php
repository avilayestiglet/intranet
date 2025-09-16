<?php 

	require("../../../config/conexionMySql.php");
    require("../../../config/class_funciones.php");
	require("../../../lib/convertfecha.php");

$busq=($_REQUEST['bus']);
$cedula=$_REQUEST['cedula'];
$codigo=($_REQUEST['codigo']);
//$cedula=13728932;
$fe2=$busq;	
if(!isset($_GET['otroFormato'])){
	$fe=fentrada($busq);
}else{
	$fe = $_REQUEST['bus'];
}

$classconec= new conexion();	
$prueba="insert into segbitaco (cedula,fecha,hora,item,codigo,fecharecib) values('".$cedula."','".date("Y-m-d")."','".date("H:i:s")."','RECIBO','".$codigo."','".$busq."')"; 
$classregistroweb=$classconec->envia_registroweb($prueba);			

//--------------------------------------					
//INSTANCIA DE LA CLASE QUE SE CONECTA CON SIGA EN ORACLE
//$r=new conect();
//INSTANCIA DE LA CLASE QUE SE CONECTA CON MYSQL
$in= new Conectar();
//**********************
//$src="select * from recibo_cargado where codemp='".$cedula."' and fecnom='".$fe."'";
 
//$msrc=$in->select($src);
	   //DEVUELVO EL N DE REGISTROS DE LA TABLA
//$t=mysql_num_rows($msrc);
$srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."' order by asigna desc, saldo desc"; 
$msrc=$in->select($srp);
$msrp=$in->select($srp);
$t=mysql_num_rows($msrc);
$rmsrp=mysql_fetch_array($msrp);
if($rmsrp != false){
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

		$nomcar= str_replace("”", '"', $nomcar);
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

	$msrp2=$in->select($srp);
while($rows=mysql_fetch_array($msrp2)) {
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


//==============================================================
//==============================================================

include("../mpdf.php");
//izquierda, derecha
$mpdf=new mPDF('c','LETTER',9,'tahomabd',8,7,30,30,20,100);  

$imagen = '
<div width="712" align="right" style="background-color:#FFFFFF;" >
	<img src="../../../imagenes/logobiblioteca2.gif" width="946" height="50" align="bottom" />
</div>';

$mpdf->SetHTMLHeader($imagen);
$mpdf->AliasNbPages();
$mpdf->SetRightMargin (10);
$mpdf->SetLeftMargin (30);
$mpdf->SetTopMargin (30);
$mpdf->SetAutoPageBreak(automatico,35); 
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

//==============================================================
// ******************ENCABEZADO***************************

$html = '<p align="center"; style="color:black; font-family:tahomabd;"><strong>REP&Uacute;BLICA BOLIVARIANA DE VENEZUELA</strong></p>';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+50);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->SetFont('tahomabd','',10);
$mpdf->WriteHTML($html);

$html1 = '<p align="center"; style="color:black; font-family:tahomabd;"><strong>GOBIERNO BOLIVARIANO DEL ESTADO MIRANDA</strong> </p>';

$w=array(160);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+7);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->SetFont('tahomabd','',16);
$mpdf->WriteHTML($html1);

$html2 = '<p align="center"; style="color:black; font-family:tahomabd;"><strong>INSTITUTO AUT&Oacute;NOMO DE BIBLIOTECAS E INFORMACI&Oacute;N DE MIRANDA</strong></p>';

$w=array(160);
$mpdf->SetX(0.5);
$mpdf->SetY($lx=$lx+4);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0]);
$mpdf->SetFont('tahomabd','',16);
$mpdf->WriteHTML($html2);

$encab = '
 	<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
	<thead> 
		<tr> 
			<th colspan="9" > 
				RECIBO DE PAGO
			</th> 
		</tr> 
    </thead> 
	</table>';

$w=array(180);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+8);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(2.5);
$mpdf->SetFont('tahomabd','',16);
$mpdf->WriteHTML($encab);

$correlativo2='
<style>
td { 
	border: 1px solid #000000; 
	padding:0em; 
	text-align:right; 
}
table {
	border-collapse:collapse; 
	text-align:center; 
}
.Estilo1 {font-size: 9%}
.myfi1 {  
	overflow: visible; 
	align: right;
	left: ; 
	bottom: ; 
	border: 1px solid #000000; 
	background-color: #FFffff; 
	padding: 1em; 
	font-family:tahomad; 
	font-size: 10;
	margin: 8;
}
.myfi2 {  
	overflow: visible; 
	align: justify;
	border: 1px solid #000000; 
	background-color: #FFffff; 
	padding: 1em; 
	font-size: 19;
	font-family:tahomabd; 
}

</style>
<div style="clear: both; margin: 0pt; padding: 4pt; "></div>

</table>
<p class="Estilo1">&nbsp;</p>
<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
<table width="710" height="45" align="center">
	<tr>
		<td width="390" align="left" height="40" class="titulo_planilla">
			<p><strong>N&Oacute;MINA:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$nomnom.'  </p>
		</td>
		<td width="310" align="left" height="40">
			<p><strong>DESDE:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.fsalida2($fecnomdes).'  </p>
			<p><strong>HASTA:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.fsalida2($fe2).'  </p>
	</tr>
</table>
 
<div style="clear: both; border: 0px ; margin: 0pt; padding: 0pt; "></div>
  <table width="710" height="35" align="center"> 
	<tr>
		<td width="390" align="left" height="150">
			<p><strong>C&Eacute;DULA DE IDENTIDAD:</strong>&nbsp;</p>
			<p>'.$codemp.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p><strong>NOMBRE DEL TRABAJADOR:</strong>&nbsp;&nbsp;&nbsp;&nbsp;</p>
			<p>'. $nomemp.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
  		    <p><strong>CARGO:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </p>
			<p>'.$nomcar.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p><strong>CENTRO DE PAGO:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
			<p>'.$nomban.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>			         	  
		</td>
		<td width="310" align="left" height="150">
			<p><strong>C&Oacute;DIGO UNIDAD DE ADSCRIPCI&Oacute;N:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
			<p>'.$codniv.'&nbsp;&nbsp;&nbsp;&nbsp;</p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>			 
			<p><strong>NOMBRE UNIDAD DE ADSCRIPCI&Oacute;N:</strong>&nbsp;  </p>
			<p>'.$desniv.'&nbsp;&nbsp;&nbsp;&nbsp;</p> 
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>		   	
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </p>
		</td>
	</tr>
  </table>
<table width="710" SetFont="tahomabd" border="1" height="45" align="center"> 
  <tr>
    <th width="390" >NOMBRE DEL CONCEPTO</th>
    <th width="110">ASIGNACIONES</th>
    <th width="110">DEDUCCIONES</th>
    <th width="90">SALDO</th>
  </tr>
</table>';

$w=array(180);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+2); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahoma','','');
$mpdf->WriteHTML($correlativo2);

$lx=128;
$msrp2=$in->select($srp);
$totasigna=0;
$totdeduc=0;
while($rows=mysql_fetch_array($msrp2)) {
 	$codcon=$rows["codcon"];
	$nomcon=$rows["nomcon"];
	$asigna=$rows["asigna"];
	$deduc=$rows["deduc"];

$acum="select saldo from recibo_acumulado where codemp='".$cedula."' and fechispre='".$fe."' and codcon='".$codcon."'"; 
$racum=$in->select($acum);
$reracum=mysql_fetch_array($racum);
$acumulado=$reracum["saldo"];
$conceptos='
<table width="708" height="55" align="center">
	<tr>
		<td width="385" align="left" style="clear: both; border: 1px solid #ffffff; ">'.utf8_encode($nomcon).'</td>
		<td width="110" align="right" style="clear: both; border: 1px solid #ffffff;  ">'.number_format($asigna,2).'</td>
		<td width="110" align="right" style="clear: both;  border: 1px solid #ffffff; ">'.number_format($deduc, 2).'</td>
		<td width="90" align="right" style="clear: both; border: 1px solid #ffffff; ">'.number_format($acumulado, 2).'</td>
	</tr>
</table>';

$w=array(100);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+5); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);

$totasigna=$totasigna+$asigna;
$totdeduc=$totdeduc+$deduc;
$totacumulado	= $totacumulado+$acumulado;  	
} 
$neto= $totasigna- $totdeduc;
$total='
<style>
td { 
	border: 1px solid #FFffff; 
	padding:0em; 
	text-align:right; 
}
table {
	border: 1px solid #000000; 
	border-collapse:collapse; 
	text-align:center; 
}
.Estilo1 {font-size: 9%}
.myfi1 {  
	overflow: visible; 
	align: right;
	left: ; 
	bottom: ; 
	font-family:tahomabd; 
	font-size: 5;
	margin: 8;
}
.myfi2 {  
	overflow: visible; 
	align: justify;
	border: 1px solid #000000; 
	font-size: 15;
	font-family:tahomabd; 
}
</style>

<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
<table width="710" border="0" height="45" align="center"> 
	<tr>
		<th width="200" align="left">&nbsp;</th>
		<th width="100" align="left">TOTALES:</th>
		<th width="200" align="right">'.number_format($totasigna, 2).'</th>
		<th width="110" align="right">'.number_format($totdeduc, 2).'</th>
		<th width="90" align="left">&nbsp;</th>	
	</tr>	
	</tr>
	</th>   
</table>
<div style="clear: both; margin: 0pt; padding: 7pt;"></div>
<table  width="710" border="0" height="45" align="center"> 
	<tr>
		<th width="200" align="left">&nbsp;</th>
		<th width="150" align="left">NETO A COBRAR:</th>
		<th width="150" align="right">'.number_format($neto, 2).'</th>
		<th width="200" align="left">&nbsp;</th>
	</tr>	
	</tr>
	</th>
</table>';

$w=array(180);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+5); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',8);
$mpdf->WriteHTML($total);

$tabla2='
<style>
td { 
	border: 1px solid #ffffff; 
	padding:0em; 
	text-align:left; 
}
table { 
	border: 0px solid #ffffff; 
	padding:0em; 
	text-align:center; 
}
div {
	padding:1em; 
	margin-bottom: 0em;
	text-align:justify; 
}
.myfixed1 { position: absolute; 
	overflow: visible; 
	left: 3; 
	right: 3;
	bottom: 3; 
	padding: 0em; 
	font-size: 13; 
	font-family:tahomabd; 
	margin: 0;
}
.myfixed2 { position: absolute; 
	overflow: visible; 
	left: 2; 
	right: 3;
	bottom: 3.5;
	font-size: 8; 
	background-gradient: linear #ffffff #ffffff 0 0 0 0;  
	padding: 0em; 
	font-family:tahomabd; 
	margin: 0;
}
</style>
<body>
<div class="myfixed1">
<table align="center" width="700" border="0">
   <tr>
    <td class="myfixed1" font-size="1 px" align="left" height="15"><div align="center"><img src="../../../imagenes/codigo.gif" width="101" height="30" align="" /><span ></span></div></td>
  </tr>
    <tr>
	<td class="myfixed1" font-size="0 px" align="left" height="20"><div align="left">'.$codigo.'<span ></span></div></td>
  </tr>
     <tr>
    <td class="myfixed1" height="40" align="right"><div align="right" ><img src="../../../imagenes/firma.png" width="86" height="86" align="bottom" /><img src="../../../imagenes/logoniabim.gif" width="86" height="156" align="bottom" /></td>
  </tr>

</table>
</div>
</div>';

//$stylesheet = file_get_contents('MPDF57/examples/mpdfstyletables.css');
//$mpdf->WriteHTML($stylesheet,1);	
$mpdf->SetDisplayMode('fullpage');
$mpdf->WriteHTML($tabla2);
$mpdf->Output();

}else{
echo "<link rel='stylesheet' href='../../../css/bootstrap.css'><br><br>";
echo "<div class='container-fluid'>".
		"<div class='row'>".
			"<div class='col-md-12'>".
				"<div class='jumbotron alert-danger'>".
					"<h2>".
						"No posee Recibo de Pago para esta fecha".
					"</h2>".

					"<ul class='list-group'>".
						"<li class='list-group-item'><span class='glyphicon glyphicon-asterisk'></span>Usted no hab&iacutea comenzado para la fecha</li>".
						"<li class='list-group-item'><span class='glyphicon glyphicon-asterisk'></span>Consulte Con el Soporte de Intranet</li>".
					"</ul>".
				"</div>".
			"</div>".
		"</div>".
	 "</div>";
}

//////////////////////////////////////////////////////////////////// tabla html
?> 
