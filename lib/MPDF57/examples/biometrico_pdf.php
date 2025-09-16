<?php
require('../../../lib/pdf/fpdf.php');
$pdf=new FPDF('l','cm','LETTER');
$pdf->AddPage();
$pdf->SetRightMargin (2);
//$pdf->Image('classpdf/topsuperior.jpg',1.5,1.5,19);
$select = $_POST['select'];
$select2 = $_POST['estados'];
$paises = $_POST['paises'];
 $select3 = date("Y-m-d", strtotime( "$select2 + 5 day"));
list($ano, $mes, $dia) = explode("-", $select2);
list($ano2, $mes2, $dia2) = explode("-", $select3);
require("../../../config/conexionMySql.php");
$in= new Conectar();
$jefuni="select doce, trece from biometrico where uno = '".$select."' and once = '".$paises."' group by doce";
$resjefuni=$in->select($jefuni);
$soljefuni=mysql_fetch_assoc($resjefuni);

$w=array(13,8,4);
$pdf->SetX(0.2);
$pdf->SetY(1.3);
$pdf->SetFillColor(200,220,255);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],1,'INSTITUTO AUTONOMO DE BIBLIOTECA E INFORMACION DE MIRANDA',1,'C','l','l');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],1,'  REGISTRO SEMANAL DE ASISTENCIA:',1,0,'C');
$pdf->Cell($w[2],1,"                    ",1,0,'C');

$w=array(10,5,2.5,1.5,2,1.3,1.3,1.4);
$pdf->SetX(0.2);
$pdf->SetY(2.3);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->SetFillColor(220,255,255);
$pdf->Cell($w[0],0.5,'Dependencia',1,0,'C','1');
$pdf->Cell($w[1],0.5,'Supervisor',1,0,'C','1');
$pdf->Cell($w[2],0.5,'C.I.No',1,0,'C','1');
$pdf->Cell($w[3],1,'Fecha',1,0,'C');
$pdf->Cell($w[4],0.5,'Desde',1,0,'C');
$pdf->Cell($w[5],0.5,''.$dia,1,0,'C');
$pdf->Cell($w[6],0.5,''.$mes,1,0,'C');
$pdf->Cell($w[7],0.5,''.$ano,1,0,'C');


$w=array(10,5,2.5,1.5,2,1.3,1.3,1.4);
$pdf->SetX(0.2);
$pdf->SetY(2.8);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],0.5,''.$select,1,0,'C');
$pdf->Cell($w[1],0.5,''.$soljefuni['doce'],1,0,'C');
$pdf->Cell($w[2],0.5,''.$soljefuni['trece'],1,0,'C');
$pdf->Cell($w[3],0.5,'   ',0,0,'C');
$pdf->Cell($w[4],0.5,'hasta',1,0,'C');
$pdf->Cell($w[5],0.5,''.$dia2,1,0,'C');
$pdf->Cell($w[6],0.5,''.$mes2,1,0,'C');
$pdf->Cell($w[7],0.5,''.$ano2,1,0,'C');
// ***************************************TITULO*******************************************
$w=array(1,4,6,6,6,2);
$pdf->SetX(0.2);
$pdf->SetY(3.5);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'No',1,0,'C');
$pdf->Cell($w[1],1,' Apellidos y Nombres ',1,0,'C');
$pdf->Cell($w[2],0.5,' Lunes ',1,0,'C');
$pdf->Cell($w[3],0.5,'Martes',1,0,'C');
$pdf->Cell($w[4],0.5,'Miercoles',1,0,'C');
$pdf->Cell($w[5],1,'Observaciones',1,0,'C');

$w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.2);
$pdf->SetY(4.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'  ',0,0,'C');
$pdf->Cell($w[1],1,'                 ',0,0,'C');
$pdf->Cell($w[2],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[3],0.5,'Firma',1,0,'C');
$pdf->Cell($w[4],0.5,'Salida',1,0,'C');
$pdf->Cell($w[5],0.5,'Firma',1,0,'C');
$pdf->Cell($w[6],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[7],0.5,'Firma',1,0,'C');
$pdf->Cell($w[8],0.5,'Salida',1,0,'C');
$pdf->Cell($w[9],0.5,'Firma',1,0,'C');
$pdf->Cell($w[10],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[11],0.5,'Firma',1,0,'C');
$pdf->Cell($w[12],0.5,'Salida',1,0,'C');
$pdf->Cell($w[13],0.5,'Firma',1,0,'C');
$pdf->Cell($w[14],1,'        ',0,0,'C');
// ***************************************MEMBRETE*******************************************

