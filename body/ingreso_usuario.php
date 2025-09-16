<?php 
	//header
	include_once('../header/header.php');
	if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
	}
?>

<?php 
	include_once("../lib/validacionEntrada.php"); 
	include_once("../config/conexionMySql.php"); 

	$conexionMySql= new Conectar();
	$conexionPgSql= new conexion();

	$cadenaSql ="SELECT MAX(fecnom)  FROM  recibo_pago"; 
	$recurso   =$conexionMySql->select($cadenaSql);
	$array     =mysql_fetch_array($recurso);

	$cadenaSql ="SELECT DISTINCT b.cedemp, b.nomemp FROM recibo_pago b WHERE b.fecnom = '".$array['0']."' GROUP BY b.cedemp"; 
	$recurso   =$conexionMySql->select($cadenaSql);

	if( isset($_POST['nombre']) and (isset($_POST['apellido']))  and (isset($_POST['cedula'])) and (isset($_POST['correo'])) and (isset($_POST['usuario'])) and (isset($_POST['clave'])) ){
		$fecha_actual=date("Y-m-d");
		$hora_actual=date("H:i:s");
		$cadenaSql="insert into usuario".
		"(cedula, ".
		 "nombre, ".
		 "apellido, ".
		 "correo, ".
		 "usuario, ".
		 "clave, ".
		 "nivel, ".
		 "fec_reg, ".
		 "hora)".
		"values".
		"('".$_POST['cedula']."', ".
		" '".strtoupper($_POST['nombre'])."', ".
		" '".strtoupper($_POST['apellido'])."', ".
		" '".strtoupper($_POST['correo'])."', ".
		" '".$_POST['usuario']."', ".
		" '".$_POST['clave']."', ".
		" '".$_POST['nivel']."', ".
		" '".$fecha_actual."', ".
		" '".$hora_actual."')";

		if ($conexionPgSql->envia_registroweb($cadenaSql) == true){
			$ejecucion['proceso'] = TRUE;
			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Creado Con exito el Usuario";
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
								<div class="col-md-3">
									<h3 class="text-center">
										<strong>Ingreso de Usuario</strong>
									</h3>
								</div>
								<div class="col-md-5 col-md-offset-4">
									<h4>
										<?php
											if( isset($_POST['nombre']) or (isset($_POST['apellido']))  or (isset($_POST['cedula'])) or (isset($_POST['correo'])) or (isset($_POST['usuario'])) or (isset($_POST['clave'])) ){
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
								<div class="col-md-12">
									<form class='form-horizontal' method='POST'>
											<div class="col-md-1">
											    <label class='control-label'>Usuario</label>
											</div>
										    <div class='col-md-4'>
											    <select id="cedulaUsuario" name="cedulaUsuario" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="580">
													<option value="">SELECCIONE</option>
													<?php								
														while ($array=mysql_fetch_array($recurso))
														{
															$usua_intra="SELECT cedemp FROM recibo_pago where cedemp = '".$array['cedemp']."'"; 
															$clas_usua_intra=$conexionPgSql->consulta_lista($usua_intra);
															$res_clas_usua_intra=pg_num_rows($clas_usua_intra);	
															if ($res_clas_usua_intra == 0){		 
																echo '<option value="'.$array['cedemp'].'" data-subtext="Cedula='.$array['cedemp'].'">'.$array['nomemp'].'</option>';
															}
														}
													?>
												</select> 					
										    </div>
                                            
											<div class="col-md-1 col-md-offset-2">
											</div>
										    <div class='col-md-3'>
										    </div>
											<input type="hidden" id="botonMostrar" name="botonMostrar" value="mostrar">
									</form>
								</div>
							</div>	
						
							<br>

							<div class="row hide" id="mostrarForm">
								<div class="col-md-7">
										<div class="panel panel-sp">
											<div class="panel-heading"><i class="fa fa-industry fa-lg"></i> Creacion del Usuario para acceder a la Intranet</div>
											<div class="panel-body">
												<form class="form-horizontal" method="POST">
														<div class="form-group">
															<label class="col-md-3 control-label">Nombre</label>
															<div class="col-md-9">
																<input type="text" class="form-control" name="nombre" id="nombre">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 control-label">Apellido</label>
															<div class="col-md-3">
																<input type="text" class="form-control" name="apellido" id="apellido">
															</div>

															<label class="col-md-2 control-label">Correo Electronico</label>
															<div class="col-md-4">
																<input type="email" class="form-control" name="correo" id="correo">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 control-label">Usuario</label>
															<div class="col-md-3">
																<input type="text" class="form-control" name="usuario" id="usuario">
															</div>

															<label class="col-md-2 control-label">Clave</label>
															<div class="col-md-4">
																<input type="text" class="form-control" name="clave" id="clave">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 col-md-offset-6 control-label">Tipo Usuario</label>
															<div class="col-md-4">
															    <select id="nivel" name="nivel" class="selectpicker" data-dropup-auto="false" data-width="202">
																	<option value="2">Personal</option>
																	<option value="1" selected>Administrativo</option>
																</select> 					
															</div>
															<input type="hidden" name="cedula" id="cedula" value="">
														</div>

														<div class="form-group">
															<div class="col-md-3 col-md-offset-9">
																<button type="submit" class="btn btn-other"><i class="fa fa-floppy-o fa-lg"></i> Agregar</button>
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


