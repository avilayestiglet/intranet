<?php 
	include_once('../config/conexionMySql.php');
	include_once("../lib/validacionEntrada.php"); 
	//require("../config/class_funciones.php");
	//$classconec= new conexion();
$classconec= new Conectar();	
//$in= new Conectar();	

$fecing = $_GET["fecing"];
$cedant = $_GET["cedula"];

$sql = "DELETE FROM priantig WHERE cedemp ='$cedant' and fecing ='$fecing'";
$result=$classconec->eliminar($sql);
//$result = mysql_query($sql);
         if($result)
         {
			print '<script language="JavaScript">';
			print 'alert("Registro eliminado satisfactorimente");';
			print 'location.href = "calculo_antiguedad.php?cedant='.$cedant.'";';
			print '</script>';
         }
         else
         {
            echo "Hubo un problema borrando el registro.";
         }

?>

