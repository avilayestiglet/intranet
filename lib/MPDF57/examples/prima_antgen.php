<?php 
set_time_limit(300);
	require("../../../config/conexionMySql.php");
    require("../../../config/class_funciones.php");
	require("../../../lib/convertfecha.php");

$classconec= new conexion();	
$in= new Conectar();	
$id=0;
$fquin="select MAX(fecnom) from recibo_pago"; 
		$queryqin= $in->select($fquin);
		$rquin=mysql_fetch_array($queryqin);
		$fecha1=$rquin[0];
		$quincena = new DateTime($fecha1);

		if ($fecha1 > 0)	{	
$fecha=explode('-',$rquin[0]);
$fe4 = $fecha[0];
$fe5 = $fecha[1];
$fe2 = $fecha[2];							
		$dianom=0; 

		if($fe5=="12"){
		if ($fe2=="31"){
		$dianom="15";
		$fe5="01";
		$fe4=$fe4+1;
		$fechnomsig=$fe4."-".$fe5."-".$dianom;
		} else{
		$dianom="31";
		$fechnomsig=$fe4."-".$fe5."-".$dianom;}}

		if(($fe5=="01") or ($fe5=="03") or ($fe5=="05") or ($fe5=="07") or ($fe5=="08") or ($fe5=="10")){
		if ($fe2=="31"){
		$dianom="15";
		$fe5=$fe5+1;
		$fechnomsig=$fe4."-".$fe5."-".$dianom;
		} else{
		$dianom="31";
		$fechnomsig=$fe4."-".$fe5."-".$dianom;}}
		
		if($fe5=="02"){
		if (($fe2=="28") or ($fe2=="29")){
		$dianom="15";
		$fe5=$fe5+1;
		$fechnomsig=$fe4."-".$fe5."-".$dianom;
		} else{
		$dianom="28";
		$fechnomsig=$fe4."-".$fe5."-".$dianom;}}
														
		if(($fe5=="04") or ($fe5=="06") or ($fe5=="09") or ($fe5=="11")){
		if ($fe2=="30"){
		$dianom="15";
		$fe5=$fe5+1;
		$fechnomsig=$fe4."-".$fe5."-".$dianom;
		
		} else{
		$dianom="30";
		$fechnomsig=$fe4."-".$fe5."-".$dianom;}}}
		

include("../mpdf.php");
$mpdf=new mPDF('L','LETTER',9,'tahomabd',8,10,10,10,10,100);  
$mpdf->SetDisplayMode('fullpage');
$mpdf->AliasNbPages();
$mpdf->SetRightMargin (10);
$mpdf->SetLeftMargin (10);
$mpdf->SetTopMargin (10);
$mpdf->Ln();
$fecha=(date("Y-m-d"));
$hora=(date("H:i:s"));

//==============================================================
// ******************ENCABEZADO***************************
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
				<p  class="Estilo3">INSTITUTO AUT&Oacute;NOMO DE BIBLIOTECAS E INFORMACI&Oacute;N DE MIRANDA</p>
				<p >G-20000574-2</p>
				<p >LOS TEQUES EDO. MIRANDA</p>
			</td> 
		</tr> 
    </thead> 
</table>
';

$w=array(180);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+10);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->SetFont('tahomabd','',11);
$mpdf->WriteHTML($encab);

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


$html = '
 	<table id="" border="0" cellpadding="1" cellspacing="1" width="100%"> 
	<thead> 
		<tr> 
			<th>
			<p colspan="10"><u>TRABAJADORES CON CAMBIO DE PORCENTAJE PRIMA DE ANTIGUEDAD A&Ntilde;O 2018</u></p>
			</th> 
		</tr> 
    </thead> 
	</table>';

$w=array(160);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+23);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell($w[0.5]);
$mpdf->SetFont('tahomabd','',19);
$mpdf->WriteHTML($html);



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
    <td align="center" width="40" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Nro</div></td>
    <td align="center" width="80" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Nomina</div></td>
    <td align="center" width="80" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Cedula</div></td>
    <td align="center" width="200" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">Apellido y Nombre</div></td>
    <td align="center" width="60" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">A&ntilde;os de Servicio</div></td>
    <td align="center" width="60" bordercolor="#BDF9F9" bgcolor="#BDF9F9"><div align="center">% Actual</div></td>
  </tr>
</table>
 
';

$w=array(180);
$mpdf->SetX(1);
$mpdf->SetY($lx=$lx+18);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
//$mpdf->SetHTMLHeader($encab2);
//$mpdf->SetHTMLHeader($encab2,'E');
$mpdf->WriteHTML($encab2);

