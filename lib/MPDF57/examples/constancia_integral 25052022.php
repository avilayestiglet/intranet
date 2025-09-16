-<?php 

require("../../../config/conexionMySql.php");
require("../../../config/class_funciones.php");
require("../../../lib/convertfecha.php");
require("../../../lib/convertnumeros.php");

$classconec= new conexion();  
$codemp=$_REQUEST['cedula']; 
$codigo =($_REQUEST['codigo']);
$fe=date(Y."-".m."-".d);

$prueba="insert into segbitaco (cedula,fecha,hora,item,codigo,fecharecib) values('".$codemp."','".date("Y-m-d")."','".date("H:i:s")."','CONSTANCIA I','".$codigo."','".$fe."')";
$classregistroweb=$classconec->envia_registroweb($prueba);
$cedula=$_REQUEST['cedula']; 

$fe3=date(F); 
if ($fe3=="January") $fe3="Enero";
if ($fe3=="February") $fe3="Febrero";
if ($fe3=="March") $fe3="Marzo";
if ($fe3=="April") $fe3="Abril";
if ($fe3=="May") $fe3="Mayo";
if ($fe3=="June") $fe3="Junio";
if ($fe3=="July") $fe3="Julio";
if ($fe3=="August") $fe3="Agosto";
if ($fe3=="September") $fe3="Septiembre";
if ($fe3=="October") $fe3="Octubre";
if ($fe3=="November") $fe3="Noviembre";
if ($fe3=="December") $fe3="Diciembre";

//////////////////////////////////////////////////////////
$dia1=date(d);
if ($dia1<=10){
//$fe2=date(d);
 
$fe4=date(Y);

$fe5=date(F); 
if ($fe5=="January") $fe5="12";
if ($fe5=="February") $fe5="01";
if ($fe5=="March") $fe5="02";
if ($fe5=="April") $fe5="03";
if ($fe5=="May") $fe5="04";
if ($fe5=="June") $fe5="05";
if ($fe5=="July") $fe5="06";
if ($fe5=="August") $fe5="07";
if ($fe5=="September") $fe5="08";
if ($fe5=="October") $fe5="09";
if ($fe5=="November") $fe5="10";
if ($fe5=="December") $fe5="11";

if($fe5==12){

$fe4=date(Y)-1;}

$dianom=0; 
if ($fe5=="01") $dianom="31";
if ($fe5=="02") $dianom="29";
if ($fe5=="03") $dianom="31";
if ($fe5=="04") $dianom="30";
if ($fe5=="05") $dianom="31";
if ($fe5=="06") $dianom="30";
if ($fe5=="07") $dianom="31";
if ($fe5=="08") $dianom="31";
if ($fe5=="09") $dianom="30";
if ($fe5=="10") $dianom="31";
if ($fe5=="11") $dianom="30";
if ($fe5=="12") $dianom="31";
}

if ($dia1>10 and $dia1<26){

$fe4=date(Y);
$fe5=date(m);
$dianom="15";
}

if ($dia1>25){

$fe4=date(Y);
$fe5=date(m);
$dianom=0; 
if ($fe5=="01") $dianom="31";
if ($fe5=="02") $dianom="29";
if ($fe5=="03") $dianom="31";
if ($fe5=="04") $dianom="30";
if ($fe5=="05") $dianom="31";
if ($fe5=="06") $dianom="30";
if ($fe5=="07") $dianom="31";
if ($fe5=="08") $dianom="31";
if ($fe5=="09") $dianom="30";
if ($fe5=="10") $dianom="31";
if ($fe5=="11") $dianom="30";
if ($fe5=="12") $dianom="31";
}

///////////////////////////////////////////////

$fechnom=$fe4."-".$fe5."-".$dianom;
$anodoc=date(Y);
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
echo $srp="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fechnom."'";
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
$codniv=$rmsrp[13];
$codcon=$rmsrp[2];
$fecnomdes=$rmsrp["fecnomdes"];
$nomban=$rmsrp["nomban"];

