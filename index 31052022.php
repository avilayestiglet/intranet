<?php
//    header('Location: body/index.php');
include_once("config/class_funciones.php");
session_start();



if(isset($_POST['boton'])){
    $Conexion = New conexion();
    $usuario = $Conexion->validarUsuario($_POST['usuario'], $_POST['clave']);
    if($usuario['usuario'] == TRUE) {

        //cargo los datos en las variables de session para poder hacer uso de ellas
        //en cualquier lado y en todo momento
        $Conexion->validarTipoUsuario($_SESSION['cedula']);        
 //       header("location:../index.php");
	    header('Location: body/index.php');
    }
    unset($Conexion);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Intranet IABIM</title>
    <meta charset="utf-8">
    <meta name="description" content="Intranet del cecilio acosta gobierno de miranda, venezuela">
    <meta name="keywords" content="Intranet, Intranet Miranda, Gobierno de Miranda">
    <meta name="author" content="Unidad Tecnologica Iabim">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/daterangepicker.css">
    <link rel="stylesheet" href="js/DataTables-1.10.7/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/font-awesome-animate.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/fuelux.css">

    <!--LIBRERIA INDEPENDIENTE-->
        <link rel="stylesheet" href="font-awesome-4.4.0/css/font-awesome.css">
    <!---->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
body {
	margin-left: 250px;
	margin-right: 200px;
	background-image: url(css/images/fondo2.jpg);
	background-repeat: no-repeat;
}
.Estilo3 {color: #ECECEC}
-->
</style>
</head>
<?php
 echo "<br>"; 
?>
<?php
 echo "<br>"; 
?>

<?php
 echo "<br>"; 
?>

		<div class="row banner-top">
			<div class="col-md-5">
				<div class="center-panel panel-default">
					<div class="center-panel-heading">
						<h3 align="center" class="panel-title">
							<strong>INGRESAR A LA<span class="Estilo3"></span> INTRANET</strong>						</h3>
					</div>
					<div class="panel-body">
						<form role="form" class="form-horizontal" method="POST">
				            <div class="form-group">
				                <label for="Usuario" class="control-label col-sm-3">Usuario</label>
				                <div class="col-sm-9">
    				                <input type="text" class="form-control" id="usuario" name="usuario" />
				                </div>
				            </div>
				            <div class="form-group">
				                <label for="Clave" class="control-label col-sm-3">Clave</label>
				                <div class="col-sm-9">
	                                <input type="password" class="form-control" id="clave" name="clave" />
				                </div>
<!--
				                <div class="col-sm-4">
				                    <a class="btn btn-link" href="/Clave/Paso1">¿Olvidó su clave?</a>
				                </div>
-->
				            </div>
				            <div class="col-sm-9 col-sm-offset-3">
                           		<button id="boton" name="boton" value="iniciarSesion" type="submit" class="btn btn-info btn-lg btn-block">Ingresar</button>
				            </div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-md-7">
				<div class="center-panel panel-default">
					<div class="center-panel-heading">
						<h3 class="panel-title">&nbsp;</h3>
				  </div>
					<div class="panel-body">
						<blockquote>
						    <p class="lead"><h4 align="justify">“Solo los Funcionarios del Instituto Autónomo de Bibliotecas e Información de Miranda (IABIM), Sí aun no conoce sus datos de acceso, debe comunicarse con la Dirección de Línea de Tecnología de la Información del IABIM” </h4>
					      </p>
						</blockquote>
					</div>
				</div>
			</div>
		</div>
<div class="row banner-top">
			<div class="col-md-12">
				<nav class="navbar navbar-default navbar-fixed-bottom background-banner-footer">				</nav>
			</div>
</div>
	</div>
</body>
</html>


