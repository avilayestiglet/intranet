<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Documentos");
	}
	include_once("../modelo/lib/convertfecha.php"); 
	include_once("../lib/validacionEntrada.php"); 
	$classconec= new conexion();




	if(comprobarValoresPOST($_POST)){			
		if(isset($_POST["boton"])){
			if($_POST["boton"] == "guardar"){
				$docnom=strtolower(str_replace(' ', '', $_POST['elemento5']));
				if ($docnom='puntodecuenta'){
					 $docnom=strtolower(str_replace(' ', '', $_POST['elemento5']))."/".strtolower(str_replace(' ', '', $_POST['elemento3'])); }
				$uploaddir = "../doc/". $docnom ."/";
				$uploadfilename = strtolower(str_replace(" ", "_",basename($_FILES['archivo']['name'])));
				$uploadfile = $uploaddir.$uploadfilename;
				$error = $_FILES['archivo']['error'];
				$subido = false;
				if(isset($_POST['boton']) && $error==UPLOAD_ERR_OK) {
					if($_FILES['archivo']['size'] > 46214400) {
						$mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>El archivo debe tener un tamano inferior a 10Kb.</strong>";
						$exito = FALSE;
					} elseif(preg_match("/[^0-9a-zA-Z_.-]/",$uploadfilename)) {
						$mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>El nombre del archivo contiene caracteres no válidos</strong>";
						$exito = FALSE;
					} else {
						$subido = copy($_FILES['archivo']['tmp_name'], $uploadfile); 
						$fecha_actual=date("Y-m-d");
						$hora_actual=date("H:i:s");
						$queryconteo="select max(id) from archivos";
						$classconteo=$classconec->consulta_lista($queryconteo);
						$conteo2=pg_fetch_array($classconteo);
						if ($conteo2[0] == null){
							$indice2=0;
							$indice= $indice2+1;
						} else{
							$indice= $conteo2[0]+1;
						} 
							$estatus='A';
							$queryregistro="insert into archivos (id,nombre,archivo,asunto,tipo,unidad,fec_reg,hora,estatus,documento,ano) values('".$indice."','".strtoupper($_POST['elemento1'])."','".$uploadfilename."','".strtoupper($_POST['elemento2'])."','".$_POST['elemento3']."','".$_POST['elemento4']."','".$fecha_actual."','".$hora_actual."','".$estatus."','".$_POST['elemento5']."','".$_POST['elemento6']."')";
							$b=$classconec->envia_registroweb($queryregistro);
					}
				} 
				if($subido) {
					//echo "El archivo subio con exito";
					$mensaje = "<strong><span class='glyphicon glyphicon-ok'></span> Archivo Subido Con exito</strong>";
					$exito = TRUE;
				} else {
					//echo "Se ha producido un error: ".$error;
					$mensaje = "<strong><span class='glyphicon glyphicon-remove'></span>SUBIENDO ARCHIVO: Problemas Cargando</strong>";
					$exito = FALSE;
				} 
			}
		}
	}else{
		$mensaje = "<strong><span class='glyphicon glyphicon-remove'></span> SUBIENDO ARCHIVO: Datos Incompletos</strong>";
		$exito = FALSE;
	}
?>

<script language=javascript>
	function  VentanaSecundaria (URL){
		window.open(URL,"ventana1","width=800,height=600,top=70,left=150,scrollbars=yes,titlebar=no,menubar=no,toolbar=no,directories=yes,location=yes,status=no,resizable=no")
	}
</script> 

<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <div class="panel panel-default">
              <div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<div class="tabbable" id="myTabs">
							<ul class="nav nav-tabs">	
								<li class="active">
									<a href="#comunicados" data-toggle="tab"><strong>Comunicados</strong></a>
								</li>
								<li>
									<a href="#formulariosInst" data-toggle="tab"><strong>Formularios Institucionales</strong></a>
								</li>

								<li>
									<a href="#documentosNorm" data-toggle="tab"><strong>Documentos Normativos</strong></a>
								</li>

								<li>
									<a href="#archivosVarios" data-toggle="tab"><strong>Archivo Varios</strong></a>
								</li>

						      <?php if ($_SESSION['nivel'] == 1){?>
								<li>
									<a href="#administrador" data-toggle="tab"><strong>Administrador</strong></a>
								</li>
								<li <?php if(isset($_POST['boton'])){ if($_POST['boton'] == "guardar"){ if($exito == TRUE){echo "class='active-success'"; }else{ echo "class='active-danger'"; }} }?>>
									<a><?php if(isset($_POST['boton'])) { if($_POST["boton"] == "guardar"){ echo $mensaje; } }?></strong></a>
								</li>
							  <?php }?>
							</ul>
							<div class="tab-content">