$srp3="select fecing from nphojint where codemp='".$cedula."'";
$racum3=$in->select($srp3);
$reracum3=mysql_fetch_array($racum3);
$fecing=fsalida($reracum3[0]);
list($aingreso, $mingreso, $dingreso) = explode("-", $fecing);
if ($mingreso=="01") $mingreso="Enero";
if ($mingreso=="02") $mingreso="Febrero";
if ($mingreso=="03") $mingreso="Marzo";
if ($mingreso=="04") $mingreso="Abril";
if ($mingreso=="05") $mingreso="Mayo";
if ($mingreso=="06") $mingreso="Junio";
if ($mingreso=="07") $mingreso="Julio";
if ($mingreso=="08") $mingreso="Agosto";
if ($mingreso=="09") $mingreso="Septiembre";
if ($mingreso=="10") $mingreso="Octubre";
if ($mingreso=="11") $mingreso="Noviembre";
if ($mingreso=="12") $mingreso="Diciembre";

$srp4="select * from recibo_pago where cedemp='".$cedula."' and fecnom='".$fechnom."'";
$racum4=$in->select($srp4);
$reracum4=mysql_fetch_array($racum4);
$asigna2=$reracum4[0]*2;
$desniv=$reracum4[14];

$srp6="select nomcar from recibo_pago where cedemp='".$cedula."' and fecnom='".$fechnom."' order by asigna desc, saldo desc"; 
$racum6=$in->select($srp6);
$reracum6=mysql_fetch_array($racum6);
$nomcar=$reracum6[0];

$srp5="select asigna,codcon,nomina2 from recibo_pago where cedemp='".$cedula."' and fecnom='".$fechnom."'";
$comp=$in->select($srp5); 
$asig=0;
while($Mostrarnom=mysql_fetch_array($comp)){
$asig ++;
$codigoasig[$asig]=$Mostrarnom['1'];
$montoasig[$asig]=$Mostrarnom['0'];
$codigonom=$Mostrarnom['2'];

}

for ($i = 1 ; $i <= $asig; $i ++){
	if($codigonom=="E01"){
		if ($codigoasig[$i]=="E01") $montoe01=$montoasig[$i];
		if ($codigoasig[$i]=="E15") $montoe15=$montoasig[$i];
		if ($codigoasig[$i]=="E60") $montoe60=$montoasig[$i];
		if ($codigoasig[$i]=="EP4") $montoep4=$montoasig[$i];
		if ($codigoasig[$i]=="E09") $montoe09=$montoasig[$i];
		if ($codigoasig[$i]=="E2V") $montoe2V=$montoasig[$i];
		if ($codigoasig[$i]=="EP2") $montoep2=$montoasig[$i];
		if ($codigoasig[$i]=="CEE") $montocee=$montoasig[$i];
		
	}
	if($codigonom=="A99"){
		if ($codigoasig[$i]=="CEA") $montoe60=$montoasig[$i];
		if ($codigoasig[$i]=="E9P") $montoep4=$montoasig[$i];
		if ($codigoasig[$i]=="EM9") $montoe01=$montoasig[$i];
		if ($codigoasig[$i]=="EP9") $montoep2=$montoasig[$i];
	}
	if($codigonom=="E11"){
		if ($codigoasig[$i]=="E1P") $montoe01=$montoasig[$i];
		if ($codigoasig[$i]=="E42") $montoe15=$montoasig[$i];
		if ($codigoasig[$i]=="E60") $montoe60=$montoasig[$i];
		if ($codigoasig[$i]=="EP4") $montoep4=$montoasig[$i];
		if ($codigoasig[$i]=="E09") $montoep3=$montoasig[$i];
		if ($codigoasig[$i]=="EP2") $montoep3=$montoasig[$i];
		if ($codigoasig[$i]=="DCS") $montoep2=$montoasig[$i];
		if ($codigoasig[$i]=="CEE") $montoe2v=$montoasig[$i];
	}
		
	if($codigonom=="O01"){
		if ($codigoasig[$i]=="O01") $montoe01=$montoasig[$i];
		if ($codigoasig[$i]=="O60") $montoe15=$montoasig[$i];
		if ($codigoasig[$i]=="OPP") $montoe60=$montoasig[$i];
		if ($codigoasig[$i]=="OP4") $montoep4=$montoasig[$i];
		if ($codigoasig[$i]=="O23") $montoe2V=$montoasig[$i];
		if ($codigoasig[$i]=="O24") $montoep2=$montoasig[$i];
		if ($codigoasig[$i]=="O22") $montoe09=$montoasig[$i];
		if ($codigoasig[$i]=="CEO") $montocee=$montoasig[$i];
		if ($codigoasig[$i]=="OPS") $montoops=$montoasig[$i];
	}
	if($codigonom=="E02"){
		if ($codigoasig[$i]=="C01") $montoe01=$montoasig[$i];
		if ($codigoasig[$i]=="CPP") $montoe15=$montoasig[$i];
		if ($codigoasig[$i]=="CP4") $montoep4=$montoasig[$i];
		if ($codigoasig[$i]=="CEC") $montoe60=$montoasig[$i];
		if ($codigoasig[$i]=="CPA") $montoep2=$montoasig[$i];
		if ($codigoasig[$i]=="RSC") $montoe2V=$montoasig[$i];	
		
	}
	
}
$integral=($montoe01+$montoe15+$montoe60+$montoep4+$montoep2+$montoe2v+$montoe09+$montocee+$montoops)*2*19.8334/12;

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

