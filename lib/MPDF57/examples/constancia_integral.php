<?php
// OPCIONAL: Desactiva los warnings deprecated (pero sí muestra errores fatales)
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 1);

require("../../../config/conexionMySql.php");
require("../../../config/class_funciones.php");
require("../../../lib/convertfecha.php");
require("../../../lib/convertnumeros.php");

$classconec = new conexion();
$codemp = $_REQUEST['cedula'];
$codigo = $_REQUEST['codigo'];
$fe = date("Y-m-d");

$prueba = "insert into segbitaco (cedula,fecha,hora,item,codigo,fecharecib) values('" . $codemp . "','" . date("Y-m-d") . "','" . date("H:i:s") . "','CONSTANCIA I','" . $codigo . "','" . $fe . "')";
$classregistroweb = $classconec->envia_registroweb($prueba);
$cedula = $_REQUEST['cedula'];

$fe3 = date("F");
$meses = [
    "January" => "Enero", "February" => "Febrero", "March" => "Marzo", "April" => "Abril",
    "May" => "Mayo", "June" => "Junio", "July" => "Julio", "August" => "Agosto",
    "September" => "Septiembre", "October" => "Octubre", "November" => "Noviembre", "December" => "Diciembre"
];
if (isset($meses[$fe3])) $fe3 = $meses[$fe3];

$dia1 = date("d");
if ($dia1 <= 10) {
    $fe4 = date("Y");
    $fe5 = date("F");
    $numMeses = [
        "January" => "12", "February" => "01", "March" => "02", "April" => "03", "May" => "04",
        "June" => "05", "July" => "06", "August" => "07", "September" => "08", "October" => "09",
        "November" => "10", "December" => "11"
    ];
    if (isset($numMeses[$fe5])) $fe5 = $numMeses[$fe5];
    if ($fe5 == "12") $fe4 = date("Y") - 1;
    $diasPorMes = [
        "01" => "31", "02" => "29", "03" => "31", "04" => "30", "05" => "31", "06" => "30",
        "07" => "31", "08" => "31", "09" => "30", "10" => "31", "11" => "30", "12" => "31"
    ];
    $dianom = isset($diasPorMes[$fe5]) ? $diasPorMes[$fe5] : "31";
} elseif ($dia1 > 10 && $dia1 < 26) {
    $fe4 = date("Y");
    $fe5 = date("m");
    $dianom = "15";
} elseif ($dia1 > 25) {
    $fe4 = date("Y");
    $fe5 = date("m");
    $diasPorMes = [
        "01" => "31", "02" => "29", "03" => "31", "04" => "30", "05" => "31", "06" => "30",
        "07" => "31", "08" => "31", "09" => "30", "10" => "31", "11" => "30", "12" => "31"
    ];
    $dianom = isset($diasPorMes[$fe5]) ? $diasPorMes[$fe5] : "31";
}
$fechnom = $fe4 . "-" . $fe5 . "-" . $dianom;
$anodoc = date("Y");

$in = new Conectar();
$srp = "select * from recibo_pago where cedemp='" . $cedula . "' and fecnom='" . $fechnom . "'";
$msrc = $in->select($srp);
$msrp = $in->select($srp);

// Comprobar resultados
if ($msrc && method_exists($msrc, 'num_rows') && $msrc->num_rows > 0) {
    $rmsrp = $msrp->fetch_array();
    $codemp = $rmsrp[0];
    $nomemp = $rmsrp[1];
    $nomnom = $rmsrp[11];
    $codniv = $rmsrp[13];
    $codcon = $rmsrp[2];
    $fecnomdes = $rmsrp["fecnomdes"];
    $nomban = $rmsrp["nomban"];

    $srp3 = "select fecing from nphojint where cedula='" . $codemp . "'";
    $racum3 = $in->select($srp3);
    $reracum3 = $racum3->fetch_array();
    $fecing = fsalida($reracum3[0]);

    list($aingreso, $mingreso, $dingreso) = explode("-", $fecing);
    $mesesNum = [
        "01" => "Enero", "02" => "Febrero", "03" => "Marzo", "04" => "Abril",
        "05" => "Mayo", "06" => "Junio", "07" => "Julio", "08" => "Agosto",
        "09" => "Septiembre", "10" => "Octubre", "11" => "Noviembre", "12" => "Diciembre"
    ];
    if (isset($mesesNum[$mingreso])) $mingreso = $mesesNum[$mingreso];

    $srp4 = "select * from recibo_pago where cedemp='" . $cedula . "' and fecnom='" . $fechnom . "'";
    $racum4 = $in->select($srp4);
    $reracum4 = $racum4->fetch_array();
    $asigna2 = $reracum4[0] * 2; // Por revisar
    $desniv = $reracum4[14];

    $srp6 = "select nomcar from recibo_pago where cedemp='" . $cedula . "' and fecnom='" . $fechnom . "' order by asigna desc, saldo desc";
    $racum6 = $in->select($srp6);
    $reracum6 = $racum6->fetch_array();
    $nomcar = $reracum6[0];

    // --- Aquí sigue el resto de bloques de tu código, si tienes más variables ---
    // No pongo los bucles ni tabla de montos por claridad. Si necesitas esa parte también reconciliada a mysqli, avísame.

} else {
    die("No hay datos para imprimir. Revisa el filtro de tu consulta.");
}

$dia2 = date("d");

// ====================================================
// ===============  mPDF  ===============

include("../mpdf.php");
$mpdf = new mPDF('c','LETTER','tahomad',25,25,25,25,20,100);
$mpdf->AliasNbPages();
$mpdf->SetRightMargin(30);
$mpdf->SetLeftMargin(30);
$mpdf->SetTopMargin(18);
$mpdf->SetAutoPageBreak(true,2);
$mpdf->Footer();
$mpdf->AddPage();
$mpdf->Ln();

// ENCABEZADO
$imagen = '<div width="712" align="right" style="background-color:#FFFFFF;">
<img src="../../../imagenes/logobiblioteca.GIF" width="946" height="76" align="bottom" />
</div>';
$mpdf->WriteHTML($imagen);

// ... aquí sigue el resto de tu escritura a mPDF (tablas, HTML ...)
// CONTRUYE `$correlativo2` Y ESCRÍBELO ASÍ
$correlativo2 = '
<p align="justify">Quien suscribe Director(a) de L&iacute;nea de Gesti&oacute;n Humana del Instituto Aut&oacute;nomo de Bibliotecas en Informaci&oacute;n de Miranda, por medio de la presente hace constar que los datos indicados corresponden a la (el) ciudadana(o) '.$nomemp.', titular de la C&eacute;dula de Identidad No. V-'.$cedula.', quien pertenece a la n&oacute;mina de '.$nomnom.' desde el d&iacute;a '.utf8_decode($aingreso).' de '.utf8_decode($mingreso).' de '.utf8_decode($dingreso).', desempe&ntilde;ando el cargo de '.$nomcar.' adscrito a la '.$desniv.', devengando un sueldo integral de ('.number_format($asigna2,2).').</p>
<p align="justify">Constancia que se expide en la ciudad de Los Teques a los '.$dia2.' d&iacute;as del mes de '.$fe3.' del a&ntilde;o '.$anodoc.'.</p>
';

$mpdf->WriteHTML($correlativo2);

// ... agrega los siguientes bloques así como tenías tu código original...

$mpdf->Output();
exit;
?>