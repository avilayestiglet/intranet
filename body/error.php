<?php
	//header
	if(empty($_GET) ){
		header("location:../index.php");
	}else{
		$mensaje = $_GET['mensaje'];
		$tipoErr = $_GET['tipoError'];
		$area    = $_GET['area'];
	}
	include_once('../header/header.php');
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="jumbotron alert-danger">
				<h2>
					<?php echo $mensaje;?>
				</h2>
				<p>
					<?php if($tipoErr == "UsuarioSinPermiso")echo "No posee el acceso a esta Área: <strong>".$_GET['area']."</strong>"; ?>
					<?php if($tipoErr == "AccesoRestringido")echo "Intento ver Datos privados de otro funcionario !";?>
				</p>
				<p>
					Posible Solucion
				</p>

				<ul class="list-group">
				  <li class="list-group-item"><span class='glyphicon glyphicon-asterisk'></span>Intente Iniciar Sesión</li>
				  <li class="list-group-item"><span class='glyphicon glyphicon-asterisk'></span>Hable con el UDT para ver su accesibilidad al sistema</li>
				  <li class="list-group-item"><span class='glyphicon glyphicon-asterisk'></span>Esta Intentado Acceder a unos datos personales del funcionario</li>
				</ul>
			</div>
		</div>
	</div>
</div>
<?php
  //footer
  include_once('../footer/footer.php');
?>