$nomcar2= str_replace("”", '"', $nomcar2);
$nomcar2= str_replace("“", '"', $nomcar2);
$nomcar2= str_replace("á", '&aacute;', $nomcar2); 
$nomcar2= str_replace("Á", '&Aacute;', $nomcar2);
$nomcar2= str_replace("à", '&aacute;', $nomcar2); 
$nomcar2= str_replace("À", '&Aacute;', $nomcar2);
$nomcar2= str_replace("é", '&eacute;', $nomcar2);
$nomcar2= str_replace("è", '&eacute;', $nomcar2);
$nomcar2= str_replace("È", '&Eacute;', $nomcar2);
$nomcar2= str_replace("É", '&Eacute;', $nomcar2);
$nomcar2= str_replace("ì", '&iacute;', $nomcar2);
$nomcar2= str_replace("í", '&iacute;', $nomcar2);
$nomcar2= str_replace("Ì", '&Iacute;', $nomcar2);
$nomcar2= str_replace("Í", '&Iacute;', $nomcar2);
$nomcar2= str_replace("ò", '&oacute;', $nomcar2);
$nomcar2= str_replace("ó", '&oacute;', $nomcar2);
$nomcar2= str_replace("Ó", '&Oacute;', $nomcar2);
$nomcar2= str_replace("Ò", '&Oacute;', $nomcar2);
$nomcar2= str_replace("ù", '&uacute;', $nomcar2);
$nomcar2= str_replace("ú", '&uacute;', $nomcar2);
$nomcar2= str_replace("Ù", '&Uacute;', $nomcar2);
$nomcar2= str_replace("Ú", '&Uacute;', $nomcar2);
$nomcar2= str_replace("ñ", '&ntilde;', $nomcar2);
$nomcar2= str_replace("Ñ", '&Ntilde;', $nomcar2);
$nomcar2= str_replace("ü", '&uuml;', $nomcar2);
$nomcar2= str_replace("Ü", '&Uuml;', $nomcar2);
 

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
$dia2=date(d);
//==============================================================
//==============================================================

include("../mpdf.php");
//izquierda, derecha
$mpdf=new mPDF('c','LETTER','tahomad',25,25,25,25,20,100);  

$mpdf->AliasNbPages();
$mpdf->SetRightMargin (30);
$mpdf->SetLeftMargin (30);
$mpdf->SetTopMargin (18);
$mpdf->SetAutoPageBreak(true,2); 
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

//==============================================================
// ******************ENCABEZADO***************************

$imagen = '
<div width="712" align="right" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/logobiblioteca.GIF" width="946" height="76" align="bottom" />
</div>

';
$mpdf->WriteHTML($imagen);


$tabla3='

<style>
.myfixed3 { position: absolute ; 
	overflow: visible; 
	left: 3; 
	right: 3;
	bottom: 1; 
	padding: 0em; 
	font-size: 22; 
	font-family:tahomad; 
	margin: 0;
}
</style>


<body>
<table align="center" width="700" border="0">
    <tr>
	<td class="myfixed3" font-size="1 px" align="center" height="20"><u><strong>CONSTANCIA DE TRABAJO</strong></u><span></span></div></td>
  </tr>


</table>

</div>
';
$w22=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+60);
$mpdf->WriteHTML($tabla3);


