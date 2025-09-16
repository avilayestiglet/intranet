<?php
require("../config/class_funciones.php");
$classconec= new conexion();
require("../lib/fpdf/fpdf.php");
require_once('tcpdf_include.php');
$select = $_POST['select'];
$select2 = $_POST['estados'];
$paises = $_POST['paises'];
$usu=$_SESSION['usuario'];
$fecha = date("d-m-Y");	
if (isset($_GET['id'])){
$id=$_GET['id']; }

$queryconsultacargo="SELECT a.id,a.para,a.asunto,a.fecha,a.cuerpo,a.ano,a.inicial_area,a.correlativo,a.cc,a.jefe,a.cargo,a.cc2,a.cc3,a.cc4,a.cc5,a.cc6,a.cc7,a.cc8,a.cc9,a.resolucion,a.inicial_jefe,a.iniciales_usuario FROM sigecop_memo a where a.id='".$id."'";
$Resultado=$classconec->consul_listafiltrada($queryconsultacargo);
$combo2=pg_fetch_array($Resultado); 
$html=$combo2[4];
$para=$combo2[1];
$asunto=$combo2[2];
$fecha=$combo2[3];
$cc=$combo2[8];
$ano=$combo2[5];
$inicial_area=$combo2[6];
$correlativo=$combo2[7];
$jefe=$combo2[9];
$cargo=$combo2[10];
$cc2=$combo2[11];
$cc3=$combo2[12];
$cc4=$combo2[13];
$cc5=$combo2[14];
$cc6=$combo2[15];
$cc7=$combo2[16];
$cc8=$combo2[17];
$cc9=$combo2[18];
$resolucion=$combo2[19];
$iniciales_jefe=$combo2[20];
$iniciales_usuario=$combo2[21];

$queryconsultacargo2="SELECT a.nombre2 FROM unidad a where a.jefe='".$jefe."'";
$Resultado2=$classconec->consul_listafiltrada($queryconsultacargo2);
$combo3=pg_fetch_array($Resultado2); 
$uniemisora=$combo3[0];

$queryconsultacargo3="SELECT a.jefe FROM unidad a where a.nombre2='".$para."'";
$Resultado3=$classconec->consul_listafiltrada($queryconsultacargo3);
$combo4=pg_fetch_array($Resultado3); 
$parajefe=$combo4[0];

$queryconsultacargo4="SELECT a.jefe FROM unidad a where a.nombre2='".$cc."'";
$Resultado4=$classconec->consul_listafiltrada($queryconsultacargo4);
$combo5=pg_fetch_array($Resultado4); 
$ccjefe=$combo5[0];

$queryconsultacargo5="SELECT a.jefe FROM unidad a where a.nombre2='".$cc2."'";
$Resultado5=$classconec->consul_listafiltrada($queryconsultacargo5);
$combo6=pg_fetch_array($Resultado5); 
$cc2jefe=$combo6[0];

$queryconsultacargo6="SELECT a.jefe FROM unidad a where a.nombre2='".$cc3."'";
$Resultado6=$classconec->consul_listafiltrada($queryconsultacargo6);
$combo7=pg_fetch_array($Resultado6); 
$cc3jefe=$combo7[0];

$queryconsultacargo7="SELECT a.jefe FROM unidad a where a.nombre2='".$cc4."'";
$Resultado7=$classconec->consul_listafiltrada($queryconsultacargo7);
$combo8=pg_fetch_array($Resultado7); 
$cc4jefe=$combo8[0];

$queryconsultacargo8="SELECT a.jefe FROM unidad a where a.nombre2='".$cc5."'";
$Resultado8=$classconec->consul_listafiltrada($queryconsultacargo8);
$combo9=pg_fetch_array($Resultado8); 
$cc5jefe=$combo9[0];

$queryconsultacargo9="SELECT a.jefe FROM unidad a where a.nombre2='".$cc6."'";
$Resultado9=$classconec->consul_listafiltrada($queryconsultacargo9);
$combo10=pg_fetch_array($Resultado9); 
$cc6jefe=$combo10[0];

$queryconsultacargo10="SELECT a.jefe FROM unidad a where a.nombre2='".$cc7."'";
$Resultado10=$classconec->consul_listafiltrada($queryconsultacargo10);
$combo11=pg_fetch_array($Resultado10); 
$cc7jefe=$combo11[0];

