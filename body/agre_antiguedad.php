<head>
	<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=utf-8" />

	<!-- link calendar resources -->
	<link rel="stylesheet" type="text/css" href="tcal.css" />
	<script type="text/javascript" src="tcal.js"></script> 
</head>
<?php 
	//header
	include_once('../header/header.php');
	if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
	}
	include_once("../lib/validacionEntrada.php"); 
	include_once("../config/conexionMySql.php"); 
	require("../lib/convertfecha.php");
	//require("../config/class_funciones.php");
	$conexionMySql= new Conectar();
	$conexionPgSql= new conexion();
	//$classconec= new conexion();
	$cedant = $_GET["cedula"];
	$queryconsultacargo="select * from usuario where cedula='".$cedant."'";
	$in= new Conectar();
    $classlista=$conexionPgSql->consulta_lista($queryconsultacargo);
	$row=pg_fetch_array($classlista);
	$nombrefun=$row[1]." ".$row[2];
	
	if( isset($_POST['cedant']) and (isset($_POST['date']))  and (isset($_POST['date2'])) and (isset($_POST['observacion']))  ){
		$cadenaSql="insert into priantig".
		"(cedemp, ".
		 "fecing, ".
		 "fecegr, ".
		 "observ) ".
		"value ".
		"('".$_POST['cedant']."', ".
		" '".fentrada($_POST['date'])."', ".
		" '".fentrada($_POST['date2'])."', ".
		" '".strtoupper($_POST['observacion'])."')";

		if ($conexionMySql->agregar($cadenaSql) == true){
			$ejecucion['proceso'] = TRUE;
			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Creado Con exito registro de antiguedad";
		}else{	
			$ejecucion['proceso'] = FALSE;
			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de insertar, datos incorrectos";
		}
	}else{
		$ejecucion['proceso'] = FALSE;
		$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Algunos valores se encuentran vacios";
	}


?>

	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
   	        	<div class="panel panel-default">
   	                <div class="panel-body">
							<div class="row">
								<div class="col-md-12">
									<h3 class="text-center">
										<strong>Ingreso de Antiguedad</strong>
									</h3>
								</div>
								<div class="col-md-2 col-md-offset-4">
									<h4>
										<?php
											if( isset($_POST['cedant']) and (isset($_POST['date']))  and (isset($_POST['date2'])) and (isset($_POST['observacion'])) ){
												if($ejecucion['proceso'] == true){
													echo $ejecucion['mensaje'];
												}else{
													echo $ejecucion['mensaje'];
												}
											}
										?>
									</h4>
								</div>
							</div>

							<br>
							<div class="row">
							</div>	
						
							<br>

												<form class="form-horizontal" method="POST">
														<div class="form-group">
															<label class="col-md-3 control-label">Nombre</label>
															<div class="col-md-7">
																<input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo $nombrefun?>">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 control-label">Fecha De Ingreso</label>
															<div class="col-md-2">
															<input type="text" name="date" class="tcal" value="" /></div>

															<label class="col-md-2 control-label">Fecha de Egreso</label>
															<div class="col-md-2">
															<input type="text" name="date2" class="tcal" value="" /></div>

														</div>

														<div class="form-group">
															<label class="col-md-3 control-label">Observaci&oacute;n</label>
															<div class="col-md-7">
																<input type="text" class="form-control" name="observacion" id="observacion">
															</div>

															
														</div>

													
															<input type="hidden" name="cedant" id="cedant" value="<?php echo $cedant;?>">
														</div>

														<div class="form-group">
															<div class="col-md-1 col-md-offset-4">
																<button type="submit" class="btn btn-other"><i class="fa fa-floppy-o fa-lg"></i> Agregar</button>
															</div>
															<div class="col-md-3 col-md-offset-1">
                                                            <a href="calculo_antiguedad.php"><img src="img/flechaiz.png" alt="Regresar" width="100" height="35"></a>
<?php 
if (isset($_REQUEST['Regresar'])){   
			print '<script language="JavaScript">';
			print 'location.href = "calculo_antiguedad.php?cedant='.$cedant.'";';
			print '</script>';
}
 ?>  
															</div>
														</div>
												</form>
											</div>
										</div>
								</div>
								<div class="col-md-5">
								</div>
							</div>
				</div>
			</div>
		</div>
	</div>