$correlativo2='


	   <p align="justify"  padding="5em" set-font="tahomad">Quien suscribe Director(a) de L&iacute;nea de Gesti&oacute;n Humana del Instituto Aut&oacute;nomo de Bibliotecas en Informaci&oacute;n de Miranda, por medio de la presente hace constar que los datos indicados corresponden a la (el) ciudadana(o) '.$nomemp.', titular de la C&eacute;dula de Identidad No. V-'.$cedula.', quien pertenece a la n&oacute;mina de '.$nomnom.' desde el d&iacute;a '.utf8_decode($aingreso).' de '.utf8_decode($mingreso).' de '.utf8_decode($dingreso).', desempe&ntilde;ando el cargo de '.$nomcar.' adscrito a la '.$desniv.', devengando un sueldo integral de '.numtoletras($integral,2).' BsF. ('.number_format($integral,2).').</p> 
	   
	  
   <p align="justify">Constancia que se expide en la ciudad de Los Teques a los '.$dia2.' d&iacute;as del mes de '.$fe3.' del a&ntilde;o '.$anodoc.'.</p>   
   
  
';

$w2=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+17); 
$stylesheet = file_get_contents('mpdfstylehtml.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo2);

$correlativo55='  
  
<div width="680" align="center" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/firma.gif" width="250" height="116" align="bottom" />
</div>

';
$w20=array(160);
$mpdf->SetX(8);
$mpdf->SetY($lx=$lx+75);
$mpdf->WriteHTML($correlativo55);


$correlativo5='  
  
  
   <p align="center">_________________________________</p>


';

$w5=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+20); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','','11');
$mpdf->WriteHTML($correlativo5);

$correlativo6='  

	<p align="center"><strong> Ulimar Gonz&aacute;lez </strong></p>
';

$w6=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+7); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomad','','11');
$mpdf->WriteHTML($correlativo6);

$correlativo7='  

	<p align="center"><strong>Director(a) de L&iacute;nea de Gesti&oacute;n Humana(E)</strong></p>
';

$w7=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+5); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','','11');
$mpdf->WriteHTML($correlativo7);


$tabla333='

';
$w6=array(160);
$mpdf->SetX(7);
$mpdf->SetY($lx=$lx+6);
$mpdf->Cell(1);
$mpdf->SetFont('tahomabd','',8);
$mpdf->Cell($w[0],4.6,'Designado Mediante Providencia Administrativa Nº040-22 de fecha 01 de Febrero de 2022 ',2,0,'C');


/*$w6=array(160);
$mpdf->SetX(7);
$mpdf->SetY($lx=$lx+3);
$mpdf->Cell(1);
$mpdf->SetFont('tahomabd','',8);
$mpdf->Cell($w[0],4.6,'Gaceta Oficial Nro 4798. Fecha 10 de Enero de 2018',2,0,'C');*/



$tabla33='

';
$w6=array(160);
$mpdf->SetX(7);
$mpdf->SetY($lx=$lx+26);
$mpdf->Cell(1.5);
$mpdf->SetFont('tahomabd','',8);
$mpdf->Cell($w[0],4.6,'NOTA: Válido por seis (6) meses.',2,0,'J');

$imagen2 = '
<div width="712" align="right" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/logoniabim.gif" width="86" height="156" align="bottom" />
</div>

';
$w9=array(160);
$mpdf->SetX(7);
$mpdf->SetY($lx=$lx+9);
$mpdf->Cell(1.5);
$mpdf->WriteHTML($imagen2);


$tabla4='
<div width="712" align="left" style="background-color:#FFFFFF;" >
<img src="../../../imagenes/codigo.gif" width="86" height="36" align="bottom" />
</div>
';
$w8=array(160);
$mpdf->SetX(7);
$mpdf->SetY(255);
$mpdf->Cell(1.5);
$mpdf->WriteHTML($tabla4);


$tabla5='

<style>
.myfixed1 { position: absolute ; 
	overflow: visible; 
	left: 3; 
	right: 3;
	bottom: 1; 
	padding: 0em; 
	font-size: 11; 
	font-family:tahomabd; 
	margin: 0;
}
</style>


<body>
<table align="center" width="700" border="0">
    <tr>
	<td class="myfixed1" font-size="1 px" align="left" height="20">'.$codigo.'<span></span></div></td>
  </tr>
</table>
</div>';

$mpdf->WriteHTML($tabla5);
$mpdf->Output();
exit;
?> 