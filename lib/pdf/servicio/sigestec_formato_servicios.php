<?php
session_start(); 
include("config/class_privilegio.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Formato de Ejecución de Servicios</title>
<link rel="stylesheet" type="text/css" href="view.css" media="all">
<script type="text/javascript" src="view.js"></script>
<script type="text/javascript" src="ajax.js"></script>
<style>
<!--
td{
 width:100px;
 border-style:hidden;
}
a{
 text-decoration:underline;
 cursor:pointer;
}
-->
</style>
</head>
<body id="main_body" >
	
	<img id="top" src="top.png" alt="">
	<div id="form_container">
	
		<h1><a>Formato de Ejecución de Servicios</a></h1>
		<form id="form_154687" class="appnitro"  method="post" action="">
					<div class="form_description">
			<h2>Formato de Ejecución de Servicios</h2>
			<p>Formato de Servicios por Ejecutarse</p>
		</div>						
	            <p><strong>Lista de Casos </strong></p>
			        <div style="margin:auto;width:600px;text-align:left">
                      <table border="1px">
                        <tr>
                          <td align="center">Unidad</td>
                          <td align="center">FSolicitud</td>
                          <td align="center">FAtencion</td>
                          <td align="center">T&eacute;cnico</td>
                          <td align="center">TK</td>
                          <td align="center">Impresión-POM</td>
                          <td align="center">Editar Trabajo</td>
                        </tr>
                      </table>
			          <div id="contenido">
                        <?php include('paginador.php')?>
                      </div>
	          </div>
		</form>	
		<div id="footer"></div>
	</div>
	<img id="bottom" src="bottom.png" alt="">
	</body>
</html>