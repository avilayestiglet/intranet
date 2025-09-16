<?php
// está funcion toma un fecha con formato 01/12/2002 
// y lo transforma a 2002/12/01 antes de guardarlo en 
// una base de datos mysql
function fentrada($cfecha)
{
	$uno=substr($cfecha, 0, 2);
	$dos=substr($cfecha, 3, 2);
	$tres=substr($cfecha, 6, 4);
	$cad2 = ($tres."-".$dos."-".$uno);
	return $cad2;
}

function fentrada1($fecha_vencimiento)
{
	$uno=substr($fecha_vencimiento, 0, 2);
	$dos=substr($fecha_vencimiento, 3, 2);
	$tres=substr($fecha_vencimiento, 6, 4);
	$cad2=($tres."-".$dos."-".$uno);
	return $cad2;
}

function fentrada2($cfecha)
{
	$uno=substr($cfecha, 0, 2);
	$dos=substr($cfecha, 3, 2);
	$tres=substr($cfecha, 6, 4);
	$cad2 =($tres."-".$dos."-".$uno);
	return $cad2;
}
// Está funcion hace lo contrario toma una fecha con 
// formato 2002/12/01 y lo transforma a 01/12/2002
// antes de mostrarlo en una página, despues de leerlo 
// desde una base de datos mysql
function fsalida($cfechasali)
{
	$tres=substr($cfechasali, 0, 4);
	$dos=substr($cfechasali, 5, 2);
	$uno=substr($cfechasali, 8, 2);
	$cad = ($uno."-".$dos."-".$tres);
	return $cad;
}
function fsalida2($cfechasali)
{
	$tres=substr($cfechasali, 0, 4);
	$dos=substr($cfechasali, 5, 2);
	$uno=substr($cfechasali, 8, 2);
	$cad = ($uno."/".$dos."/".$tres);
	return $cad;
}
function fsalida3($cfechasali)
{
	$tres=substr($cfechasali, 0, 4);
	$dos=substr($cfechasali, 5, 2);
	$uno=substr($cfechasali, 8, 2);
	$cad = ($uno."-".$dos."-".$tres);
	return $cad;
}
?>