$w=array(1,4,6,6,6,2);
$pdf->SetX(0.2);
$pdf->SetY(10.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'No',1,0,'C');
$pdf->Cell($w[1],1,' Apellidos y Nombres ',1,0,'C');
$pdf->Cell($w[2],0.5,' Jueves ',1,0,'C');
$pdf->Cell($w[3],0.5,'Viernes',1,0,'C');
$pdf->Cell($w[4],0.5,'Sabado',1,0,'C');
$pdf->Cell($w[5],1,'Observaciones',1,0,'C');

$w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.2);
$pdf->SetY(10.5);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'  ',0,0,'C');
$pdf->Cell($w[1],1,'                 ',0,0,'C');
$pdf->Cell($w[2],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[3],0.5,'Firma',1,0,'C');
$pdf->Cell($w[4],0.5,'Salida',1,0,'C');
$pdf->Cell($w[5],0.5,'Firma',1,0,'C');
$pdf->Cell($w[6],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[7],0.5,'Firma',1,0,'C');
$pdf->Cell($w[8],0.5,'Salida',1,0,'C');
$pdf->Cell($w[9],0.5,'Firma',1,0,'C');
$pdf->Cell($w[10],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[11],0.5,'Firma',1,0,'C');
$pdf->Cell($w[12],0.5,'Salida',1,0,'C');
$pdf->Cell($w[13],0.5,'Firma',1,0,'C');
$pdf->Cell($w[14],1,'        ',0,0,'C');
// ***************************************MEMBRETE 2*******************************************


$w=array(6,6,9,4);
$pdf->SetX(0.2);
$pdf->SetY(16.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],2,'Recibido en la Unidad de Recursos',1,'C','l');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],2,'Firma fecha y sello',1,0,'C');
$pdf->Cell($w[2],2,"Doy testimonio de la exactitud y validez de los datos ",1,0,'C');
$pdf->Cell($w[3],2,'    ',1,0,'C');

$w=array(6,6,9,4);
$pdf->SetX(0.2);
$pdf->SetY(17.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],1,' Humanos',0,'l','C');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],1,'URRHH',0,0,'C');
$pdf->Cell($w[2],1,"registrados en este formulario",0,0,'C');
$pdf->Cell($w[3],1,'Firma y Sello Elaborado',0,0,'C');

//***********************************MENBRETE INFERIOR****************************************

$srp="select DISTINCT(uno) from biometrico"; 
$msrc=$in->select($srp);
$msrp=$in->select($srp);
//echo $t=mysql_num_rows($msrc);

$a="select dos, tres, cuatro, seis from biometrico where uno = '".$select."' and once = '".$paises."'  group by dos";
$b=$in->select($a);
$variable = 4.5;
$variable2 = 11.0;
$cont=1;
$cont2=1;
while($MostrarFila=mysql_fetch_array($b)){

$w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.2);
$pdf->SetY($variable);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],0.5,''.$cont,1,0,'C');
$pdf->Cell($w[1],0.5,''.$MostrarFila['1'].' '.$MostrarFila['2'],1,0,'L');
//$asis = Inasitente;
$c="select ocho from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".$select2."' and once = '".$paises."'";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == 0) {
$pdf->Cell($w[2],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[2],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[3],0.5,' ',1,0,'C');

$c="select nueve from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".$select2."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[4],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[4],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[5],0.5,' ',1,0,'C');
  
$c="select ocho from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 1 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[6],0.5,'  ',1,0,'C');} else {

while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[6],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[7],0.5,' ',1,0,'C');
$c="select nueve from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 1 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[8],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[8],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[9],0.5,' ',1,0,'C');
$c="select ocho from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 2 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[10],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[10],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[11],0.5,' ',1,0,'C');
$c="select nueve from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 2 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[12],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[12],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[13],0.5,' ',1,0,'C');
$pdf->Cell($w[14],0.5,'        ',1,0,'C');
$variable =$variable+0.5;

