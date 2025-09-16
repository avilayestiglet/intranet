<?php 
set_time_limit(0); 
require("../../conexion/dbms.php");
require("../../../../lib/convertfecha.php");
require("../../../../lib/convertnumeros.php");


$cedula1=($_REQUEST['textfield']);
$cedula2=$_REQUEST['textfield2'];
$cargo=$_REQUEST['textfield3'];
$nivel=$_REQUEST['textfield4'];
$fecha=($_REQUEST['text1']);
$uno=substr($fecha, 0, 2);
$dos=substr($fecha, 3, 2);
$tres=substr($fecha, 6, 4);

$dos=date(m); 
if ($dos=="01") $dos="Enero";
if ($dos=="02") $dos="Febrero";
if ($dos=="03") $dos="Marzo";
if ($dos=="04") $dos="Abril";
if ($dos=="05") $dos="Mayo";
if ($dos=="06") $dos="Junio";
if ($dos=="07") $dos="Julio";
if ($dos=="08") $dos="Agosto";
if ($dos=="09") $dos="Septiembre";
if ($dos=="10") $dos="Octubre";
if ($dos=="11") $dos="Noviembre";
if ($dos=="12") $dos="Diciembre";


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
if ($fe5=="02") $dianom="28";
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
if ($fe5=="02") $dianom="28";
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
$in= new Connexion();
//**********************

include("../mpdf.php");
$mpdf=new mPDF('c','LETTER','tahomad',25,25,25,25,20,15);  
$mpdf->SetRightMargin (30);
$mpdf->SetLeftMargin (30);
$mpdf->SetTopMargin (18);
$mpdf->Footer();
$mpdf->Ln();

