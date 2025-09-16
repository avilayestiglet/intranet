<?
$fechasolicitud=$_GET["element_1"];
$requerimiento=$_GET["element_2"];
$unidad=$_GET["element_3"];
$tecnico=$_GET["element_4"];
$descripcion=$_GET["element_5"];
$persona=$_GET["element_6"];
$caso=$_GET["element_7"];
$fechaatencion=$_GET["element_8"];
$capa=$_GET["element_9"];
$jefe=$_GET["element_10"];
$secuencia=$_GET["element_11"];
$nota=$_GET["element_12"];
$observacion=$_GET["element_13"];

$sc=extraer;
$ff="sdfsdffffffffffffffffffffffffffffffffffffffddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddfffffffffffffffffddddddddddddddddddddddddddddddddddddddddddddddddddddfffff";
$fff=extraer;
$can=strlen($ff);
$res=round($can/40);
$res1=$res*0.5;

require('classpdf/fpdf.php');

$pdf=new FPDF('P','cm','LETTER');
$pdf->AddPage();
$pdf->SetRightMargin (2);
$pdf->Image('classpdf/topsuperior.jpg',1.5,1.5,19);




$w=array(9,4,4);
$pdf->SetX(0.5);
$pdf->SetY(5.3);
$pdf->Cell(1.5);
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w[0],1,'  FORMATO DE EJECUCION DE SERVICIO',1,'C','l');
$pdf->SetFont('Arial','B',8);
$pdf->Cell($w[1],0.5,'     Nº DE SECUENCIA:',1,0,'C');
$pdf->Cell($w[2],0.5,"    FECHA  DE SOLICITUD:",1,0,'C');

$w=array(4,4);
$pdf->SetX(0.5);
$pdf->SetY(5.8);
$pdf->Cell(10.5);
$pdf->SetFont('Arial','B',9);

$pdf->SetFont('Arial','B',7);
$pdf->Cell($w[0],0.5,''.$secuencia,1,0,'C');
$pdf->Cell($w[1],0.5,''.$fechasolicitud,1,0,'C');

$w=array(17);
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
$pdf->Cell($w[0],6,'Tecnico que atendio el caso',2,0,'C');

//$pdf->Image('classpdf/topinferior.jpg',2.5,23.8,17.08);
$pdf->Output();

?>