<?php/**
COMUNICADOS
**/?>
									<div class="tab-pane active" id="comunicados">
										<br>
									    <div class="row clearfix">
									        <div class="col-md-12 column">
												<div class="jumbotron well alert-danger">
													<div class="container">
														<h2><i class="fa fa-info fa-2x text-primary"></i>nformacion</h2>
														<h6><strong>El Instituto Autónomo de Bibliotecas e Información de Miranda (IABIM), a través de la Unidad de Desarrollo Tecnológico pone a disposición de los empleados toda la documentación de caracter informativo generada por la Directiva Institucional.<br><div class="relleno">.</div></strong></h6>
													</div>
												</div>		

					                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="false">
					                              <div class="panel panel-special">
					                                <div class="panel-heading" role="tab" id="headingOne">
					                                  <h5 class="panel-title">
					                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
						                                    Circulares
					                                    </a>
					                                  </h5>
					                                </div>
					                                <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
					                                  <div class="panel-body">
														<table name='tabla_documentos' class='table table-condensed'>
															<thead>
																<tr>
																	<th>ID</th>
																	<th>ASUNTO</th>
																	<th>DEPENDENCIA</th>
																	<th>FECHA</th>
																	<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>
																</tr>
															</thead>
															<tbody>
															  <?php  
																	$Resquerycir=$classconec->consulta_lista("SELECT * FROM archivos where tipo = 'COMUNICADOS' and documento = 'CIRCULARES' ORDER BY fec_reg desc"); 
																	$id =0;
																	while($mosrescir=pg_fetch_array($Resquerycir)){
																		$elemento1=$mosrescir["archivo"];
																		$elemento2='../doc/circulares/'.$elemento1;
																		$id = $id + 1;  
																		echo "<tr>".     
																			"<td>".$id."</td>".
																			"<td>".$mosrescir["asunto"]."</td>".
																			"<td>".$mosrescir["unidad"]."</td>".
																			"<td>".fsalida($mosrescir["fec_reg"])."</td>".
																			"<td><a href=javascript:VentanaSecundaria('".$elemento2."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																		"</tr>"; 
																	}
		  													  ?>
															</tbody>
														</table>
					                                  </div>
					                                </div>
					                              </div>

					                              <div class="panel panel-special">
					                                <div class="panel-heading" role="tab" id="headingTwo">
					                                  <h5 class="panel-title">
					                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
					                                    	Memorandum
					                                    </a>
					                                  </h5>
					                                </div>
					                                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
					                                  <div class="panel-body">
														<table name='tabla_documentos' class='table table-condensed'>
															<thead>
																<tr>
																	<th>ID</th>
																	<th>ASUNTO</th>
																	<th>DEPENDENCIA</th>
																	<th>FECHA</th>
																	<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>
																</tr>
															</thead>
															<tbody>
																<?php  
																	$Resquerycom=$classconec->consulta_lista("SELECT * FROM archivos where tipo = 'COMUNICADOS' and documento = 'MEMORANDUM' ORDER BY fec_reg desc"); 
																	$id=0;
																	while($mosrescom=pg_fetch_array($Resquerycom)){
																		$elemento1=$mosrescom["archivo"];
																		$elemento2='../doc/memorandum/'.$elemento1;
																		$id = $id + 1;  
																		echo "<tr>".
																			    "<td>".$id."</td>".
																			    "<td>".$mosrescom["asunto"]."</td>".
																			    "<td>".$mosrescom["unidad"]."</td>".
																			    "<td>".fsalida($mosrescom["fec_reg"])."</td>".
																			    "<td><a href=javascript:VentanaSecundaria('".$elemento2."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																		    "</tr>";  
																	}
																?>
															</tbody>
														</table>
					                                  </div>
					                                </div>
					                              </div>

					                            <div class="panel panel-special">
					                                <div class="panel-heading" role="tab" id="headingThree">
					                                  <h5 class="panel-title">
					                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
					                                    	Oficio
					                                    </a>
					                                  </h5>
					                                </div>
					                                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
					                                  <div class="panel-body">
														<table name='tabla_documentos' class='table table-condensed'>
															<thead>
																<tr>
																	<th>ID</th>
																	<th>ASUNTO</th>
																	<th>DEPENDENCIA</th>
																	<th>FECHA</th>
																	<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>
																</tr>
															</thead>
															<tbody>
																<?php  
																	$Resqueryofi=$classconec->consulta_lista("SELECT * FROM archivos where tipo = 'COMUNICADOS' and documento = 'OFICIO' ORDER BY fec_reg desc"); 
																	$id=0;
																	while($mosresofi=pg_fetch_array($Resqueryofi)){
																		$elemento1=$mosresofi["archivo"];
																		$elemento2='../doc/oficio/'.$elemento1;
																		$id = $id + 1;  
																		echo "<tr>".         
																			    "<td>".$id."</td>".
																			    "<td>".$mosresofi["asunto"]."</td>".
																			    "<td>".$mosresofi["unidad"]."</td>".
																			    "<td>".fsalida($mosresofi["fec_reg"])."</td>".
																			    "<td><a href=javascript:VentanaSecundaria('".$elemento2."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																		    "</tr>";  
																	}
																?>
															</tbody>
														</table>
					                                  </div>
					                                </div>
					                              </div>
					                          </div>
									        </div>
									    </div>
		  					        </div> <!--FINAL DEL DIV DEL TABULAR-->
