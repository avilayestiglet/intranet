<?php 

require("../../../config/conexionMySql.php");
require("../../../config/class_funciones.php");
require("../../../lib/convertfecha.php");
require("../../../lib/convertnumeros.php");

$classconec = new conexion();
$codemp = $_REQUEST['cedula'];
$codigo = $_REQUEST['codigo'];
$fe = date("Y") . "-" . date("m") . "-" . date("d");

// Registrar en bitácora
$prueba = "insert into segbitaco (cedula,fecha,hora,item,codigo,fecharecib) values('" . $codemp . "','" . date("Y-m-d") . "','" . date("H:i:s") . "','CONSTANCIA B','" . $codigo . "','" . $fe . "')";
$classregistroweb = $classconec->envia_registroweb($prueba);
$cedula = $_REQUEST['cedula'];

// Traducción de meses
$fe3 = date("F");
$meses = [
    "January" => "Enero","February" => "Febrero","March" => "Marzo",
    "April" => "Abril","May" => "Mayo","June" => "Junio",
    "July" => "Julio","August" => "Agosto","September" => "Septiembre",
    "October" => "Octubre","November" => "Noviembre","December" => "Diciembre"
];
if (isset($meses[$fe3])) $fe3 = $meses[$fe3];

// Cálculo de fechas y variables
$dia1 = date("d");
if ($dia1 <= 10) {
    $fe4 = date("Y");
    $fe5 = date("F");
    $numMeses = ["January"=>"12","February"=>"01","March"=>"02","April"=>"03","May"=>"04","June"=>"05","July"=>"06","August"=>"07","September"=>"08","October"=>"09","November"=>"10","December"=>"11"];
    if (isset($numMeses[$fe5])) $fe5 = $numMeses[$fe5];
    if ($fe5 == "12") $fe4 = date("Y") - 1;

    $diasPorMes = ["01"=>"31","02"=>"29","03"=>"31","04"=>"30","05"=>"31","06"=>"30","07"=>"31","08"=>"31","09"=>"30","10"=>"31","11"=>"30","12"=>"31"];
    $dianom = isset($diasPorMes[$fe5]) ? $diasPorMes[$fe5] : "31";
} elseif ($dia1 > 10 && $dia1 < 26) {
    $fe4 = date("Y");
    $fe5 = date("m");
    $dianom = "15";
} elseif ($dia1 > 25) {
    $fe4 = date("Y");
    $fe5 = date("m");
    $diasPorMes = ["01"=>"31","02"=>"29","03"=>"31","04"=>"30","05"=>"31","06"=>"30","07"=>"31","08"=>"31","09"=>"30","10"=>"31","11"=>"30","12"=>"31"];
    $dianom = isset($diasPorMes[$fe5]) ? $diasPorMes[$fe5] : "31";
}

$fechnom = $fe4 . "-" . $fe5 . "-" . $dianom;
$anodoc = date("Y");

// INSTANCIA DE LA CLASE QUE SE CONECTA CON MYSQL
$in = new Conectar();

// ** CONSULTA CORREGIDA Y COMPROBACIÓN DE RESULTADO **
$srp = "select * from recibo_pago where cedemp='" . $cedula . "' and fecnom='" . $fechnom . "' order by asigna desc, saldo desc";
$msrc = $in->select($srp);
$msrp = $in->select($srp);

// Si tu clase retorna mysqli_result (objeto):
if ($msrc && method_exists($msrc, 'num_rows') && $msrc->num_rows > 0) {
    $rmsrp = $msrp->fetch_array();
    $codemp = $rmsrp[0];
    $nomemp = $rmsrp[1];
    $nomnom = $rmsrp[11];
    $nomcar = $rmsrp[4];
    $codniv = $rmsrp[13];
    $fecnomdes = $rmsrp["fecnomdes"];
    $nomban = $rmsrp["nomban"];

    $srp3 = "select fecing from nphojint where cedula='" . $codemp . "'";
    $racum3 = $in->select($srp3);
    $reracum3 = $racum3->fetch_array();
    $fecing = fsalida($reracum3[0]);
    list($aingreso, $mingreso, $dingreso) = explode("-", $fecing);
    $espMeses = ["01"=>"Enero","02"=>"Febrero","03"=>"Marzo","04"=>"Abril","05"=>"Mayo","06"=>"Junio","07"=>"Julio","08"=>"Agosto","09"=>"Septiembre","10"=>"Octubre","11"=>"Noviembre","12"=>"Diciembre"];
    if (isset($espMeses[$mingreso])) $mingreso = $espMeses[$mingreso];

    $srpnom = "select nomina2 from recibo_pago where cedemp='" . $cedula . "' and fecnom='" . $fechnom . "'";
    $racumnom = $in->select($srpnom);
    $reracumnom = $racumnom->fetch_array();
    $nomcontipo = $reracumnom[0];
    if ($nomcontipo == 'O01') $tiposue = 'SALARIO';
    else if ($nomcontipo == 'A99') $tiposue = 'SUELDO AN';
    else $tiposue = 'SUELDO';

    $srp4 = "select * from recibo_pago where nomcon='" . $tiposue . "' and cedemp='" . $cedula . "' and fecnom='" . $fechnom . "' order by asigna desc, saldo desc";
    $racum4 = $in->select($srp4);
    $reracum4 = $racum4->fetch_array();
    $asigna2 = $reracum4[6]*2;
    $desniv = $reracum4[14];

    // Aquí van tus str_replace de limpieza (sin cambios).
    // ...

}
$dia2 = date("d");

// ===================== mPDF ========================= //
include("../mpdf.php");
// CORRECCION CRÍTICA: asegúrate de que tu clase se llama exactamente como en tu mPDF
// Si usas MPDF 5.x:
$mpdf = new mPDF('c','LETTER','tahomad',25,25,25,25,20,100);
// Si usas MPDF moderno descomenta este y comenta el anterior:
// $mpdf = new \Mpdf\Mpdf([ ... opciones ... ]);

$mpdf->AliasNbPages();
$mpdf->SetRightMargin (30);
$mpdf->SetLeftMargin (30);
$mpdf->SetTopMargin (18);
$mpdf->SetAutoPageBreak(true,1); 
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

// ==== Todo tu bloque HTML de generación sigue igual ============
// ...
// Al final:
$mpdf->Output();
exit;
?>