//**********************fin superior****************************
$w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.3);
$pdf->SetY($variable2);
$pdf->Image('../../../imagenes/gobernacionbibliotecas.JPG',24,1.4,1.8);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],0.5,''.$cont,1,0,'C');
$pdf->Cell($w[1],0.5,''.$MostrarFila['1'].' '.$MostrarFila['2'],1,0,'L');
//$asis = Inasitente;
$c="select ocho from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 3 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == 0) {
$pdf->Cell($w[2],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[2],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[3],0.5,' ',1,0,'C');

$c="select nueve from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 3 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[4],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[4],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[5],0.5,' ',1,0,'C');
  
$c="select ocho from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 4 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[6],0.5,'  ',1,0,'C');} else {

while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[6],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[7],0.5,' ',1,0,'C');
$c="select nueve from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 4 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[8],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[8],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[9],0.5,' ',1,0,'C');
$c="select ocho from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 5 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[10],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[10],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[11],0.5,' ',1,0,'C');
$c="select nueve from biometrico where uno = '".$select."' and dos='".$MostrarFila['0']."' and siete = '".date("Y-m-d", strtotime( "$select2 + 5 day"))."' and once = '".$paises."' ";
$d=$in->select($c);
$inas=mysql_num_rows($d);
if ($inas == NULL) {
$pdf->Cell($w[12],0.5,'  ',1,0,'C');} else {
while($Mostrar=mysql_fetch_array($d)){
$pdf->Cell($w[12],0.5,' '.$Mostrar['0'],1,0,'C');
}}

$pdf->Cell($w[13],0.5,' ',1,0,'C');
$pdf->Cell($w[14],0.5,'        ',1,0,'C');
$variable2 =$variable2+0.5;
//************************FIN INFERIOR**************************************


/* $w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.2);
$pdf->SetY(5.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],0.5,' 2 ',1,0,'C');
$pdf->Cell($w[1],0.5,''.$variable,1,0,'C');
$pdf->Cell($w[2],0.5,' '.$variable,1,0,'C');
$pdf->Cell($w[3],0.5,' ',1,0,'C');
$pdf->Cell($w[4],0.5,' ',1,0,'C');
$pdf->Cell($w[5],0.5,' ',1,0,'C');
$pdf->Cell($w[6],0.5,' ',1,0,'C');
$pdf->Cell($w[7],0.5,' ',1,0,'C');
$pdf->Cell($w[8],0.5,' ',1,0,'C');
$pdf->Cell($w[9],0.5,' ',1,0,'C');
$pdf->Cell($w[10],0.5,' ',1,0,'C');
$pdf->Cell($w[11],0.5,' ',1,0,'C');
$pdf->Cell($w[12],0.5,' ',1,0,'C');
$pdf->Cell($w[13],0.5,' ',1,0,'C');
$pdf->Cell($w[14],0.5,'        ',1,0,'C'); */
$cont=$cont+1;
$cont2=$cont2+1;
if ($cont2 ==11){
$variable = 4.5;
$variable2 = 11.0;
$cont2=1;

$pdf->AddPage();
$pdf->SetRightMargin (2);
//$pdf->Image('classpdf/topsuperior.jpg',1.5,1.5,19);
$select = $_POST['select'];
$w=array(13,8,4);
$pdf->SetX(0.2);
$pdf->SetY(1.3);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(200,220,255);
$pdf->Cell($w[0],1,'INSTITUTO AUTONOMO DE BIBLIOTECA E INFORMACION DE MIRANDA',1,'C','l','l');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],1,'  REGISTRO SEMANAL DE ASISTENCIA:',1,0,'C');
$pdf->Cell($w[2],1,"                    ",1,0,'C');

$w=array(10,5,2.5,1.5,2,1.3,1.3,1.4);
$pdf->SetX(0.2);
$pdf->SetY(2.3);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->SetFillColor(220,255,255);
$pdf->Cell($w[0],0.5,'Dependencia',1,0,'C','1');
$pdf->Cell($w[1],0.5,'Supervisor',1,0,'C','1');
$pdf->Cell($w[2],0.5,'C.I.No',1,0,'C','1');
$pdf->Cell($w[3],1,'Fecha',1,0,'C');
$pdf->Cell($w[4],0.5,'Desde',1,0,'C');
$pdf->Cell($w[5],0.5,''.$dia,1,0,'C');
$pdf->Cell($w[6],0.5,''.$mes,1,0,'C');
$pdf->Cell($w[7],0.5,''.$ano,1,0,'C');