<?php/**
FORMULARIOS INSTITUCIONALES
**/?>
									<div class="tab-pane" id="formulariosInst">
										<br>
									    <div class="row clearfix">
									        <div class="col-md-12 column">
												<div class="jumbotron well alert-danger">
													<div class="container">
														<h2><i class="fa fa-info fa-2x text-primary"></i>nformacion</h2>
														<h6><strong>El Instituto Autónomo de Bibliotecas e Información de Miranda (IABIM), a través de la Unidad de Desarrollo Tecnológico pone a disposición de los empleados todos los formatos necesarios para realizar solicitudes y tramites a las diversas Unidades de la Institución.<br><div class="relleno">.</div></strong></h6>
													</div>
												</div>

					                            <div class="panel-group" id="accordionFormInst" role="tablist" aria-multiselectable="false">
												  <!--APARESER O DESAPARESER-->

													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano,b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'AUDITORIA' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingFour'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseFour' aria-expanded='true' aria-controls='collapseFour'>".
										                                    "Auditorias Internas".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseFour' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingFour'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'OFICINA DE ATENCION AL CIUDADANO' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingFive'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseFive' aria-expanded='true' aria-controls='collapseFive'>".
										                                    "Oficina de Atencion al Ciudadano".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseFive' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingFive'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'PRESIDENCIA' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingSix'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseSix' aria-expanded='true' aria-controls='collapseSix'>".
										                                    "Presidencia".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseSix' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingSix'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'CONSULTORIA JURIDICA' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingSeven'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseSeven' aria-expanded='true' aria-controls='collapseSeven'>".
										                                    "Consultoria Juridica".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseSeven' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingSeven'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'DIR. GESTION ADM. FIN.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingEight'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseEight' aria-expanded='true' aria-controls='collapseEight'>".
										                                    "Direccion de Gestion Administrativa y Financiera".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseEight' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingEight'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD RECURSOS HUMANOS' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingNine'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseNine' aria-expanded='true' aria-controls='collapseNine'>".
										                                    "Unidad de Recursos Humanos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseNine' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingNine'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD ADMINISTRACION Y FINANZAS' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseTen' aria-expanded='true' aria-controls='collapseTen'>".
										                                    "Unidad de Administracion y Finanzas".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD PLANIFICACION PRESUPUESTO' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingEleven'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseEleven' aria-expanded='true' aria-controls='collapseEleven'>".
										                                    "Planificacion y Presupuesto".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseEleven' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingEleven'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'DIR. BIBLIOTECAS E INF.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwelve'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseTwelve' aria-expanded='true' aria-controls='collapseTwelve'>".
										                                    "Direccion de Bibliotecas e Informacion".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwelve' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwelve'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD BPC' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingThirteen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseThirteen' aria-expanded='true' aria-controls='collapseThirteen'>".
										                                    "Unidad Bpc Del Estado".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseThirteen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingThirteen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD RED DE BIBLIOTECAS' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingFourteen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseFourteen' aria-expanded='true' aria-controls='collapseFourteen'>".
										                                    "Unidad De Red de Bibliotecas".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseFourteen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingFourteen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'DIR. SERV. TEC. BIB. Y TEC.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingFifteen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseFifteen' aria-expanded='true' aria-controls='collapseFifteen'>".
										                                    "Direccion de Servicios Tecnicos Bibliotecarios y Tecnologicos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseFifteen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingFifteen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD PROCESOS TECNICOS NOR.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingSixteen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseSixteen' aria-expanded='true' aria-controls='collapseSixteen'>".
										                                    "Unidad de Procesos Tecnicos y Administrativos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseSixteen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingSixteen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'UNIDAD DESARROLLO TEC.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingSeventeen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionFormInst' href='#collapseSeventeen' aria-expanded='true' aria-controls='collapseSeventeen'>".
										                                    "Unidad de Desarrollo Tecnologico".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseSeventeen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingSeventeen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['3'];
																$elementoDoc='../doc/puntodecuenta/formatosinstitucionales/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[1]."</td>".
																	   "<td>".$array[4]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												</div>		
									        </div>
									    </div>
									</div> <!--FINAL DEL DIV DEL TABULAR-->