$queryconsultacargo11="SELECT a.jefe FROM unidad a where a.nombre2='".$cc8."'";
$Resultado11=$classconec->consul_listafiltrada($queryconsultacargo11);
$combo12=pg_fetch_array($Resultado11); 
$cc8jefe=$combo12[0];

$queryconsultacargo12="SELECT a.jefe FROM unidad a where a.nombre2='".$cc9."'";
$Resultado12=$classconec->consul_listafiltrada($queryconsultacargo12);
$combo13=pg_fetch_array($Resultado12); 
$cc9jefe=$combo13[0];
/* $id=$id;
$dos=$dos; */

$select3 = date("Y-m-d", strtotime( "$select2 + 5 day"));
list($ano, $mes, $dia) = explode("-", $select2);
list($ano2, $mes2, $dia2) = explode("-", $select3);
setlocale(LC_TIME, 'spanish');
$today = date("Y-m-d");
$ano= substr($today, 2, 2);


$html2 = '

<!--[if gte mso 9]><xml>
 <w:WordDocument>
  <w:View>Normal</w:View>
  <w:Zoom>0</w:Zoom>
  <w:HyphenationZone>21</w:HyphenationZone>
  <w:PunctuationKerning/>
  <w:ValidateAgainstSchemas/>
  <w:SaveIfXMLInvalid>false</w:SaveIfXMLInvalid>
  <w:IgnoreMixedContent>false</w:IgnoreMixedContent>
  <w:AlwaysShowPlaceholderText>false</w:AlwaysShowPlaceholderText>
  <w:Compatibility>
   <w:BreakWrappedTables/>
   <w:SnapToGridInCell/>
   <w:WrapTextWithPunct/>
   <w:UseAsianBreakRules/>
   <w:DontGrowAutofit/>
  </w:Compatibility>
  <w:BrowserLevel>MicrosoftInternetExplorer4</w:BrowserLevel>
 </w:WordDocument>