//////////////////////////////////////////////////////////////////////////////////////////////////
$lx=52;
$num=1;
$msrp2=$in->select($srp);
$inantt= new Conectar();	
$queryconsultacargo="select a.cedemp, a.nomemp, a.nomina2 from  recibo_pago a, nphojint b where a.fecnom='".$fecha1."' and (a.nomina2='O01' or a.nomina2='E11' or a.nomina2='E01') and a.cedemp=b.codemp group by a.cedemp order by a.nomina2"; 
    											
    										$classlista=$inantt->select($queryconsultacargo);
    										$classlista2=$inantt->select($queryconsultacargo);
    										$num_row=mysql_num_rows($classlista2);
    										if ($num_row > 0){

    											while($row=mysql_fetch_array($classlista)){
														

														$inant= new Conectar();	
														$antigSql="select fecing,fecegr,observ from priantig where cedemp = '".$row["cedemp"]."'";
														$antig=$inant->select($antigSql);
														$antigfec=$inant->select($antigSql);
														$antignom=$inant->select($antigSql);
														$att=mysql_num_rows($antignom);
																$anot1=0;
																$mest1=0;
																$diat1=0;
														
 													if($att>0){
													$idacal=1;
													while ($idacal <= $att) { 
													$rowantigfec = mysql_fetch_array($antigfec);
													$fecingfec=$rowantigfec[0];
													$fecegrfec=$rowantigfec[1];
													$fechacal1 = new DateTime($fecingfec);
													$fechacal2 = new DateTime($fecegrfec);
													$fechacal = $fechacal1->diff($fechacal2);
													$anocal = ($fechacal->y);
													$mescal = ($fechacal->m);
													$diacal = ($fechacal->d);
															$anot1=$anot1+$anocal;
															$diat1=$diat1+$diacal;
																	if($diat1 > 30){
																	$diat1=$diat1-30;
																	$mest1=$mest1+1;
																	}
															$mest1=$mest1+$mescal;
																	if($mest1 > 12){
																	$mest1=$mest1-12;
																	$anot1=$anot1+1;
																	}
														    $idacal=$idacal+1;
												    }}
												
												$inactual= new Conectar();	
   												$actualSql="select fecing from nphojint where codemp = '".$row["cedemp"]."' group by codemp";
												$actual=$inactual->select($actualSql);
												$actualnum=$inactual->select($actualSql);
													    $act=mysql_num_rows($actualnum);
 														if($act>0){
														$rowactual = mysql_fetch_array($actual);
														$fecingact=$rowactual[0];
														$feccal1 = new DateTime($fecingact);
														$feccal2 = new DateTime($rquin[0]);
														$fecactual = $feccal1->diff($feccal2);
														$anotrn = ($fecactual->y);
														$mestrn = ($fecactual->m);
														$diatrn = ($fecactual->d);
														$anoact = ($fecactual->y);
														$mesact = ($fecactual->m);
														$diaact = ($fecactual->d);
															$diaact=$diaact+$diat1;
																	if($diaact > 30){
																	$diaact=$diaact-30;
																	$mesact=$mesact+1;
																	}
															$mesact=$mesact+$mest1;
																	if($mesact >= 12){
																	$mesact=$mesact-12;
																	$anoact=$anoact+1;
																	}}

														//$tiempo2 = $anotrn ."     Años    ". $mestrn ."    Meses  y  ". $diatrn ."     Dias   ";
														$anoactual1= $anot1+$anoact;
														$anoactual= $anoactual1; //**años de servicio quincena anterior****
														//$totalt=$anoactual1 ."     Años    ";
														
														if($anoactual <=1){
														$porcentaje="1 Bs";}
														if($anoactual ==2){
														$porcentaje="1 %";}
														if($anoactual >=3 and $anoactual <=6){
														$porcentaje="7 %";}
														if($anoactual >=7 and $anoactual <=9){
														$porcentaje="9 %";}
														if($anoactual >=10 and $anoactual <=12){
														$porcentaje="14 %";}
														if($anoactual >=13 and $anoactual <=15){
														$porcentaje="19 %";}
														if($anoactual >=16 and $anoactual <=18){
														$porcentaje="24 %";}
														if($anoactual >=19 and $anoactual <=21){
														$porcentaje="29 %";}
														if($anoactual ==22){
														$porcentaje="31%";}
														if($anoactual ==23){
														$porcentaje="33%";}
														if($anoactual ==24){
														$porcentaje="35%";}
														if($anoactual ==25){
														$porcentaje="37%";}
														if($anoactual ==26){
														$porcentaje="39%";}
														if($anoactual ==27){
														$porcentaje="41%";}
														if($anoactual ==28){
														$porcentaje="43%";}
														if($anoactual ==29){
														$porcentaje="45%";}
														if($anoactual ==30){
														$porcentaje="47%";}
														if($anoactual ==31){
														$porcentaje="49%";}
														if($anoactual >=32){
														$porcentaje="50%";}
														 // Porcentaje de prima de la quincena anterior
														
/////////////////// calculo quincena actual///////////////////////////////////
												$inactual2= new Conectar();	
  												$actualSql2="select fecing from nphojint where codemp = '".$row["cedemp"]."' group by codemp";
												$actual2=$inactual2->select($actualSql2);
												$actualnum2=$inactual2->select($actualSql2);
													    $act2=mysql_num_rows($actualnum2);
 														if($act2>0){
														$rowactual2 = mysql_fetch_array($actual2);
														$fecingact2=$rowactual2[0];
														$feccal12 = new DateTime($fecingact);
														$feccal22 = new DateTime($fechnomsig);
														$fecactual2 = $feccal12->diff($feccal22);
														$anotrn2 = ($fecactual2->y);
														$mestrn2 = ($fecactual2->m);
														$diatrn2 = ($fecactual2->d);
														$anoact2 = ($fecactual2->y);
														$mesact2 = ($fecactual2->m);
														$diaact2 = ($fecactual2->d);
															$diaact2=$diaact2+$diat1;
																	if($diaact2 > 30){
																	$diaact2=$diaact2-30;
																	$mesact2=$mesact2+1;
																	}
															$mesact2=$mesact2+$mest1;
																	if($mesact2 >= 12){
																	$mesact2=$mesact2-12;
																	$anoact2=$anoact2+1;
																	}}

														$anoactual12= $anot1+$anoact2;
														$anoactual2= $anoactual12; //**años de servicio quincena ACTUAL****
														
														if($anoactual2 <=1){
														$porcentaje2="1 Bs";}
														if($anoactual2 ==2){
														$porcentaje2="1 %";}
														if($anoactual2 >=3 and $anoactual2 <=6){
														$porcentaje2="7 %";}
														if($anoactual2 >=7 and $anoactual2 <=9){
														$porcentaje2="9 %";}
														if($anoactual2 >=10 and $anoactual2 <=12){
														$porcentaje2="14 %";}
														if($anoactual2 >=13 and $anoactual2 <=15){
														$porcentaje2="19 %";}
														if($anoactual2 >=16 and $anoactual2 <=18){
														$porcentaje2="24 %";}
														if($anoactual2 >=19 and $anoactual2 <=21){
														$porcentaje2="29 %";}
														if($anoactual2 ==22){
														$porcentaje2="31%";}
														if($anoactual2 ==23){
														$porcentaje2="33%";}
														if($anoactual2 ==24){
														$porcentaje2="35%";}
														if($anoactual2 ==25){
														$porcentaje2="37%";}
														if($anoactual2 ==26){
														$porcentaje2="39%";}
														if($anoactual2 ==27){
														$porcentaje2="41%";}
														if($anoactual2 ==28){
														$porcentaje2="43%";}
														if($anoactual2 ==29){
														$porcentaje2="45%";}
														if($anoactual2 ==30){
														$porcentaje2="47%";}
														if($anoactual2 ==31){
														$porcentaje2="49%";}
														if($anoactual2 >=32){
														$porcentaje2="50%";}
														// Porcentaje de prima de la quincena ACTUAL

$nomcar=$row["nomemp"];														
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
if($lx > 0)	{													
$id=$id+1;
		//$inno= new Conectar();	
$conceptos='
<table width="900" height="55" align="left">
	<tr>
    <td  width="40" align="left"><div>'.$id.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>
    <td  width="80" align="left"><div>'.str_replace(' ', '', $row["nomina2"]).'</div></td>
    <td  width="80" align="left"><div>'.str_replace(' ', '', $row["cedemp"]).'</div></td>
    <td  width="150" align="left"><div>'.$nomcar.'</div></td>
    <td  width="60"  align="right"><div>'.$anoactual2.'</div></td>
    <td  width="60"  align="right"><div>'.$porcentaje2.'</div></td>
	</tr>
</table>';


$w=array(110);
$mpdf->SetDisplayMode('fullpage');
$mpdf->SetX(5);
$mpdf->SetY($lx=$lx+6); 
$mpdf->SetFillColor(255,255,255);
$mpdf->SetFont('tahomabd','',20);
$mpdf->WriteHTML($conceptos);
	}
}}

//$mpdf->WriteHTML($total);

$tabla2='
<body>
<table align="center" width="1000" border="0">
     <tr>
   <td class="myfixed1" height="65"><div align="left" ><img src="../../../imagenes/logoniabim.GIF" width="250" height="80" align="bottom" />
  </tr>
</table>
</div>
</div>';

$mpdf->SetY($lx=250); 
$mpdf->WriteHTML($stylesheet,1);	
$mpdf->SetDisplayMode('fullpage');
//$mpdf->WriteHTML($tabla2);
$mpdf->SetHTMLFooter($tabla2);
$mpdf->Output();

//////////////////////////////////////////////////////////////////// tabla html
?> 