<?php/**
DOCUMENTOS NORMATIVOS
**/?>
									<div class="tab-pane" id="documentosNorm">
										<br>
									    <div class="row clearfix">
									        <div class="col-md-12 column">
												<div class="jumbotron well alert-danger">
													<div class="container">
														<h2><i class="fa fa-info fa-2x text-primary"></i>nformacion</h2>
														<h6><strong>El Instituto Autónomo de Bibliotecas e Información de Miranda (IABIM), a través de la Unidad de Desarrollo Tecnológico pone a disposición de los empleados la sección de Documentos Normativos en el cual estará disponible los procedimientos, políticas, manuales de normas y procedimientos, normativas, instructivos, lineamientos y guías de usuario de sistemas aprobados por la Directiva Institucional.</strong></h6>
													</div>
												</div>		
					                            <div class="panel-group" id="accordionDocNorm" role="tablist" aria-multiselectable="false">
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'AUDITORIA' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingEighteen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseEighteen' aria-expanded='true' aria-controls='collapseEighteen'>".
										                                    "Auditorias Internas".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseEighteen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingEighteen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'OFICINA DE ATENCION AL CIUDADANO' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingNineteen'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseNineteen' aria-expanded='true' aria-controls='collapseNineteen'>".
										                                    "Oficina de Atencion al Ciudadano".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseNineteen' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingNineteen'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'PRESIDENCIA' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingNineteenOp'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseNineteenOp' aria-expanded='true' aria-controls='collapseNineteenOp'>".
										                                    "Presidencia".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseNineteenOp' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingNineteenOp'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'CONSULTORIA JURIDICA' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwenty'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwenty' aria-expanded='true' aria-controls='collapseTwenty'>".
										                                    "Consultoria Juridica".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwenty' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwenty'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'DIR. GESTION ADM. FIN.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyOne'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyOne' aria-expanded='true' aria-controls='collapseTwentyOne'>".
										                                    "Direccion de Gestion Administrativa y Financiera".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyOne' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyOne'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD RECURSOS HUMANOS' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyTwo'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyTwo' aria-expanded='true' aria-controls='collapseTwentyTwo'>".
										                                    "Unidad de Recursos Humanos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyTwo' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyTwo'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD ADMINISTRACION Y FINANZAS' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyTree'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyTree' aria-expanded='true' aria-controls='collapseTwentyTree'>".
										                                    "Unidad de Administracion y Finanzas".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyTree' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyTree'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD PLANIFICACION PRESUPUESTO' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyFour'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyFour' aria-expanded='true' aria-controls='collapseTwentyFour'>".
										                                    "Planificacion y Presupuesto".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyFour' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyFour'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'DIR. BIBLIOTECAS E INF.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyFive'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyFive' aria-expanded='true' aria-controls='collapseTwentyFive'>".
										                                    "Direccion de Bibliotecas e Informacion".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyFive' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyFive'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD BPC' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentySix'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentySix' aria-expanded='true' aria-controls='collapseTwentySix'>".
										                                    "Unidad Bpc Del Estado".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentySix' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentySix'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD RED DE BIBLIOTECAS' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentySeven'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentySeven' aria-expanded='true' aria-controls='collapseTwentySeven'>".
										                                    "Unidad De Red de Bibliotecas".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentySeven' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentySeven'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano, b.fec_reg from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='FORMATOS INSTITUCIONALES' and b.unidad = 'DIR. SERV. TEC. BIB. Y TEC.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyEight'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyEight' aria-expanded='true' aria-controls='collapseTwentyEight'>".
										                                    "Direccion de Servicios Tecnicos Bibliotecarios y Tecnologicos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyEight' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyEight'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.unidad,b.archivo,b.ano from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD PROCESOS TECNICOS NOR.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingTwentyNine'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseTwentyNine' aria-expanded='true' aria-controls='collapseTwentyNine'>".
										                                    "Unidad de Procesos Tecnicos y Administrativos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseTwentyNine' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingTwentyNine'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array[3]."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.archivo,b.ano from archivos b, archivo_descarga a  where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo= 'DOCUMENTOS NORMATIVOS' and b.unidad = 'UNIDAD DESARROLLO TEC.' order by b.asunto";
														$resource=$classconec->consulta_lista($querySql);

														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingThirty'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseThirty' aria-expanded='true' aria-controls='collapseThirty'>".
										                                    "Unidad de Desarrollo Tecnologico".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseThirty' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingThirty'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Formatos</th>".
																					"<th>Año de Aprobación</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/puntodecuenta/documentosnormativos/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array[0]."</td>".
																	   "<td>".$array['ano']."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
										        </div>
									        </div>
									    </div>
		  					        </div> <!--FINAL DEL DIV DEL TABULAR-->
