<?php 


if (isset($_GET['cedula'])){

$codemp=$_GET['cedula']; 
//$codemp=13728932; 
}
if (isset($_GET['codemp'])){
 $codemp=$_GET['codemp']; }
 if (isset($_POST['codemp'])){
 $codemp=$_POST['codemp']; }
 
 if (isset($_GET['fechar'])){
 $fechar=$_GET['fechar']; }
 if (isset($_POST['fechar'])){
 $fechar=$_POST['fechar']; }

include("../mpdf.php");
//izquierda, derecha
$mpdf=new mPDF('c','LETTER',8,12,30,30,30,30); 
$mpdf->AliasNbPages();
$mpdf->SetRightMargin (30);
$mpdf->SetLeftMargin (30);
$mpdf->SetTopMargin (30);
$mpdf->SetAutoPageBreak(automatico,35); 
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

$mpdf->SetHTMLFooter($imagen,'O');

//==============================================================
// ******************ENCABEZADO***************************

$encab1 = '
<body>
<div align="center"><strong>REPUBLICA BOLIVARIANA DE VENEZUELA</strong></div>
</body>
';

$w=array(130);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+10);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->WriteHTML($encab1);

$encab2 = '
<body>
<div align="center"><strong>GOBIERNO BOLIVARIANO DEL ESTADO MIRANDA</strong></div>
</body>
';

$w=array(130);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+10);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.2);
$mpdf->SetFont('tahomabd','',14);
$mpdf->WriteHTML($encab2);

$encab3 = '
<body>
<div align="center"><strong>INSTITUTO AUTONOMO DE BIBLIOTECAS E INFORMACION DE MIRANDA</strong></div>
</body>
';

$w=array(130);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+10);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->WriteHTML($encab3);

$encab = '
<body>
<div align="center"><strong>RECIBO DE PAGO</strong></div>
</body>
';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+10);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->WriteHTML($encab);



//////////////////////////////////
$tabla2='
<style>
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
	padding: 1.5em; 
	font-size: 14; 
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
<table align="center" width="500" border="0">
  <tr>
    <td class="myfixed1" font-size="14px" align="center" height="20"><div align="center"><span >Atentamente</span></div></td>
  </tr>
    <tr>
    <td  font-size="14px" align="center" height="3" ><div align="center" height="3"><strong>OOO</strong></div></td>
  </tr>
<tr>
    <td  font-size="14px" align="center" height="3" ><div align="center" height="3"><strong>OOUUU</strong></div></td>
  </tr>
  <tr>
    <td class="myfixed2" align="right" height="3" ><div align="right" height="3">XXXXXXXXXXXX</div></td>
 </td>
  </tr>
  
  <tr>
    <td height="40"><img src="../images/logoiabim.GIF" width="186" height="86" align="bottom" /></td>
  </tr>
</table>


</div>

';
//$stylesheet = file_get_contents('MPDF57/examples/mpdfstyletables.css');
//$mpdf->WriteHTML($stylesheet,1);	
$mpdf->SetDisplayMode('fullpage');
$mpdf->WriteHTML($tabla2);

$mpdf->Output();
//////////////////////////////////////////////////////////////////// tabla html
?> 
