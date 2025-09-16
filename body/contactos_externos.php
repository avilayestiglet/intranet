<?php 
	//header
	include_once('../header/header.php');
	if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
	}
?>

<?php 
	require("../modelo/registroComunicaciones/interno/conexion/dbms.php");
	include_once("../lib/validacionEntrada.php"); 

	$classconec= new conexion();
	$cadenaSql ="select * from empresa";
	$recursoEmpresa=$classconec->consulta_lista($cadenaSql);

	$cadenaSql ="select * from empresa_contacto";
	$recursoContacto=$classconec->consulta_lista($cadenaSql);

/**
MODIFICACION DE CONTACTO
**/
if (isset($_POST['modificarContacto']) && $_POST['modificarContacto'] === "modificar") {
    if (comprobarValoresPOST($_POST)) {
        $nombre = isset($_POST['nombre']) ? strtolower($_POST['nombre']) : '';
        $apellido = isset($_POST['apellido']) ? strtolower($_POST['apellido']) : '';
        $correo1 = isset($_POST['correo_1']) ? strtolower($_POST['correo_1']) : '';
        $correo2 = isset($_POST['correo_2']) ? strtolower($_POST['correo_2']) : '';
        $telef_local1 = isset($_POST['telefono_loc_1']) ? $_POST['telefono_loc_1'] : '';
        $telef_local2 = isset($_POST['telefono_loc_2']) ? $_POST['telefono_loc_2'] : '';
        $telef_movil1 = isset($_POST['telefono_mov_1']) ? $_POST['telefono_mov_1'] : '';
        $telef_movil2 = isset($_POST['telefono_mov_2']) ? $_POST['telefono_mov_2'] : '';
        $ext = isset($_POST['ext']) ? $_POST['ext'] : '';
        $cargo = isset($_POST['cargo']) ? strtolower($_POST['cargo']) : '';
        $idContacto = isset($_POST['idContacto']) ? $_POST['idContacto'] : '';

        $cadenaSql = "UPDATE empresa_contacto SET " .
            "nombre='" . $nombre . "', " .
            "apellido='" . $apellido . "', " .
            "correo1='" . $correo1 . "', " .
            "correo2='" . $correo2 . "', " .
            "telef_local1='" . $telef_local1 . "', " .
            "telef_local2='" . $telef_local2 . "', " .
            "telef_movil1='" . $telef_movil1 . "', " .
            "telef_movil2='" . $telef_movil2 . "', " .
            "ext='" . $ext . "', " .
            "cargo='" . $cargo . "' " .
            "WHERE id='" . $idContacto . "'";

        if ($classconec->envia_registroweb($cadenaSql) === true) {
            $ejecucion['proceso'] = true;
            $ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success faa-pulse animated faa-fast'></i> Los datos del Contacto modificados con éxito";
        } else {
            $ejecucion['proceso'] = false;
            $ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger faa-pulse animated faa-fast'></i> Ocurrió un error actualizando los datos";
        }
    } else {
        $ejecucion['proceso'] = false;
        $ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger faa-pulse animated faa-fast'></i> Alguno de los campos se encuentra vacío";
    }
}
/**
MODIFICACION DE EMPRESA
**/
if (isset($_POST['modificarEmpresa']) && $_POST['modificarEmpresa'] === "modificar") {
    if (comprobarValoresPOST($_POST)) {
        $rifNuevo = isset($_POST['rifNuevo']) ? strtoupper($_POST['rifNuevo']) : '';
        $nombre = isset($_POST['nombre']) ? strtoupper($_POST['nombre']) : '';
        $direccion = isset($_POST['direccion']) ? strtoupper($_POST['direccion']) : '';
        $correo = isset($_POST['correo']) ? $_POST['correo'] : '';
        $pag_web = isset($_POST['pag_web']) ? $_POST['pag_web'] : '';
        $telefono_1 = isset($_POST['telefono_1']) ? $_POST['telefono_1'] : '';
        $telefono_2 = isset($_POST['telefono_2']) ? strtoupper($_POST['telefono_2']) : '';
        $telefono_3 = isset($_POST['telefono_3']) ? strtoupper($_POST['telefono_3']) : '';
        $fax = isset($_POST['fax']) ? strtoupper($_POST['fax']) : '';
        $id = isset($_POST['id']) ? $_POST['id'] : '';

        $cadenaSql = "UPDATE empresa SET " .
            "rif='" . $rifNuevo . "', " .
            "empresa='" . $nombre . "', " .
            "direccion='" . $direccion . "', " .
            "correo='" . $correo . "', " .
            "pag_web='" . $pag_web . "', " .
            "telefono1='" . $telefono_1 . "', " .
            "telefono2='" . $telefono_2 . "', " .
            "telefono3='" . $telefono_3 . "', " .
            "fax='" . $fax . "' " .
            "WHERE id='" . $id . "'";

        if ($classconec->envia_registroweb($cadenaSql) === true) {
            $ejecucion['proceso'] = true;
            $ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success faa-pulse animated faa-fast'></i> Los datos de la Empresa modificados con éxito";
        } else {
            $ejecucion['proceso'] = false;
            $ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger faa-pulse animated faa-fast'></i> Ocurrió un error actualizando los datos";
        }
    } else {
        $ejecucion['proceso'] = false;
        $ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger faa-pulse animated faa-fast'></i> Alguno de los campos se encuentra vacío";
    }
}	
/**
AGREGAR CONTACTO
**/
if (isset($_POST['contactoAgregar']) && $_POST['contactoAgregar'] === "agregar") {
    $queryconteo = "select max(id) from empresa_contacto";
    $classconteo = $classconec->consulta_lista($queryconteo);
    $conteo2 = pg_fetch_array($classconteo);

    if ($conteo2[0] === null) {
        $indice1 = 0;
        $indice = $indice1 + 1;
    } else {
        $indice = $conteo2[0] + 1;
    }

    if (comprobarValoresPOST($_POST)) {
        // Validar y asignar variables con isset para evitar notices
        $id_empresa = isset($_POST['id_empresa']) ? $_POST['id_empresa'] : '';
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
        $apellido = isset($_POST['apellido']) ? $_POST['apellido'] : '';
        $correo_1 = isset($_POST['correo_1']) ? $_POST['correo_1'] : '';
        $correo_2 = isset($_POST['correo_2']) ? $_POST['correo_2'] : '';
        $telefono_local_1 = isset($_POST['telefono_local_1']) ? $_POST['telefono_local_1'] : '';
        $telefono_local_2 = isset($_POST['telefono_local_2']) ? $_POST['telefono_local_2'] : '';  // parece que en tu código original repetías la misma variable dos veces
        $tel_mov_1 = isset($_POST['tel_mov_1']) ? $_POST['tel_mov_1'] : '';
        $tel_mov_2 = isset($_POST['tel_mov_2']) ? $_POST['tel_mov_2'] : '';
        $ext = isset($_POST['ext']) ? $_POST['ext'] : '';
        $cargo = isset($_POST['cargo']) ? $_POST['cargo'] : '';

        $cadenaSql = "insert into empresa_contacto " .
            "(id, id_empresa, nombre, apellido, correo1, correo2, telef_local1, telef_local2, telef_movil1, telef_movil2, ext, cargo) " .
            "values " .
            "('" . $indice . "', " .
            " '" . $id_empresa . "', " .
            " '" . $nombre . "', " .
            " '" . $apellido . "', " .
            " '" . $correo_1 . "', " .
            " '" . $correo_2 . "', " .
            " '" . $telefono_local_1 . "', " .
            " '" . $telefono_local_2 . "', " .
            " '" . $tel_mov_1 . "', " .
            " '" . $tel_mov_2 . "', " .
            " '" . $ext . "', " .
            " '" . $cargo . "' )";

        if ($classconec->envia_registroweb($cadenaSql) == true) {
            $ejecucion['proceso'] = true;
            $ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success faa-pulse animated faa-fast'></i> Agregado el contacto a la empresa";
        } else {
            $ejecucion['proceso'] = false;
            $ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger faa-pulse animated faa-fast'></i> Ocurrió un error agregando el contacto";
        }
    } else {
        $ejecucion['proceso'] = false;
        $ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger faa-pulse animated faa-fast'></i> Alguno de los campos se encuentra vacío";
    }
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
										<strong>Buscar Contactos Externos</strong>
									</h3>
								</div>
								<div class="col-md-5 col-md-offset-4">
									<h4>
										<?php
											if (
												(isset($_POST['modificarEmpresa']) && $_POST['modificarEmpresa'] === "modificar") ||
												(isset($_POST['contactoAgregar']) && $_POST['contactoAgregar'] === "agregar") ||
												(isset($_POST['modificarContacto']) && $_POST['modificarContacto'] === "modificar")
											) {
												if (isset($ejecucion['proceso']) && $ejecucion['proceso'] === true) {
													echo $ejecucion['mensaje'];
												} else {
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
									<form class='form-horizontal' method='POST' id="busquedaForm">
											<div class="col-md-1">
											    <label name="buscarEmpresa" class='control-label'>Empresas</label>
											</div>
										    <div class='col-md-4'>
											    <div name="buscarEmpresa">
												    <select id="empresaId" name="empresaId" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="580">
														<option value="">SELECCIONE</option>
														<?php								
															while ($combo2=pg_fetch_array($recursoEmpresa))
															{
																print '<option value="'.$combo2['0'].'" data-subtext="Tel='.$combo2['telefono1'].'... Rif='.$combo2['rif'].'">'.strtoupper($combo2['empresa']).'</option>';
															}
														?>
													</select> 					
											    </div>
										    </div>

											<div class="col-md-1 col-md-offset-2">
											    <label name="buscarContacto" class='control-label'>Contactos</label>
											</div>
										    <div class='col-md-3'>
											    <div name="buscarContacto">
												    <select id="contactoId" name="contactoId" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="390">
														<option value="">SELECCIONE</option>
														<?php								
															while ($combo2=pg_fetch_array($recursoContacto))
															{
																print '<option value="'.$combo2['0'].'" data-subtext="Tel='.$combo2[6].'... Cargo='.$combo2[11].'">'.strtoupper($combo2[2]).'</option>';
															}
														?>
													</select> 					
											    </div>
										    </div>
											<input type="hidden" id="botonContacto" name="botonContacto" value="">
									</form>
								</div>
							</div>	
							<br>
					<?php 
						if (isset($_POST['botonContacto']) && $_POST['botonContacto'] === "empresaMostrar") {
							if (!empty($_POST['empresaId'])) {
								$empresaId = $_POST['empresaId'];
								$cadenaSql = "select * from empresa where id = '" . $empresaId . "'";
								$recurso = $classconec->consulta_lista($cadenaSql);
								$datos = pg_fetch_array($recurso);
						
								for ($i = 0; $i < count($datos); $i++) { 
									if (empty($datos[$i])) {
										$datos[$i] = "No posee";  // corregido de '==' a '='
									}
								}
						
								$cadenaSql = "select * from empresa_contacto where id_empresa = " . $empresaId;
								$recurso = $classconec->consulta_lista($cadenaSql);
					?>
							<div class="row" >
								<div class="col-md-7">
										<div class="panel panel-sp">
											<div class="panel-heading"><i class="fa fa-industry fa-lg faa-pulse animated"></i> Datos de la Empresa</div>
											<div class="panel-body">
												<form class="form-horizontal" method="POST">
														<!--col-md-3 para dar celdas de izquierda a derecha-->
														<!--col-md-offset-6 para dar celdas de derecha a isquierda-->
													<fieldset id="fieldEmpresa" disabled>
														<input type="hidden" name="id" id="id" <?php echo "value='".$datos[0]."'";?>>
														<div class="form-group">
															<label class="col-md-3 control-label">Nombre</label>
															<div class="col-md-9">
																<input type="text" class="form-control" name="nombre" id="nombre" <?php echo "value='".strtoupper($datos[1])."'";?>>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 control-label">Rif</label>
															<div class="col-md-3">
																<input type="text" class="form-control" name="rifNuevo" id="rifNuevo" <?php echo "value='".$datos[2]."'";?>>
															</div>

															<label class="col-md-2 control-label">Telefono 1</label>
															<div class="col-md-4">
																<input type="text" class="form-control" name="telefono_1" id="telefono_1" <?php if(!empty($datos[4]) ){ echo "value='".$datos[4]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 control-label">Telefono 2</label>
															<div class="col-md-3">
																<input type="text" class="form-control" name="telefono_2" id="telefono_2" <?php if(!empty($datos[5]) ){ echo "value='".$datos[5]."'";}else{echo "value='No Posee'";}?>>
															</div>

															<label class="col-md-2 control-label">Telefono 3</label>
															<div class="col-md-4">
																<input type="text" class="form-control" name="telefono_3" id="telefono_3" <?php if(!empty($datos[6]) ){ echo "value='".$datos[6]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>

														<div class="form-group">
														<label class="col-md-3 control-label">Direccion</label>
															<div class="col-md-9">
																<textarea 
																	class="form-control" 
																	rows="2" 
																	name="direccion" 
																	id="direccion"><?php 
																		echo (isset($datos[3]) && !empty($datos[3])) ? htmlspecialchars($datos[3]) : "No Posee"; 
																	?></textarea>
															</div>
														</div>


														<div class="form-group">
															<label class="col-md-3 control-label">Fax</label>
															<div class="col-md-3">
																<input type="text" class="form-control" name="fax" id="fax" <?php if(!empty($datos[7]) ){ echo "value='".$datos[7]."'";}else{echo "value='No Posee'";}?>>
															</div>

															<label class="col-md-2 control-label">Correo</label>
															<div class="col-md-4">
																<input type="email" class="form-control" name="correo" id="correo" <?php if(!empty($datos[8]) ){ echo "value='".$datos[8]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 col-md-offset-1 control-label">Pagina Web</label>
															<div class="col-md-3">
																<input type="text" class="form-control" name="pag_web" id="pag_web" <?php if(!empty($datos[9]) ){ echo "value='".$datos[9]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>
													</fieldset>
														<div class="form-group">
															<div class="col-md-2 col-md-offset-5">
																<button type="submit" class="btn btn-other" id="modificarEmpresa" name="modificarEmpresa" value="modificar"><i class="fa fa-floppy-o fa-lg faa-ring animated"></i> Guardar</button>
															</div>

															<div class="col-md-2">
																<button type="button" class="btn btn-other" id="desactivarFieldEmpresa" name="desactivarFieldEmpresa"><i class="fa fa-wrench fa-lg faa-wrench animated"></i> Modificar</button>
															</div>

															<div class="col-md-2">
																<button type="submit" class="btn btn-other" id="agregarContacto" name="agregarContacto" value="agregar"><i class="fa fa-odnoklassniki fa-lg faa-tada animated"></i>Agregar Contact</button>
																<input type="hidden" name="empresaId" id="empresaId" <?php echo "value='".$datos[0]."'";?>>
															</div>
														</div>
												</form>
											</div>
										</div>
								</div>
								<div class="col-md-5">
										<div class="panel panel-sp">
											<div class="panel-heading">
												<i class="fa fa-group fa-lg faa-pulse animated"></i> Contactos de la empresa
											</div>
											<div class="panel-body">
										<?php
											$filas=pg_num_rows($recurso);
											if($filas > 0){
											echo "<table name='tabla_documentos' class='table table-bordered'>".
												     "<thead>".
														 "<tr>".
															 "<th>Nombre</th>".
															 "<th>Apellido</th>".
															 "<th>Cargo</th>".
															 "<th>Telefono Mov</th>".
														 "</tr>".
													 "</thead>".
													 "<tbody>";
		   										while($data=pg_fetch_array($recurso)){
													   echo "<tr>".
													          "<td>".$data[2]."</td>".
													          "<td>".$data[3]."</td>".
													          "<td>".$data[11]."</td>".
													          "<td>".$data[8]."</td>".
													        "</tr>";
												}
												   echo "</tbody>".
												    "</table>";
											}else{
											echo "<div class='jumbotron alert-danger'>".
													 "<div class='text-center'>".
													     "<i class='fa fa-times fa-5x faa-pulse animated faa-fast'></i>".
													     "<h4>Sin Contactos Añadidos</h4>".
												     "</div>".
											     "</div>";
											}
										?>
											</div>
										</div>
								</div>
					<?php
							}else{
								echo "<div class='row'>".
										"<div class='col-md-2'>".
										"</div>".
										"<div class='col-md-8'>".
											"<div class='jumbotron alert-danger'>".
												"<h2>".
													"Debe Seleccionar una Empresa o Contacto".
												"</h2>".
											"</div>".
										"</div>".
										"<div class='col-md-2'>".
										"</div>";
							}
					?>
					<?php
						}elseif($_POST['botonContacto'] == "contactoMostrar"){
							if(!empty($_POST['contactoId'])){
								$cadenaSql ="select * from empresa_contacto where id ='".$_POST['contactoId']."'";
								$recurso=$classconec->consulta_lista($cadenaSql);
								$datos=pg_fetch_array($recurso);
								for ($i=0; $i<count($datos); $i++) { 
									if(empty($datos[$i])){
										$datos[$i] == "No posee";
									}
								}							
					?>
							<div class="row" >
								<div class="col-md-7">
										<div class="panel panel-sp">
											<div class="panel-heading"><i class="fa fa-male fa-lg faa-pulse animated"></i> Datos del Contacto</div>
											<div class="panel-body">
												<form class="form-horizontal" method="POST">
														<!--col-md-3 para dar celdas de izquierda a derecha-->
														<!--col-md-offset-6 para dar celdas de derecha a isquierda-->
													<fieldset id="fieldContacto" disabled>
														<div class="form-group">
															<label class="col-md-2 control-label">Nombre</label>
															<div class="col-md-4">
																<input type="hidden" class="form-control" id="idContacto" name="idContacto" <?php echo "value='".$datos[0]."'";?>>
																<input type="text" class="form-control" id="nombre" name="nombre" <?php echo "value='".strtoupper($datos[2])."'";?>>
															</div>

															<label class="col-md-2 control-label">Apellido</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="apellido" name="apellido" <?php echo "value='".strtoupper($datos[3])."'";?>>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 control-label"></label>
															<div class="col-md-4">
															</div>

															<label class="col-md-2 control-label">Cargo</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="cargo" name="cargo" <?php if(!empty($datos[11]) ){ echo "value='".strtoupper($datos[11])."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 control-label">Correo 1</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="correo_1" name="correo_1" <?php if(!empty($datos[4]) ){ echo "value='".strtolower($datos[4])."'";}else{echo "value='No Posee'";}?>>
															</div>

															<label class="col-md-2 control-label">Correo 2</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="correo_2" name="correo_2" <?php if(!empty($datos[5]) ){ echo "value='".strtolower($datos[5])."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>


														<div class="form-group">
															<label class="col-md-2 control-label">Telefono local 1</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="telefono_loc_1" name="telefono_loc_1" <?php if(!empty($datos[6]) ){ echo "value='".$datos[6]."'";}else{echo "value='No Posee'";}?>>
															</div>

															<label class="col-md-2 control-label">Telefono Local 2</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="telefono_loc_2" name="telefono_loc_2" <?php if(!empty($datos[7]) ){ echo "value='".$datos[7]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 control-label">Telefono Movil</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="telefono_mov_1" name="telefono_mov_1" <?php if(!empty($datos[8]) ){ echo "value='".$datos[8]."'";}else{echo "value='No Posee'";}?>>
															</div>

															<label class="col-md-2 control-label">Telefono Movil 2</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="telefono_mov_2" name="telefono_mov_2" <?php if(!empty($datos[9]) ){ echo "value='".$datos[9]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>
														<div class="form-group">
															<label class="col-md-2 col-md-offset-6 control-label">Ext</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="ext" name="ext" <?php if(!empty($datos[10]) ){ echo "value='".$datos[10]."'";}else{echo "value='No Posee'";}?>>
															</div>
														</div>
													</fieldset>
														<div class="form-group">
															<div class="col-md-3 col-md-offset-6">
																<button type="submit" class="btn btn-other" id="modificarContacto" name="modificarContacto" value="modificar"><i class="fa fa-floppy-o fa-lg faa-ring animated faa-slow"></i> Guardar</button>
															</div>

															<div class="col-md-3">
																<button type="button" class="btn btn-other" id="desactivarFieldContacto" name="desactivarFieldContacto"><i class="fa fa-wrench fa-lg faa-wrench animated"></i> Modificar</button>
															</div>
														</div>
												</form>
											</div>
										</div>
								<div class="col-md-5">
								</div>					
					<?php
							}else{
								echo "<div class='row'>".
										"<div class='col-md-2'>".
										"</div>".
										"<div class='col-md-8'>".
											"<div class='jumbotron alert-danger'>".
												"<h2>".
													"Debe Seleccionar un Contacto".
												"</h2>".
											"</div>".
										"</div>".
										"<div class='col-md-2'>".
										"</div>";
							}
					?>
					<?php
						}elseif($_POST['agregarContacto'] == "agregar"){
							if(!empty($_POST['empresaId'])){
					?>
							<div class="row" >
								<div class="col-md-7">
										<div class="panel panel-sp">
											<div class="panel-heading"><i class="fa fa-street-view fa-lg faa-pulse animated"></i> Datos del Contacto</div>
											<div class="panel-body">
												<form class="form-horizontal" method="POST">
														<!--col-md-3 para dar celdas de izquierda a derecha-->
														<!--col-md-offset-6 para dar celdas de derecha a isquierda-->
														<div class="form-group">
															<input type="hidden" name="id_empresa" id="id_empresa" <?php echo "value='".$_POST['empresaId']."'";?>>
															<label class="col-md-2 control-label">Nombre</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="nombre" name="nombre">
															</div>

															<label class="col-md-2 control-label">Apellido</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="apellido" name="apellido">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 col-md-offset-6 control-label">Cargo</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="cargo" name="cargo">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 control-label">Correo 1</label>
															<div class="col-md-4">
																<input type="email" class="form-control" id="correo_1" name="correo_1">
															</div>

															<label class="col-md-2 control-label">Correo 2</label>
															<div class="col-md-4">
																<input type="email" class="form-control" id="correo_2" name="correo_2">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 control-label">Telefono local 1</label>
															<div class="col-md-4">
																<input type="number" class="form-control" id="telefono_local_1" name="telefono_local_1">
															</div>

															<label class="col-md-2 control-label">Telefono Local 2</label>
															<div class="col-md-4">
																<input type="number" class="form-control" id="telefono_local_2" name="telefono_local_2">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 control-label">Telefono Movil</label>
															<div class="col-md-4">
																<input type="number" class="form-control" id="tel_mov_1" name="tel_mov_1">
															</div>

															<label class="col-md-2 control-label">Telefono Movil 2</label>
															<div class="col-md-4">
																<input type="number" class="form-control" id="tel_mov_2" name="tel_mov_2">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-2 col-md-offset-6 control-label">Ext</label>
															<div class="col-md-4">
																<input type="text" class="form-control" id="ext" name="ext">
															</div>
														</div>
														<div class="form-group">
															<div class="col-md-3 col-md-offset-9">
																<button class="btn btn-other" id="contactoAgregar" name="contactoAgregar" value="agregar" type="submit"><i class="fa fa-plus-circle fa-lg faa-pulse animated faa-slow"></i> Agregar</button>
															</div>
														</div>
												</form>
											</div>
										</div>
								<div class="col-md-5">
								</div>					
					<?php
							}else{
								echo "<div class='row'>".
										"<div class='col-md-2'>".
										"</div>".
										"<div class='col-md-8'>".
											"<div class='jumbotron alert-danger'>".
												"<h2>".
													"Debe Seleccionar un Contacto o Empresa".
												"</h2>".
											"</div>".
										"</div>".
										"<div class='col-md-2'>".
										"</div>";
							}
					?>
					<?php 
						}
					?>
								</div>
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>




	
<?php
  //footer
  include_once('../footer/footer.php');
?>