<?php/**
ARCHIVOS VARIOS
**/?>
									<div class="tab-pane" id="archivosVarios">
										<br>
									    <div class="row clearfix">
									        <div class="col-md-12 column">
												<div class="jumbotron well alert-danger">
													<div class="container">
														<h2><i class="fa fa-info fa-2x text-primary"></i>nformacion</h2>
														<h6><strong>El Instituto Autónomo de Bibliotecas e Información de Miranda (IABIM), a través de la Unidad de Desarrollo Tecnológico pone a disposición de los empleados la sección de Archivos Varios en el cual estará disponible información importante.<br><div class="relleno">.</div></strong></h6>
													</div>
												</div>		
												  <!--APARESER O DESAPARESER-->
													<?php  
														$querySql="select b.asunto,b.nombre,b.unidad,b.archivo,b.ano,b.fec_reg,b.id from archivo_descarga a, archivos b where a.cedula = '".$_SESSION['cedula']."' and a.id_archivo = b.id and b.tipo='ARCHIVOS VARIOS' and documento = 'OTROS' order by b.fec_reg";
														$resource=$classconec->consulta_lista($querySql);
														$numFila=pg_num_rows($resource); 
														if($numFila > 0){
									                        echo "<div class='panel panel-special'>".
									                                "<div class='panel-heading' role='tab' id='headingThirtyOne'>".
									                                  "<h5 class='panel-title'>".
									                                    "<a role='button' data-toggle='collapse' data-parent='#accordionDocNorm' href='#collapseThirtyOne' aria-expanded='true' aria-controls='collapseThirtyOne'>".
										                                    "Archivos".
									                                    "</a>".
									                                  "</h5>".
									                                "</div>".
									                                "<div id='collapseThirtyOne' class='panel-collapse collapse' role='tabpanel' aria-labelledby='headingThirtyOne'>".
									                                  "<div class='panel-body'>".
																		"<table name='tabla_documentos' class='table table-condensed'>".
																			"<thead>".
																				"<tr>".
																					"<th>Nº</th>".
																					"<th>Asunto</th>".
																					"<th>Dependencia</th>".
																					"<th>Fecha</th>".
																					"<th>DESCARGAR <i class='fa fa-level-down fa-lg'></i></th>".
																				"</tr>".
																			"</thead>".
																			"<tbody>";
															while($array=pg_fetch_array($resource)){
																$elemento=$array['archivo'];
																$elementoDoc='../doc/otros/'.$elemento;
																$id = $id + 1;   
															  echo "<tr>".
																	   "<td>".$numFila."</td>".
																	   "<td>".$array['asunto']."</td>".
																	   "<td>".$array['unidad']."</td>".
																	   "<td>".$array['fec_reg']."</td>".
																	   "<td><a href=javascript:VentanaSecundaria('".$elementoDoc."')><i class='fa fa-download text-danger fa-lg'></i></td>".
																   "</tr>";  
															  $numFila--;
															}	
																echo "</tbody>".
														 		   "</table>".
														 		 "</div>".
														       "</div>".
														     "</div>";
														}
													?>
									        </div>
									    </div>
		  					        </div> <!--FINAL DEL DIV DEL TABULAR-->		        