$w=array(10,5,2.5,1.5,2,1.3,1.3,1.4);
$pdf->SetX(0.2);
$pdf->SetY(2.8);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],0.5,''.$select,1,0,'C');
$pdf->Cell($w[1],0.5,''.$soljefuni['doce'],1,0,'C');
$pdf->Cell($w[2],0.5,''.$soljefuni['trece'],1,0,'C');
$pdf->Cell($w[3],0.5,'   ',0,0,'C');
$pdf->Cell($w[4],0.5,'hasta',1,0,'C');
$pdf->Cell($w[5],0.5,''.$dia2,1,0,'C');
$pdf->Cell($w[6],0.5,''.$mes2,1,0,'C');
$pdf->Cell($w[7],0.5,''.$ano2,1,0,'C');


// ***************************************TITULO*******************************************
$w=array(1,4,6,6,6,2);
$pdf->SetX(0.2);
$pdf->SetY(3.5);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

$pdf->SetFillColor(200,220,255);
 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'No',1,0,'C');
$pdf->Cell($w[1],1,' Apellidos y Nombres ',1,0,'C');
$pdf->Cell($w[2],0.5,' Lunes ',1,0,'C','l');
$pdf->Cell($w[3],0.5,'Martes',1,0,'C','l');
$pdf->Cell($w[4],0.5,'Miercoles',1,0,'C','l');
$pdf->Cell($w[5],1,'Observaciones',1,0,'C');

$w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.2);
$pdf->SetY(4.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'  ',0,0,'C');
$pdf->Cell($w[1],1,'                 ',0,0,'C');
$pdf->Cell($w[2],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[3],0.5,'Firma',1,0,'C');
$pdf->Cell($w[4],0.5,'Salida',1,0,'C');
$pdf->Cell($w[5],0.5,'Firma',1,0,'C');
$pdf->Cell($w[6],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[7],0.5,'Firma',1,0,'C');
$pdf->Cell($w[8],0.5,'Salida',1,0,'C');
$pdf->Cell($w[9],0.5,'Firma',1,0,'C');
$pdf->Cell($w[10],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[11],0.5,'Firma',1,0,'C');
$pdf->Cell($w[12],0.5,'Salida',1,0,'C');
$pdf->Cell($w[13],0.5,'Firma',1,0,'C');
$pdf->Cell($w[14],1,'        ',0,0,'C');

$w=array(1,4,6,6,6,2);
$pdf->SetX(0.2);
$pdf->SetY(10.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

$pdf->SetFillColor(200,220,255);
 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'No',1,0,'C');
$pdf->Cell($w[1],1,' Apellidos y Nombres ',1,0,'C');
$pdf->Cell($w[2],0.5,' Jueves ',1,0,'C','l');
$pdf->Cell($w[3],0.5,'Viernes',1,0,'C','l');
$pdf->Cell($w[4],0.5,'Sabado',1,0,'C','l');
$pdf->Cell($w[5],1,'Observaciones',1,0,'C');

$w=array(1,4,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,1.5,2);
$pdf->SetX(0.2);
$pdf->SetY(10.5);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);

 $pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],1,'  ',0,0,'C');
$pdf->Cell($w[1],1,'                 ',0,0,'C');
$pdf->Cell($w[2],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[3],0.5,'Firma',1,0,'C');
$pdf->Cell($w[4],0.5,'Salida',1,0,'C');
$pdf->Cell($w[5],0.5,'Firma',1,0,'C');
$pdf->Cell($w[6],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[7],0.5,'Firma',1,0,'C');
$pdf->Cell($w[8],0.5,'Salida',1,0,'C');
$pdf->Cell($w[9],0.5,'Firma',1,0,'C');
$pdf->Cell($w[10],0.5,'Entrada',1,0,'C');
$pdf->Cell($w[11],0.5,'Firma',1,0,'C');
$pdf->Cell($w[12],0.5,'Salida',1,0,'C');
$pdf->Cell($w[13],0.5,'Firma',1,0,'C');
$pdf->Cell($w[14],1,'        ',0,0,'C');
// ***************************************MEMBRETE 2*******************************************

