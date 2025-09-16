<?php 
	session_start();
	if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
	}
	//header
	include_once('../header/header.php');
?>

<?php 
	include_once("../lib/validacionEntrada.php"); 
	include_once("../config/conexionMySql.php"); 

	$conexionMySql= new Conectar();

	if($_POST['boton'] == "guardar"){
		$target_dir = "../imagenes/images_actividad_diaria/";
		$target_file = $target_dir . "actividad-" . basename($_FILES["archivo"]["name"]);
		$uploadOk = 1;
		$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

		if (file_exists($target_file)) {
		    $mensaje = "EL ARCHIVO YA EXISTE";
		    $uploadOk = 0;
		}

		if ($_FILES["archivo"]["size"] > 300000) {
		    $mensaje = "LA IMAGEN ES MUY GRANDE";
		    $uploadOk = 0;
		}

		// Check if image file is a actual image or fake image
		if(isset($_POST["submit"])) {
		    $check = getimagesize($_FILES["archivo"]["tmp_name"]);
		    if($check == false) {
		        $mensaje = "EL ARCHIVO NO ES UNA IMAGEN";
		        $uploadOk = 0;
		    }
		}
		
		// Check if $uploadOk is set to 0 by an error
		if ($uploadOk == 0) {
		    $mensaje = "NO SE PUDO REALIZAR LA CARGA DE LA IMAGEN";
		// if everything is ok, try to upload file
		} else {
		    if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $target_file)) {
		        $mensaje = "La imagen fue cargado con exito";

				$cadenaSQL="INSERT INTO actividad_diaria".
								"(titulo,descripcion,url_image,fecha,activo)".
								"values".
								"('".$_POST['titulo']."', ".
								 "'".$_POST['descripcion']."', ".
								 "'".basename($_FILES["archivo"]["name"])."', ".
								 "'".$_POST['fecha_actividad']."', ".
								 "'".$_POST['activo']."');";
				$conexionMySql->agregar($cadenaSQL);
		    } else {
		        $mensaje = "SE CARGO CON EXITO LA LA ACTIVIDAD DIARIA";
		    }
		}
	}
?>

	<div class="container-fluid">
		<div class="row">
			<div class="col-md-2">
			</div>

			<div class="col-md-8">
   	        	<div class="panel panel-default">
   	                <div class="panel-body">
							<form class="form-horizontal" role="form" method="POST" enctype="multipart/form-data">
									<!--col-md-3 para dar celdas de izquierda a derecha-->
									<!--col-md-offset-6 para dar celdas de derecha a isquierda-->
									<div class="form-group">
										<label class="col-md-6 col-md-offset-2 control-label"><h3><em>Galeria de Imagenes de actividades diarias</em></h3></label>
									</div>

									<div class="form-group">
										<label class="col-md-3 control-label">Titulo de la actividad</label>
										<div class="col-md-8">
											<input type="text" maxlength="29" class="form-control" id="nombres">
										</div>
									</div>

									<div class="form-group">
										<label class="col-md-3 control-label">Descripcion</label>
										<div class="col-md-8">
											<textarea class="form-control" rows="2" id="direccion" maxlength="99"></textarea>
										</div>
									</div>

									<div class="form-group">
										<label class="col-md-3 control-label">Fecha de la Actividad</label>
										<div class="col-md-3">
											<input type="text" class="form-control" id="fecha_actividad" name="fecha_actividad">
										</div>
						                <label class='col-md-3 control-label'>Se muestra en la galeria actual?</label>
										<div class='col-md-1'>
											<div class='radio radio-success radio-inline'>
												<input type='radio' name='activo' value='1' checked="true">
												<label for='radio3'>
												</label>
											</div>
										</div>

										<div class='col-md-1'>
											<div class='radio radio-danger radio-inline'>
												<input type='radio' name='activo' value='0'>
												<label for='radio4'>
												</label>
											</div>
										</div>
									</div>

									<div class="form-group">
										<label class="col-md-3 control-label">Imagen</label>

										<div class="col-md-1">
											<input type="file" id="archivo" name="archivo"/>
										</div>

										<div class="col-md-3 col-md-offset-5">
											<button type="submit" class="btn btn-other" id="boton" name="boton" value="guardar"><i class="fa fa-upload fa-lg"></i></button>
										</div>
									</div>
							</form>

							<?php 
								if(!empty($mensaje)){
									echo "<div class='col-md-12'>".
											 "<div class='jumbotron alert-danger'>".
												 "<h2>".
												 $mensaje.
												 "</h2>".
											 "</div>".
										 "</div>";
								}
							?>

					</div>
				<div>
					
				</div>

				</div><!--Cierre del panel-->
			</div>

			<div class="col-md-2">
			</div>
		</div>
	</div>
<?php
  //footer
  include_once('../footer/footer.php');
?>



<!--
Adjunto La nueva planilla de luis mendoza
-->