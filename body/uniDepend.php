<?php
	include_once('../header/header.php');
	if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
	}
	include_once("../lib/validacionEntrada.php"); 

    $Conexion = New conexion();

	$consultaSql="select id,nombre,telef from unidad order by nombre";
	$recursoListaUniDepend=$Conexion->consulta_lista($consultaSql);

	$cadenaSql="select cedula,nombre,apellido, idunidad from usuario where estatus = 'A' order by nombre,apellido";
	$resource=$Conexion->consulta_lista($cadenaSql);											

	$zona = array(
		1 => 'ALTOS MIRANDINOS',
		2 => 'METROPOLITANA',
		3 => 'PLAZA ZAMORA',
		4 => 'VALLES DEL TUY',
		5 => 'BARLOVENTO I',
		6 => 'BARLOVENTO II',
		7 => 'BARLOVENTO III',
		8 => 'UNIDAD BPC DEL ESTADO'
		);

	if(!empty($_POST['cedulaNuevoJefe'])){
		$cadenaSql="update usuario set jef_enc = 'N' where idunidad = '".$_POST['idUnidad']."'";
		$Conexion->envia_registroweb($cadenaSql);	

		$cadenaSql="update usuario set jef_enc = 'S' where cedula = '".$_POST['cedulaNuevoJefe']."'";
		$Conexion->envia_registroweb($cadenaSql);	

		$ejecucion['proceso'] = TRUE;
		$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Asignacion de Jefe Cambiado con exito";
	}

	if(isset($_POST['accionA'])){
		if($_POST['accionA'] == "asignarFuncionario"){
			$cadenaSql="update usuario set ".
					   "idunidad='".$_POST['idUnidad']."', ".
					   "jef_enc = 'N'".
					   "where ".
					   "cedula='".$_POST['funcionario']."'";

			if ($Conexion->envia_registroweb($cadenaSql) == true){
				$ejecucion['proceso'] = TRUE;
				$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Asignado Con Exito a la Unidad/Depend";
			}else{	
				$ejecucion['proceso'] = FALSE;
				$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de asignar, datos incorrectos";
			}
		}
	}

	if(isset($_POST['cedulaFuncionario'])){
		$cadenaSql="update usuario set ".
				   "idunidad= null ".
				   "where ".
				   "cedula='".$_POST['cedulaFuncionario']."'";

		if ($Conexion->envia_registroweb($cadenaSql) == true){
			$ejecucion['proceso'] = TRUE;
			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Desasignacion Con Exito de la Unidad/Depend";
		}else{	
			$ejecucion['proceso'] = FALSE;
			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de desasignar, datos incorrectos";
		}
	}

	if(isset($_POST['accion'])){
		if($_POST['accion'] == "agregarUnidadDependencia"){
			if( (comprobarValoresPOST($_POST) == TRUE) or ((empty($_POST["idUnidad"])) and (comprobarValoresPOST($_POST) == FALSE)) ){
				$cadenaSql="select MAX(id) + 1 as conteo from unidad";
				$conteo=$Conexion->consulta_lista($cadenaSql);
				$resultado=pg_fetch_array($conteo);
				$indice= $resultado["conteo"];

				$cadenaSql="insert into unidad ("
											  ."id, "
											  ."nombre, "
											  ."iniciales, "
											  ."idzona, "
											  ."dependencia, "
											  ."telef "
											  .")values(".
											  "'".$indice."', "
											 ."'".strtoupper($_POST['nombre'])."', "
											 ."'".strtoupper($_POST['iniciales'])."', "
											 ."'".$_POST['zona']."', "
											 ."'".$_POST['dependencia']."', "
											 ."'".$_POST['telefono']."' "
											 .")";
				if ($Conexion->envia_registroweb($cadenaSql) == true){
					$ejecucion['proceso'] = TRUE;
					$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Agregado Con Exito la Unidad/Depend";
				}else{	
					$ejecucion['proceso'] = FALSE;
					$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de insertar, datos incorrectos";
				}
			}else{
				$ejecucion['proceso'] = FALSE;
				$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Algunos valores se encuentran vacios";
			}
		}
	}

	if(isset($_POST['accion'])){
		if($_POST['accion'] == "modificarUnidadDependencia"){
			if(comprobarValoresPOST($_POST) == TRUE){
				$cadenaSql="update unidad set ".
									"nombre='".strtoupper($_POST['nombre'])."', ".
									"iniciales='".strtoupper($_POST['iniciales'])."', ".
									"idzona='".$_POST['zona']."', ".
									"dependencia='".$_POST['dependencia']."', ".
									"telef='".$_POST['telefono']."' ".
									"where id='".$_POST['idUnidad']."' ";

				if ($Conexion->envia_registroweb($cadenaSql) == true){
					$ejecucion['proceso'] = TRUE;
					$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Modificado Con Exito la Unidad/Depend";
				}else{	
					$ejecucion['proceso'] = FALSE;
					$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de actualizar, datos incorrectos";
				}
			}else{
				$ejecucion['proceso'] = FALSE;
				$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Algunos valores se encuentran vacios";
			}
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
								<strong>Unidades/Dependendencias</strong>
							</h3>
							<br>
						</div>
						<div class="col-md-5 col-md-offset-4">
							<h4>
								<div class="mensaje">
									<?php
										if(isset($_POST['accion'])){
											if( (!empty($_POST['cedulaNuevoJefe'])) or ($_POST['accion'] == "agregarUnidadDependencia") or ($_POST['accion'] == "modificarUnidadDependencia") or ($_POST['accionA'] == "asignarFuncionario") or (isset($_POST['cedulaFuncionario'])) ){
												if($ejecucion['proceso'] == true){
													echo $ejecucion['mensaje'];
												}else{
													echo $ejecucion['mensaje'];
												}
											}
										}
									?>
								</div>
							</h4>
						</div>
					</div>
					<div class="row">
						<div class="col-md-1">							
							<strong>Listado: </strong>
						</div>

						<div class="col-md-5">						
							<form method="POST" id="listarUnidadesDependencias">
							    <select id="listaUniDepend" name="listaUniDepend" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="594">
									<option value="">SELECCIONE</option>
									<?php								
										while ($lista=pg_fetch_array($recursoListaUniDepend))
										{
											print '<option value="'.$lista[0].'">'.$lista[1].'</option>';
										}
									?>
								</select> 			
							</form>
						</div>
						<div class="col-md-2 col-md-offset-3">						
						</div>
					</div>
							<form method="POST" id="cancel">
								<input type='hidden' id='listaUniDepend' name="listaUniDepend" value=<?php if(isset($_POST['listaUniDepend'])){ echo "'".$_POST['listaUniDepend']."'"; }?>
							</form>
				<?php
					if (!empty($_POST['listaUniDepend']) ) {
						$queryConsultaCargo="select a.id,a.nombre,a.iniciales,a.dependencia,a.telef,b.nombre from unidad a, zona b where a.id = '".$_POST['listaUniDepend']."' and b.id = a.idzona order by a.nombre";
						$classlista=$Conexion->consulta_lista($queryConsultaCargo);
						$row = pg_fetch_array($classlista); 

						$queryFuncionario="SELECT a.cedula, a.nombre, a.apellido,a.jef_enc FROM usuario a where a.idunidad='".$row[0]."' and estatus = 'A' ORDER BY a.nombre ";
						$Resultadofun=$Conexion->consulta_lista($queryFuncionario);
				   echo "<div class='row'>".
						"<br>".
							"<div class='col-md-7'>".						
                                "<div class='panel panel-sp'>".
			                     	"<div class='panel-heading'>".
			                        	"<h3 class='panel-title'>".
				                        	"<i class='fa fa-industry fa-lg faa-pulse animated'></i> Informacion".
			                        	"</h3>".
				                    "</div>".

					                "<div class='panel-body'>".
											"<div class='form-horizontal' id='formulario'>".
												"<fieldset id='formularioUniDep' disabled>".
													"<form method='POST' id='formUniDep'>".
														"<input type='hidden' class='form-control' name='idUnidad' id='idUnidad' value='".$row[0]."'>".
														"<input type='hidden' class='form-control' name='accion' id='accion' value=''>".
														"<div class='form-group'>".
															"<label class='col-md-2 control-label'>Nombre</label>".
															"<div class='col-md-10'>".
																"<input type='text' class='form-control' name='nombre' id='nombre' value='".$row[1]."'>".
															"</div>".
														"</div>".

														"<div class='form-group'>".
															"<label class='col-md-2 control-label'>Iniciales</label>".
															"<div class='col-md-4'>".
																"<input type='text' class='form-control' name='iniciales' id='iniciales' value='".$row[2]."'>".
															"</div>".

															"<label class='col-md-2 control-label'>Telefono </label>".
															"<div class='col-md-4'>".
																"<input type='text' class='form-control' name='telefono' id='telefono' value='".$row[4]."'>".
															"</div>".
														"</div>".

														"<div class='form-group'>".
															"<label class='col-md-2 control-label'>Dependencia</label>".
															"<div class='col-md-4'>".
															    "<select id='dependencia' name='dependencia' class='selectpicker' data-width='184'>".
																	"<option value='0'>SELECCIONE</option>".
																	"<option value='BIBLIOTECA' "; if($row[3] == "BIBLIOTECA"){ echo " selected";} echo ">Biblioteca</option>".
																	"<option value='UNIDAD ADMINISTRATIVA' "; if($row[3] == "UNIDAD ADMINISTRATIVA"){ echo" selected"; } echo ">Unidad Administrativa</option>".
														   	    "</select>".
															"</div>".
															"<label class='col-md-2 control-label'>Zona</label>".
															"<div class='col-md-4'>".
															    "<select id='zona' name='zona' class='selectpicker' data-width='184'>".
																	"<option value='0'>SELECCIONE</option>";
																for ($i=1; $i <count($zona); $i++) { 
																	if($row[5] == $zona[$i]){
																	   echo "<option value='".$i."' selected>".$zona[$i]."</option>";
																	}else{
																	   echo "<option value='".$i."'>".$zona[$i]."</option>";
																	}
																}
														   echo "</select>".
													   	    "</div>".
														"</div>".												
													"</form>".
												"</fieldset>".

										        "<div class='form-group'>".
													"<div class='col-md-2'>".
														"<button type='submit' class='btn btn-other hidden' id='cancelar' name='cancelar'><i class='fa fa-times fa-lg faa-tada animated'></i> Cancelar</button>". 
													"</div>".

													"<div class='col-md-2'>".
														"<button type='submit' class='btn btn-other hidden' id='modificarUniDepend' name='modificarUniDepend'><i class='fa fa-floppy-o fa-lg faa-ring animated'></i> Guardar</button>".
													"</div>".

													"<div class='col-md-2'>".
														"<button type='submit' class='btn btn-other hidden' id='agregarUniDepend' name='agregarUniDepend' value='agregar'><i class='fa fa-plus-circle fa-lg faa-tada animated'></i> Agregar</button>". 
													"</div>".

													"<div class='col-md-2'>".
														"<button type='submit' class='btn btn-other' id='disabledInputs' name='disabledInputs' value='agregar'><i class='fa fa-wrench fa-lg faa-tada animated'></i> Modificar</button>". 
													"</div>".

													"<div class='col-md-2'>".
														"<button type='submit' class='btn btn-other' id='agregarUniDepe' name='agregarUniDepe'><i class='fa fa-plus fa-lg faa-tada animated'></i> Agregar Unidad/Depen...</button>".
													"</div>".
												"</div>".
											"</div>".
									"</div>".
								"</div>".
							"</div>".
					        "<div class='col-md-5'>";						
						$rownum=pg_fetch_row($Resultadofun);
						if ($rownum > 0) { 
						$queryFuncionarios=$Conexion->consulta_lista($queryFuncionario);
                           echo "<div class='panel panel-sp' id='panelFuncionarios'>".
			                     	"<div class='panel-heading'>".
			                        	"<h3 class='panel-title'>".
				                        	"<i class='fa fa-group fa-lg faa-pulse animated'></i> Lista de Funcionarios".
			                        	"</h3>".
				                    "</div>".
					                "<div class='panel-body'>".
											     "<table name='tabla_documentos' class='table table-bordered compact'>".
												     "<thead>".
														 "<tr>".
															 "<th>Cedula</th>".
															 "<th>Nombre</th>".
															 "<th>Apellido</th>".
															 "<th>Jefe</th>".
															 "<th>Eliminar</th>".
														 "</tr>".
													 "</thead>".
													 "<tbody>";
					    while($MostrarFila=pg_fetch_array($queryFuncionarios)){
													   echo "<tr"; if($MostrarFila['3'] == "S"){ echo " data-toggle='tooltip' data-placement='bottom' title='ACTUAL JEFE/ENCARGADO'"; }else{ echo " data-toggle='tooltip' data-placement='bottom' title='CLICK EN EL ICONO (X) PARA ACTIVAR COMO JEFE'";} echo">".
													          "<td class='cedula'>".$MostrarFila['0']."</td>".
													          "<td>".$MostrarFila['1']."</td>".
													          "<td>".$MostrarFila['2']."</td>";
													          if($MostrarFila['3'] == "S"){

													     	echo "<td><i class='fa fa-check-circle fa-lg text-success'></i></td>";

													     	  }else{

													     	echo "<td><i class='fa fa-times-circle fa-lg text-danger activarJefe'></i></td>";

													     	  }
													     	echo "<td><i class='fa fa-user-times fa-lg text-danger borrarFuncionario'></td>";

													    "</tr>";
						}
												   echo "</tbody>".
												    "</table>".
												    "<br>".
													"<form method='POST'>".
														"<input type='hidden' class='form-control' name='idUnidad' id='idUnidad' value='".$row[0]."'>".
								 						"<input type='hidden' name='listaUniDepend' id='listaUniDepend' value='".$row[0]."'>".
														"<div class='col-md-9'>";										
															  echo "<select id='funcionario' name='funcionario' class='selectpicker' data-live-search='true' data-size='4' data-width='297' data-show-subtext='true' data-dropup-auto='false'>".
																		"<option value=''>Seleccione para asignar un funcionario</option>";
																		while ($funcionarios=pg_fetch_array($resource))
																		{						  
																			if($funcionarios[3] == NULL){
																				print '<option value="'.$funcionarios['0'].'" data-subtext="'.$funcionarios['0'].'">'.$funcionarios['1'].' '.$funcionarios['2'].'</option>';
																			}
																		}
									  						  echo "</select>".
									  					"</div>".
														"<div class='col-md-1'>".
															"<button type='submit' class='btn btn-other hide' id='accionA' name='accionA' value='asignarFuncionario'><i class='fa fa-plus-circle fa-lg faa-tada animated'></i> Asignar</button>".
														"</div>".							  					
														"<div class='col-md-2'>".
														"</div>".							  					
													"</form>".
							       "</div>".
								"</div>";
							echo "<form method='POST' id='formEstatus'>".
								 	"<input type='hidden' name='idUnidad' id='idUnidad' value='".$row[0]."'>".
								 	"<input type='hidden' name='cedulaNuevoJefe' id='cedulaNuevoJefe' value=''>".
								 	"<input type='hidden' name='listaUniDepend' id='listaUniDepend' value='".$row[0]."'>".
								 "</form>";

							echo "<form method='POST' id='formDesAsignar'>".
								 	"<input type='hidden' name='cedulaFuncionario' id='cedulaFuncionario' value=''>".
								 	"<input type='hidden' name='listaUniDepend' id='listaUniDepend' value='".$row[0]."'>".
								 "</form>";
						}else{
                           echo "<div class='panel panel-sp'>".
			                     	"<div class='panel-heading'>".
			                        	"<h3 class='panel-title'>".
				                        	"<i class='fa fa-user-times fa-lg faa-flash animated'></i> Informacion".
			                        	"</h3>".
				                    "</div>".
					                "<div class='panel-body'>".
										"<form method='POST'>".
											"<div class='row'>".
												"<div class='col-md-3'>".
									                "<i class='fa fa-user-plus fa-5x pull-left'></i>".
												"</div>".							  					

												"<input type='hidden' class='form-control' name='idUnidad' id='idUnidad' value='".$row[0]."'>".
								 				"<input type='hidden' name='listaUniDepend' id='listaUniDepend' value='".$row[0]."'>".
												"<div class='col-md-9'>".									
													  "<label>Asignar Primeros Funcionarios</label>";
													  echo "<select id='funcionario' name='funcionario' class='selectpicker' data-live-search='true' data-size='4' data-width='297' data-show-subtext='true' data-dropup-auto='false'>".
																"<option value=''>Seleccione</option>";
																while ($funcionarios=pg_fetch_array($resource))
																{						  
																	if($funcionarios[3] == NULL){
																		print '<option value="'.$funcionarios['0'].'" data-subtext="'.$funcionarios['0'].'">'.$funcionarios['1'].' '.$funcionarios['2'].'</option>';
																	}
																}
							  						  echo "</select>".
							  					"</div>".
											"</div>".							  					

											"<div class='row'>".
												"<div class='col-md-12'>".
													"<button type='submit' class='btn btn-other hide btn-block' id='accionA' name='accionA' value='asignarFuncionario'><i class='fa fa-plus-circle fa-lg faa-tada animated'></i> Asignar</button>".
							  					"</div>".
											"</div>".							  					
										"</form>".

					                "</div>".
					            "</div>";
						}
							"</div>";
				   echo "</div>";
					}
				?>
				</div>
			</div>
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