</xml><![endif]-->

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">&eacute; &uuml; &Ntilde; Por medio del presente
me dirijo a usted, en la oportunidad de saludarle y a "" (su vez hacer la
recomendacion para el uso de los Sistemas Internos que actualmente se
encuentran desarrollados y disponibles para su inicio, los cuales pueden facilitar
el control de los procesos administrativos que se llevan a cabo en la
Institucion y sobre todo en la Unidad que usted dirige, todo esto luego de
exponer sus beneficios de uso.</span></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma"> </span></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">Los Sistemas
Internos mencionados son los siguientes:</span></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><b style="mso-bidi-font-weight:normal"><span style="font-size:11.0pt;line-height:
150%;font-family:Tahoma"> </span></b></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><b style="mso-bidi-font-weight:normal"><span style="font-size:11.0pt;
line-height:150%;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Modulo de Compras
y Almacen del Sistema Integral de Gestion Administrativa (SIGA):</span></b></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">Beneficios:</span></p>

<ul style="margin-top:0cm" type="disc"><li class="MsoNormal" style="text-align:justify;mso-list:l3 level1 lfo1;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Permite
     atender las necesidades de adquisicion de materiales y suministro
     proporcionando a todas las Unidades las provisiones requeridas.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l3 level1 lfo1;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Mediante
     la Solicitud de Egreso<b style="mso-bidi-font-weight:normal"> </b>se
     simplifica los procesos para las requisiciones por departamento de los
     materiales ya que las requisiciones que viajan al almacen, agiliza la
     emision de ordenes de compras, ordenes de servicios, recepcion y despacho
     de mercancia, reduciendo asi los tiempos de respuestas de las Unidades
     Ejecutoras (Compras- Administracion) a las Unidades Solicitantes y
     Bibliotecas.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l3 level1 lfo1;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Facilita
     el control del catalogo de proveedores y catalogo de articulos, a traves
     de las opciones de registro de proveedor y registro de articulo.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l3 level1 lfo1;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Permite
     dar entradas materiales, suministros y bienes muebles, que son adquiridos
     por formas distintas a una Orden de Compra (donaciones, garantias,
     devolucion, entre otras), al dar entrada a un articulo por esta modalidad
     se incrementa el Inventario de Almacen. Y a su vez Despachos de Almacen,
     el cual se dan salida a los materiales, suministro y bienes muebles que se
     encontraban en almacen, y que fueron solicitados a traves de una
     Requisicion.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l3 level1 lfo1;
     tab-stops:list 36.0pt"><span style="font-size:10.0pt;
     font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">La Unidad de Administracion
     tendria un control propio con el Sistema SIGA del inventario, las disposiciones,
     los despachos, etc. Le daria mas eficiencia y eficacia.</span><span style="font-size:10.0pt;font-family:Tahoma"></span></li></ul>

<p class="MsoNormal" style="text-align:justify;mso-hyphenate:auto"><b style="mso-bidi-font-weight:normal"><span style="font-size:11.0pt;
font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR"> </span></b></p>

<p class="MsoNormal" style="text-align:justify;mso-hyphenate:auto"><b style="mso-bidi-font-weight:normal"><span style="font-size:11.0pt;
font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Sistema de Gestion de Servicios
Generales (SIGESEG)</span></b></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">Beneficios:</span></p>

<ul style="margin-top:0cm" type="disc"><li class="MsoNormal" style="text-align:justify;mso-list:l0 level1 lfo2;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Permite
     mantener registro de las herramientas usadas en el area de Servicios
     Generales.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l0 level1 lfo2;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Registro
     y control de los materiales usados en los diversos trabajos realizados en
     las Bibliotecas Publicas y Areas Administrativas de la Institucion.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l0 level1 lfo2;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Reportes
     manera inmediata sobre los servicios pendientes por atender y atendidos.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l0 level1 lfo2;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Registro
     de las actividades y servicios que han sido asignadas el personal de esa
     area.</span></li></ul>

<p class="MsoNormal" style="text-align:justify"><span style="font-size:11.0pt;
font-family:Tahoma"> </span></p>

<p class="MsoNormal" style="text-align:justify"><b style="mso-bidi-font-weight:
normal"><span style="font-size:11.0pt;font-family:Tahoma;mso-ansi-language:
ES-CR" lang="ES-CR">Sistema Gestion de Correspondencia (SIGECOP)</span></b><span style="font-size:11.0pt;font-family:Tahoma"></span></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">Beneficios:</span></p>

<ul style="margin-top:0cm" type="disc"><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Control
     de correspondencia automatizada.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Mantiene
     el formato normado para cada tipo de documento, regulando el uso del
     correlativo y tipo de fuente a usar.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Control
     automatizado de los correlativos por Unidad.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Anticipa
     a la Unidad destino sobre la recepcion de un memorando.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Control
     de tiempos de respuestas entre documentos.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">Contiene
     una base de datos que permite de manera inmediata controlar los
     documentos<span style="mso-spacerun:yes">  </span>pendientes por dar
     respuesta, asi como aquellos que fueron recibidos y/o emitidos<span style="mso-spacerun:yes">  </span>y archivados tanto a nivel interno como
     externo.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l1 level1 lfo3;
     mso-hyphenate:auto;tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma;mso-ansi-language:ES-CR" lang="ES-CR">El
     sistema vincula todas las areas permitiendo que los documentos lleguen
     oportunamente y asi prestar mejor servicio.</span></li></ul>

<p class="MsoNormal" style="text-align:justify"><span style="font-size:11.0pt;
font-family:Tahoma"> </span></p>

<p class="MsoNormal" style="text-align:justify"><b style="mso-bidi-font-weight:
normal"><span style="font-size:11.0pt;font-family:Tahoma">Sistema de Vigilancia
(Centinela)</span></b></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">Beneficios:</span></p>

<ul style="margin-top:0cm" type="disc"><li class="MsoNormal" style="text-align:justify;mso-list:l2 level1 lfo4;
     tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma">Registro
     y control del personal externo que visita las areas administrativas de la
     Institucion.</span></li><li class="MsoNormal" style="text-align:justify;mso-list:l2 level1 lfo4;
     tab-stops:list 36.0pt"><span style="font-size:10.0pt;font-family:Tahoma">Registro
     y control de los bienes que entran y salen de la Institucion.</span></li></ul>

<p class="MsoNormal" style="text-align:justify"><span style="font-size:11.0pt;
font-family:Tahoma"> </span></p>

<p class="MsoNormal" style="text-align:justify"><span style="font-size:11.0pt;
font-family:Tahoma"> </span></p>

<p class="MsoNormal" style="text-align:justify"><span style="font-size:11.0pt;
font-family:Tahoma">En tal sentido esta Unidad se encuentra en plena disposicion
para realizar la induccion que sea necesaria en caso de tomar alguna decision
en relacion a lo antes expuesto.</span></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma"> </span></p>

<p class="MsoNormal" style="text-align:justify;line-height:150%"><span style="font-size:11.0pt;line-height:150%;font-family:Tahoma">Sin mas que hacer
referencia, se despide de usted.</span></p>

<!--[if gte mso 9]><xml>
 <w:LatentStyles DefLockedState="false" LatentStyleCount="156">
 </w:LatentStyles>
</xml><![endif]--><!--[if gte mso 10]>
<style>
 /* Style Definitions */
 table.MsoNormalTable
	{mso-style-name:"Tabla normal";
	mso-tstyle-rowband-size:0;
	mso-tstyle-colband-size:0;
	mso-style-noshow:yes;
	mso-style-parent:"";
	mso-padding-alt:0cm 5.4pt 0cm 5.4pt;
	mso-para-margin:0cm;
	mso-para-margin-bottom:.0001pt;
	mso-pagination:widow-orphan;
	font-size:10.0pt;
	font-family:"Times New Roman";
	mso-ansi-language:#0400;
	mso-fareast-language:#0400;
	mso-bidi-language:#0400;}
</style>
<![endif]-->


';
$html= str_replace("”", '"', $html);
$html= str_replace("“", '"', $html);
$html= str_replace("á", '&aacute;', $html); 
$html= str_replace("Á", '&Aacute;', $html);
$html= str_replace("à", '&aacute;', $html); 
$html= str_replace("À", '&Aacute;', $html);
$html= str_replace("é", '&eacute;', $html);
$html= str_replace("è", '&eacute;', $html);
$html= str_replace("È", '&Eacute;', $html);
$html= str_replace("É", '&Eacute;', $html);
$html= str_replace("ì", '&iacute;', $html);
$html= str_replace("í", '&iacute;', $html);
$html= str_replace("Ì", '&Iacute;', $html);
$html= str_replace("Í", '&Iacute;', $html);
$html= str_replace("ò", '&oacute;', $html);
$html= str_replace("ó", '&oacute;', $html);
$html= str_replace("Ó", '&Oacute;', $html);
$html= str_replace("Ò", '&Oacute;', $html);
$html= str_replace("ù", '&uacute;', $html);
$html= str_replace("ú", '&uacute;', $html);
$html= str_replace("Ù", '&Uacute;', $html);
$html= str_replace("Ú", '&Uacute;', $html);
$html= str_replace("ñ", '&ntilde;', $html);
$html= str_replace("Ñ", '&Ntilde;', $html);
$html= str_replace("ü", '&uuml;', $html);
$html= str_replace("Ü", '&Uuml;', $html);
//==============================================================
//==============================================================
//==============================================================
include("../mpdf.php");
$mpdf=new mPDF('c'); 

$mpdf->AliasNbPages();
$mpdf->SetRightMargin (3);
$mpdf->SetLeftMargin (2);
$mpdf->SetTopMargin (2);
$mpdf->SetAutoPageBreak(automatico,2); 
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

$mpdf->mirrorMargins = true;

$mpdf->SetDisplayMode('fullpage','two');
$lx ='1';
$w=array(7);
$mpdf->SetX(1.5);
$mpdf->SetY($lx); 
$mpdf->SetFillColor(255,255,255);
$mpdf->Cell(0.5);
$mpdf->SetFont('tahomabd','',11);
$mpdf->Cell($w[0],1,''.utf8_decode(strtoupper($inicial_area)).'- '.str_pad($correlativo, 3, "0", STR_PAD_LEFT).' -' .$ano.'',0,'l','l');

$w=array(16);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+2);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->SetFont('tahomabd','',11);
$mpdf->Cell($w[0],0,'  MEMORANDO',0,0,'C');

$w=array(16);
$mpdf->SetX(1.5);
$mpdf->SetY($lx=$lx+0.8);
$mpdf->SetFillColor(200,220,255);
$mpdf->Cell(0.5);
$mpdf->SetFont('tahomabd','',11);
$mpdf->Cell($w[0],0,'',1,0,'C');

$mpdf->WriteHTML($html);

$mpdf->Output();
exit;
//==============================================================
//==============================================================
//==============================================================
//==============================================================
//==============================================================


?>