<?php/**
ADMINISTRADOR
**/?>
						      <?php if ($_SESSION['nivel'] == 1){?>
									<div class="tab-pane" id="administrador">
										<br>
									    <div class="row clearfix">
									        <div class="col-md-12 column">
												<div class="jumbotron well alert-danger">
													<div class="container">
														<h2><i class="fa fa-info fa-2x text-primary"></i>nformacion</h2>
														<h6><strong>Permite Subir los diferentes tipos de documentos para el uso de las diferentes tipos unidades que laboran el la biblioteca.<br><br><div class="relleno">.</div></strong></h6>
													</div>
												</div>		
									        </div>
									        <div class="col-md-1">
									        </div>
										<form class='form' method='POST' enctype="multipart/form-data">
									        <div class="col-md-5 column">
												<div class="form-group">
												    <label>Nombre del Archivo</label>
													<input name="elemento1" id="elemento1" class="form-control" type="text" id="nombre" name="nombre"/>
												</div>

												<div class="form-group">
													<input type="file" id="archivo" name="archivo"/>
												</div>

												<div class="form-group">
												    <label>Asunto</label>
													<textarea name="elemento2" id="elemento2" class="form-control" rows="3"></textarea>
												</div>

												<div class="form-group">
												    <label>Año de Publicacion</label>
												    <select id="elemento6" name="elemento6" class="form-control">
														<option value="">SELECCIONE</option>
                                                        <option value="2019">2019</option>
										                <option value="2018">2018</option>
										                <option value="2017">2017</option>
										                <option value="2016">2016</option>
										                <option value="2015">2015</option>
										                <option value="2014">2014</option>
										                <option value="2013">2013</option>
										                <option value="2012">2012</option>
										                <option value="2011">2011</option>
										                <option value="2010">2010</option>
										                <option value="2009">2009</option>
										                <option value="2008">2008</option>
													</select> 					
												</div>
									        </div>

									        <div class="col-md-5 column">
												<div class="form-group">
												    <label>Tipo</label>
												    <select name="elemento3" id="elemento3" class="form-control">
														<option value="">SELECCIONE</option>
										                <option value="ARCHIVOS VARIOS">ARCHIVOS VARIOS</option>
										                <option value="COMUNICADOS">COMUNICADOS</option>
										                <option value="FORMATOS INSTITUCIONALES">FORMATOS INSTITUCIONALES</option>
										                <option value="DOCUMENTOS NORMATIVOS">DOCUMENTOS NORMATIVOS</option>
										                <option value="DESCARGAS">DESCARGAS</option>
													</select> 					
												</div>

												<div class="form-group">
												    <label>Documento</label>
												    <select name="elemento5" id="elemento5" class="form-control">
														<option value="">SELECCIONE</option>
										                <option value="CIRCULARES">CIRCULARES</option>
										                <option value="MEMORANDUM">MEMORANDUM</option>
										                <option value="OFICIO">OFICIO</option>
										                <option value="PUNTO DE CUENTA">PUNTO DE CUENTA</option>
										                <option value="OTROS">OTROS</option>
													</select> 					
												</div>

												<div class="form-group">
												    <label>Unidad / Dirección:</label>
												    <select name="elemento4" id="elemento4" class="form-control">
														<option value="">SELECCIONE</option>
										                <option value="AUDITORIA">AUDITORIA</option>
										                <option value="OFICINA DE ATENCION AL CIUDADANO">OFICINA DE ATENCION AL CIUDADANO</option>
										                <option value="PRESIDENCIA">PRESIDENCIA</option>
										                <option value="CONSULTORIA JURIDICA">CONSULTORIA JURIDICA</option>
										                <option value="DIR. GESTION ADM. FIN.">DIR. GESTION ADM. FIN.</option>
										                <option value="UNIDAD RECURSOS HUMANOS">UNIDAD RECURSOS HUMANOS</option>
										                <option value="UNIDAD ADMINISTRACION Y FINANZAS">UNIDAD ADMINISTRACION Y FINANZAS</option>
										                <option value="UNIDAD PLANIFICACION PRESUPUESTO">UNIDAD PLANIFICACION PRESUPUESTO</option>
										                <option value="DIR. BIBLIOTECAS E INF.">DIR. BIBLIOTECAS E INF.</option>
										                <option value="UNIDAD BPC">UNIDAD BPC</option>
										                <option value="UNIDAD RED DE BIBLIOTECAS">UNIDAD RED DE BIBLIOTECAS</option>
										                <option value="DIR. SERV. TEC. BIB. Y TEC.">DIR. SERV. TEC. BIB. Y TEC.</option>
										                <option value="UNIDAD PROCESOS TECNICOS NOR.">UNIDAD PROCESOS TECNICOS NOR.</option>
										                <option value="UNIDAD DESARROLLO TEC.">UNIDAD DESARROLLO TEC.</option>
													</select> 					
												</div>

												<div class="form-group">
												    <label>Subir Documento</label><br>
												    <button type="submit" class="btn btn-other" id="boton-subir-archivo" name="boton" value="guardar"><i class="fa fa-upload fa-lg"></i></button>
												</div>
											</div>									        
											<input type="hidden" name="niv" id="niv" value="<?php echo $_SESSION['nivel']; ?>" />
											<input type="hidden" name="ced" id="ced" value="<?php echo $_SESSION['cedula']; ?>" />
										</form><!--FORMULARIO PARA SUBIR EL ARCHIVO-->
									        <div class="col-md-1">
									        </div>
									    </div>
									</div> <!--FINAL DEL DIV DEL TABULAR-->
							<?php }?>
							</div><!--FINAL DEL TAB-CONTENT-->
						</div>
					</div>
				</div>

			  </div>
			</div>
		</div>
	</div>
</div>


<?php
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'RELACION ORDENES DE COMPRA Y SERVICIO'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'PLAN DE COMPRAS PROGRAMADAS'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'CUADRE DIARIO DE ORDENES DE COMPRA'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'CREACION DE ARTICULO O SERVICIO'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'ACTA DESINCORPORACION DE BIENES'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'CARTA DE OFERTA'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'ACTA DE ENTREGA DE BIENES'";
	$a[] = "DELETE FROM `archivos` WHERE nombre = 'ACTA TRASPASO DE BIENES'";

	for ($i=0; $i < count($a); $i++) { 
/*
		$b=$classconec->envia_registroweb($a[$i]);
		var_dump($b);
*/
	}


  //footer
  include_once('../footer/footer.php');
  unset($Conexion);
?>
