<?php 
//require("conexion/dbo.php");
require("../../conexion/dbms.php");
require("../../../../lib/convertfecha.php");

if(isset ($_REQUEST["buscar"])=="Enviar"){
$busq=($_REQUEST['bus']);
$cedula=$_REQUEST['codemp'];
//$cedula=13728932;
$fe=fentrada($busq);
$fe2=date(Y."-".m."-".d); 

 //INSTANCIA DE LA CLASE QUE SE CONECTA CON SIGA EN ORACLE
//$r=new conect();
//INSTANCIA DE LA CLASE QUE SE CONECTA CON MYSQL
$in= new Connexion();
//**********************
//$src="select * from recibo_cargado where codemp='".$cedula."' and fecnom='".$fe."'";
 
//$msrc=$in->select($src);
	   //DEVUELVO EL N DE REGISTROS DE LA TABLA
//$t=mysql_num_rows($msrc);
echo $srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fe."' order by asided"; 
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

 
}}

include("../mpdf.php");
//izquierda, derecha
$mpdf=new mPDF('c','LETTER',8,'',8,15,67,67,20,15);  
$mpdf->SetDisplayMode('fullpage','two');
$mpdf->mirrorMargins = 1;

$imagen = '
<div align="right" style="background-color:#FFFFFF;" >
<img src="../../../../images/logobiblioteca.GIF" width="206" height="76" align="bottom" />
</div>

';
$mpdf->SetHTMLHeader($imagen);
$mpdf->AliasNbPages();
$mpdf->SetRightMargin (30);
$mpdf->SetLeftMargin (30);
$mpdf->SetTopMargin (30);
$mpdf->SetAutoPageBreak(automatico,35); 
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

//==============================================================
// ******************ENCABEZADO***************************

$html = '
<p align="center"; style="color:black; font-family:tahomad;"> REPUBLICA BOLIVARIANA DE VENEZUELA </p>
';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+35);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->WriteHTML($html);


$html1 = '
<p align="center"; style="color:black; font-family:tahomad;"> GOBIERNO BOLIVARIANO DEL ESTADO MIRANDA </p>
';

$w=array(160);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+7);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->WriteHTML($html1);


$html2 = '
<p align="center"; style="color:black; font-family:tahomad;"> INSTITUTO AUTONOMO DE BIBLIOTECAS E INFORMACION DE MIRANDA </p>
';

$w=array(100);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+5);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0]);
$mpdf->WriteHTML($html2);



$encab = '
 	<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
	<thead> 
        <tr> 
            <th colspan="9" class="titulo_planilla"> 
                 RECIBO DE PAGO</th> 
      </tr> 
    </thead> 
    <tr class="tablaformulario"> 
        <th width="7%"><div align="left">N&oacute;mina</div></th> 
      <th colspan="2"><div align="left"><?php echo $nomnom; ?></div>        </th> 
        <th width="17%"><div align="right">Desde</div></th> 
        <td width="9%"><div align="left"><?php echo fsalida2($fecnomdes); ?></span></td>
      <th width="8%"><div align="right">Hasta</div></th>
      <td width="20%"><div align="left"><?php echo fsalida2($fe); ?></span></td> 
    </tr> 
';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+20);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(1.5);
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
	font-family:Tahoma; 
	font-size: 11;
	margin: 8;
}
.myfi2 {  
	overflow: visible; 
	align: justify;
	border: 1px solid #000000; 
	background-color: #FFffff; 
	padding: 1em; 
	font-size: 11;
	font-family:Tahoma; 
}

</style>
<div style="clear: both; margin: 0pt; padding: 0pt; "></div>

 </table>
  <p class="Estilo1">&nbsp;</p>
<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
  <table align="center">
    <tr>
      <td width="400" height="40" align="left"><div > Nomina : '.$codemp.' '.utf8_decode(strtoupper($uniemisora)).'</div></td>
      <td width="200" align="left"> Desde : '.utf8_decode($fe).'</td>
	  
    </tr>
      </table>
  <p class="Estilo1">&nbsp;</p>
<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
  <table width="600" height="45" align="center"> 
    <tr >
      <td width="100" align="left" height="150">
        Cedula de Identidad :  '.$codemp.' 	 
       	Nombre del Trabajador :  '.$codemp.'
	 	</td>
     
  </tr>
  </table>
';
$w=array(180);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+5); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',11);
$mpdf->WriteHTML($correlativo2);



$tabla2='
<style>
td { 
	border: 1px solid #ffffff; 
	padding:0em; 
	text-align:left; 
}
table { 
	border: 1px solid #ffffff; 
	padding:0em; 
	text-align:right; 
}
div {
	padding:1em; 
	margin-bottom: 0em;
	text-align:justify; 
}
.myfixed1 { position: absolute; 
	overflow: visible; 
	left: 1; 
	right: 1;
	bottom: 1; 
	padding: 1em; 
	font-size: 10; 
	font-family:Tahoma; 
	margin: 0;
}
.myfixed2 { position: absolute; 
	overflow: visible; 
	left: 3; 
	right: 3;
	bottom: 3.5;
	font-size: 10; 
	background-gradient: linear #ffffff #ffffff 0 0 0 0;  
	padding: 0em; 
	font-family:Tahoma; 
	margin: 0;
}
</style>

<body>

<div class="myfixed1">
     <tr>
    <td height="40"><div align="left" ><img src="../../../../images/logoniabim.GIF" width="10" height="76" align="bottom" />
  </tr>
</table>

</div>
</div>

';

//$stylesheet = file_get_contents('MPDF57/examples/mpdfstyletables.css');
//$mpdf->WriteHTML($stylesheet,1);	
$mpdf->SetDisplayMode('fullpage');
$mpdf->WriteHTML($tabla2);

$mpdf->Output();
//////////////////////////////////////////////////////////////////// tabla html
?> 