if (($cedula1 == 'Seleccione') and ($cedula2 == 'Seleccione') and ($cargo == 'Seleccione') and ($nivel == 'Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim order by cedemp";
$msrc2=$in->select($srp2);
}

else if (($cedula1 !='Seleccione') and ($cedula2 !='Seleccione') and ($cargo =='Seleccione') and ($nivel =='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where cedemp >='".$cedula1."' and cedemp <='".$cedula2."' order by cedemp";
$msrc2=$in->select($srp2);
}
else if (($cedula1 !='Seleccione') and ($cedula2 !='Seleccione') and ($cargo !='Seleccione') and ($nivel =='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where cedemp >='".$cedula1."' and cedemp <='".$cedula2."' and nomcar='".$cargo."' order by cedemp";
$msrc2=$in->select($srp2);
}
else if (($cedula1 !='Seleccione') and ($cedula2 !='Seleccione') and ($cargo =='Seleccione') and ($nivel !='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where cedemp >='".$cedula1."' and cedemp <='".$cedula2."' and desniv='".$nivel."'order by cedemp";
$msrc2=$in->select($srp2);
}
else if (($cedula1 !='Seleccione') and ($cedula2 !='Seleccione') and ($cargo !='Seleccione') and ($nivel !='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where cedemp >='".$cedula1."' and cedemp <='".$cedula2."' and nomcar='".$cargo."' and desniv='".$nivel."' order by cedemp";
$msrc2=$in->select($srp2);
}
else if (($cedula1 =='Seleccione') and ($cedula2 =='Seleccione') and ($cargo !='Seleccione') and ($nivel =='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where nomcar='".$cargo."' order by cedemp";
$msrc2=$in->select($srp2);
}
else if (($cedula1 =='Seleccione') and ($cedula2 =='Seleccione') and ($cargo =='Seleccione') and ($nivel !='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where desniv='".$nivel."' order by cedemp";
$msrc2=$in->select($srp2);
}
else if (($cedula1 =='Seleccione') and ($cedula2 =='Seleccione') and ($cargo !='Seleccione') and ($nivel !='Seleccione')) {

$srp2="select cedemp,nomemp,nomnom,nomcar,saldo,desniv from personal_iabim where nomcar='".$cargo."' and desniv='".$nivel."'  order by cedemp";
$msrc2=$in->select($srp2);
}
while($msrc22=mysql_fetch_array($msrc2)){
//if(($msrc22[0] >= $cedula1) and ($msrc22[0]  <= $cedula2)) {
$cedemp=$msrc22[0];
$nomemp=$msrc22[1];
$nomnom=$msrc22[2];
$nomcar=$msrc22[3];
$asigna2=$msrc22[4]*2;
$desniv=$msrc22[5];

$imagen = '
<div width="712" align="right" style="background-color:#FFFFFF;" >
<img src="../../../../images/logobiblioteca.GIF" width="186" height="66" align="bottom" />
</div>

';

$mpdf->WriteHTML($imagen);


$mpdf->SetHTMLHeader($imagenh);
$mpdf->SetHTMLFooter($imagenf);


list($amemo, $mmemo, $dmemo) = explode("-", $fecing);
if ($mmemo=="01") $mmemo="Enero";
if ($mmemo=="02") $mmemo="Febrero";
if ($mmemo=="03") $mmemo="Marzo";
if ($mmemo=="04") $mmemo="Abril";
if ($mmemo=="05") $mmemo="Mayo";
if ($mmemo=="06") $mmemo="Junio";
if ($mmemo=="07") $mmemo="Julio";
if ($mmemo=="08") $mmemo="Agosto";
if ($mmemo=="09") $mmemo="Septiembre";
if ($mmemo=="10") $mmemo="Octubre";
if ($mmemo=="11") $mmemo="Noviembre";
if ($mmemo=="12") $mmemo="Diciembre";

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
 
$dia2=date(d);
//==============================================================
//==============================================================




//==============================================================

$tabla3='

<style>
.myfixed3 { position: absolute ; 
	overflow: visible; 
	left: 3; 
	right: 3;
	bottom: 1; 
	padding: 25em; 
	font-size: 22; 
	font-family:tahomad; 
	margin: 0;
}
</style>


<body>

</div>
';
$w22=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=50);
$mpdf->WriteHTML($tabla3);


$correlativo01='
<p align="left"  padding="2em" set-font="tahomad">URH - &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  - 15</p> 

';

$w2=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=50); 
$stylesheet = file_get_contents('mpdfstylehtml.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo01);

$correlativo0='


	   <p align="right"  padding="5em" set-font="tahomad">Los Teques, '.$dia2.' de '.$fe3.' de '.$anodoc.'</p> 
  
';
$w2=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=65); 
$stylesheet = file_get_contents('mpdfstylehtml.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo0);

$correlativo11='
<p align="left"  padding="2em" set-font="tahomad">Ciudadano(a):</p> 
<p align="left"  padding="2em" set-font="tahomad">'.$nomemp.'</p>
<p align="left"  padding="2em" set-font="tahomad">'.$nomcar.'</p> 
<p align="left"  padding="2em" set-font="tahomad">Presente.-</p> 
';

$w2=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=85); 
$stylesheet = file_get_contents('mpdfstylehtml2.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo11);



$correlativo2='
	   <p align="justify"  padding="5em" set-font="tahomad" line-height: "10">          Me dirijo a usted en la oportunidad de saludarle y a la vez notificar que el sueldo asignado seg&uacute;n su cargo a partir del '.$uno.' de '.$dos.' de '.$tres.' es de '.numtoletras($asigna2,2).' (Bs. '.number_format($asigna2,2).'), conforme a la escala de sueldos y salarios, seg&uacute;n decreto No.2014-0416 de fecha 26 de Diciembre de 2014 publicado en Gaceta Oficial del Estado Bolivariano de Miranda Extraordinaria No. 0340, de Fecha 02 de Enero de 2015.</p> 
<p align="left"  padding="2em" set-font="tahomad"></p> 
<p align="left"  padding="2em" set-font="tahomad"></p> 
';
$w4=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=115); 
$stylesheet = file_get_contents('mpdfstylehtml.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo2);


$correlativo44='

   <p align="justify">Sin m&aacute;s a que hacer referencia.</p>	  
  
 
';

$w2=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=168);  
$stylesheet = file_get_contents('mpdfstylehtml.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo44);

$correlativo4='

   <p align="center">Atentamente,</p>	  
  
 
';

$w2=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=180);  
$stylesheet = file_get_contents('mpdfstylehtml.css');
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->WriteHTML($correlativo4);

$correlativo5='  
  
  
   <p align="center">_________________________________</p>


';

$w5=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=200); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','','11');
$mpdf->WriteHTML($correlativo5);


$correlativo6='  

	<p align="center"><strong>Luisa Medero</strong></p>
';

$w6=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=205); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomad','','11');
$mpdf->WriteHTML($correlativo6);

$correlativo7='  

	<p align="center"><strong>Jefe de la Unidad de Recursos Humanos</strong></p>
';

$w7=array(160);
$mpdf->SetX(5);
$mpdf->SetY($lx=210); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','','11');
$mpdf->WriteHTML($correlativo7);


$tabla333='

';
$w8=array(160);
$mpdf->SetX(7);
$mpdf->SetY($lx=215);
$mpdf->Cell(1);
$mpdf->SetFont('tahomabd','',8);
$mpdf->Cell($w[0],4.6,'Ratificada Mediante Providencia Administrativa Nº 11-13 de fecha 01 de Marzo de 2013',2,0,'C');



$imagen2 = '
<div width="712" align="left" style="background-color:#FFFFFF;" >
<img src="../../../../images/logoniabim.GIF" width="256" height="86" align="bottom" />
</div>

';
$w9=array(160);
$mpdf->SetX(7);
$mpdf->SetY($lx=226);
$mpdf->Cell(1);
$mpdf->WriteHTML($imagen2);
}



$mpdf->Output();
$mpdf->AddPage();

?> 