$w=array(6,6,9,4);
$pdf->SetX(0.2);
$pdf->SetY(16.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],2,'Recibido en la Unidad de Recursos',1,'C','l');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],2,'Firma fecha y sello',1,0,'C');
$pdf->Cell($w[2],2,"Doy testimonio de la exactitud y validez de los datos ",1,0,'C');
$pdf->Cell($w[3],2,'    ',1,0,'C');

$w=array(6,6,9,4);
$pdf->SetX(0.2);
$pdf->SetY(17.0);
$pdf->Cell(0.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],1,' Humanos',0,'l','C');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],1,'URRHH',0,0,'C');
$pdf->Cell($w[2],1,"registrados en este formulario",0,0,'C');
$pdf->Cell($w[3],1,'Firma y Sello Elaborado',0,0,'C');

//***********************************MENBRETE INFERIOR****************************************

}else{
}}
/*$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(6.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'    DATOS DEL SOLICITANTE   ',1,0,'C');


$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(6.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'Nombre de la Biblioteca o Unidad:  '.utf8_decode($unidad),1,0,'L');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(7.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'Jefe del Servicio o Unidad:  '.utf8_decode($jefe),1,0,'L');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(7.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'Funcionario Solicitante:  '.utf8_decode($persona),1,0,'L');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(8.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'    DATOS DE LA SOLICITUD    ',1,0,'C');


$w=array(11.5,5.5);
$pdf->SetX(0.5);
$pdf->SetY(8.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'Tipo Servicio:  '.utf8_decode($caso),1,0,'l');
$pdf->Cell($w[1],0.5,'Técnico:  '.utf8_decode($tecnico),1,0,'l');

$w=array(5.6,5.6,5.8);
$pdf->SetX(0.5);
$pdf->SetY(9.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'Fecha de Atención:  '.$fechaatencion,1,0,'l');
$pdf->Cell($w[1],0.5,'Capa:  '.utf8_decode($capa),1,0,'l');
$pdf->Cell($w[2],0.5,'Nº. de TK:  '.$requerimiento,1,0,'l');


$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(9.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'Descripción del Servicio:',1,0,'l');


$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(10.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->MultiCell($w[0],1,''.utf8_decode($descripcion) ,1,'J ',0);
//$pdf->Cell($w[0],2,''.utf8_decode($descripcion),1,0,'l');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(13.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'TRABAJOS REALIZADOS:',1,0,'l');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(13.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->MultiCell($w[0],1,''.utf8_decode($nota) ,1,'J ',0);
//$pdf->Cell($w[0],2,''.utf8_decode($nota),1,0,'l');


$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(22.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],0.5,'OBSERVACIONES:',1,0,'l');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(22.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->MultiCell($w[0],1,''.utf8_decode($observacion) ,1,'J ',0);
//$pdf->Cell($w[0],2,''.utf8_decode($observacion),1,0,'l');



$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(16.9);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],8,'___________________________',2,0,'C');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(17.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],8,'Conformidad del Servicio Prestado',2,0,'C');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(17.6);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],8,'(Firmado y Sellado)',2,0,'C');

$w=array(17);
$pdf->SetX(0.5);
$pdf->SetY(17.9);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],8,'Se ha revisado, chequeado y probado el trabajo realizado por el técnico asignado y mi firma da conformidad',2,0,'C');


$w=array(5);
$pdf->SetX(0.5);
$pdf->SetY(17.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],3,'___________________________',2,0,'C');

$w=array(5);
$pdf->SetX(0.5);
$pdf->SetY(17.8);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],3,'Jefe de Unidad Desarrollo Tecnologico',2,0,'C');

$w=array(5);
$pdf->SetX(0.5);
$pdf->SetY(17.5);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],6,'___________________________',2,0,'C');

$w=array(5);
$pdf->SetX(0.5);
$pdf->SetY(17.9);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],6,'Coordinador Administrativo',2,0,'C');

$w=array(29);
$pdf->SetX(0.5);
$pdf->SetY(17.5);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],6,'___________________________',2,0,'C');

$w=array(29);
$pdf->SetX(0.5);
$pdf->SetY(17.9);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w[0],6,'Tecnico que atendio el caso',2,0,'C'); */

//$pdf->Image('classpdf/topinferior.jpg',2.5,23.8,17.08);
$pdf->Output();

?>
